// Run: node tests/integration.cjs (requires local MySQL and XAMPP PHP).
const {spawn, spawnSync} = require('node:child_process');
const {randomBytes} = require('node:crypto');
const assert = require('node:assert/strict');
const path = require('node:path');
const net = require('node:net');
const root = path.resolve(__dirname, '..');
const php = process.env.PHP_BINARY || 'C:/xampp/php/php.exe';
const database = 'papeleria_test_' + randomBytes(8).toString('hex');
const password = randomBytes(16).toString('hex');
let server, created = false, checks = 0;
function db(action, sql, params) {
    const result = spawnSync(php, [path.join(__dirname, 'database.php')], {
        input: JSON.stringify({database, action, sql, params, password}), encoding: 'utf8', windowsHide: true,
    });
    assert.equal(result.status, 0, result.stderr || result.stdout);
    return result.stdout ? JSON.parse(result.stdout) : null;
}
const query = (sql, params) => db('query', sql, params);
function check(condition, label) {
    assert.ok(condition, label);
    console.log('PASS ' + label); checks++;
}
class Client {
    constructor(base) { this.base = base; this.cookie = ''; this.token = ''; }
    async request(route, data) {
        const response = await fetch(this.base + route, {
            method: data ? 'POST' : 'GET', redirect: 'manual',
            headers: {Cookie: this.cookie, ...(data ? {'Content-Type':'application/x-www-form-urlencoded'} : {})},
            body: data ? new URLSearchParams(data) : undefined,
        });
        for (const cookie of response.headers.getSetCookie()) {
            if (cookie.startsWith('PHPSESSID=')) this.cookie = cookie.split(';')[0];
        }
        const text = await response.text();
        assert.doesNotMatch(text, /Fatal error|Warning:|TypeError|SQLSTATE/i, route + ': leaked internal error');
        const token = text.match(/name="csrf_token"\s+value="([^"]+)"/);
        if (token) this.token = token[1];
        return {status:response.status, text, location:response.headers.get('location')};
    }
    post(route, data = {}) { return this.request(route, {csrf_token:this.token, ...data}); }
}
(async () => {
    try {
        db('init'); created = true;
        const socket = net.createServer();
        await new Promise(resolve => socket.listen(0, '127.0.0.1', resolve));
        const port = socket.address().port;
        await new Promise(resolve => socket.close(resolve));
        server = spawn(php, ['-S', `127.0.0.1:${port}`, '-t', path.join(root,'public'), path.join(__dirname,'router.php')], {
            env:{...process.env, PAPELERIA_DB_NAME:database}, windowsHide:true, stdio:'ignore',
        });
        const base = `http://127.0.0.1:${port}`;
        for (let i=0; i<50; i++) {
            try { await fetch(base); break; } catch { await new Promise(r=>setTimeout(r,100)); }
        }
        const admin = new Client(base), client = new Client(base), other = new Client(base);
        await admin.request('/login');
        let r = await admin.post('/login', {correo:'admin@example.test', password});
        check(r.location === '/admin', 'Administrator login');
        for (const route of ['/admin','/admin/productos','/admin/productos/nuevo','/admin/inventario']) {
            check((await admin.request(route)).status === 200, 'Admin page ' + route);
        }
        r = await admin.post('/admin/productos/guardar', {nombre:'Producto prueba',id_categoria:1,precio:'12.35',existencias:3});
        check(r.location === '/admin/productos', 'Create product');
        const product = query('SELECT * FROM productos')[0];
        check(product.existencias === 3 && query('SELECT * FROM movimientos_inventario').length === 1, 'Initial stock and movement');
        check((await admin.request('/admin/productos/editar?id='+product.id_producto)).status === 200, 'Edit form');
        await admin.post('/admin/productos/guardar', {id_producto:product.id_producto,nombre:'Producto editado',id_categoria:1,precio:'10.25',activo:1});
        check(query('SELECT precio FROM productos')[0].precio === '10.25', 'Edit product price');
        await admin.post('/admin/inventario/agregar', {id_producto:product.id_producto,cantidad:2});
        check(query('SELECT existencias FROM productos')[0].existencias === 5, 'Restock inventory');
        await client.request('/catalogo');
        await client.post('/carrito/agregar', {id_producto:product.id_producto});
        check((await client.request('/checkout')).location === '/login', 'Anonymous checkout requires login');
        await client.request('/registro');
        r = await client.post('/registro', {nombre:'Cliente Prueba',correo:'client@example.test',password,confirmar_password:password});
        check(r.location === '/checkout', 'Registration resumes checkout');
        r = await client.request('/checkout');
        check(r.status === 200 && r.text.includes('Cliente Prueba') && r.text.includes('10.25'), 'Registration establishes authenticated session');
        check((await client.request('/admin')).status === 403, 'Client cannot access admin');
        check((await admin.request('/checkout')).status === 403, 'Administrator cannot place client orders');
        for (const [actor, route] of [[client,'/login'],[client,'/registro'],[client,'/logout'],[client,'/carrito/agregar'],[client,'/carrito/eliminar'],[client,'/checkout/confirmar'],[admin,'/admin/productos/guardar'],[admin,'/admin/productos/estado'],[admin,'/admin/inventario/agregar']]) {
            r = await actor.request(route, {'csrf_token[]':'bad'});
            check(r.status < 500, 'Malformed CSRF rejected safely: '+route);
        }
        r = await other.request('/login');
        r = await other.post('/login', {'correo[]':'bad','password[]':'bad'});
        check(r.status === 200 && r.text.includes('válidos'), 'Malformed credentials rejected');
        // Force a database failure after stock/detail writes to exercise rollback and error handling.
        query("CREATE TRIGGER test_payment_failure BEFORE INSERT ON pagos FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'PRIVATE_TEST_DATABASE_ERROR'");
        await client.post('/checkout/confirmar');
        r = await client.request('/checkout');
        check(r.text.includes('No se pudo registrar el pedido.') && !r.text.includes('PRIVATE_TEST'), 'Database failure shows generic error');
        check(query('SELECT * FROM pedidos').length === 0 && query('SELECT existencias FROM productos')[0].existencias === 5 && query('SELECT * FROM detalle_pedido').length === 0 && query('SELECT * FROM movimientos_inventario').length === 2, 'Failed order rolls back all writes');
        query('DROP TRIGGER test_payment_failure');
        r = await client.post('/checkout/confirmar');
        check(r.location === '/pedido-confirmado', 'Complete checkout');
        r = await client.request('/pedido-confirmado');
        check(r.status === 200 && r.text.includes('10.25'), 'Order confirmation');
        check(query('SELECT existencias FROM productos')[0].existencias === 4 && query('SELECT total FROM pedidos')[0].total === '10.25' && query('SELECT estado FROM pagos')[0].estado === 'aprobado' && query('SELECT * FROM detalle_pedido').length === 1, 'Order, payment, detail and stock persisted');
        await client.post('/checkout/confirmar');
        check(query('SELECT * FROM pedidos').length === 1, 'Repeated confirmation does not duplicate order');
        await client.post('/carrito/agregar', {id_producto:product.id_producto});
        await admin.post('/admin/productos/estado', {id_producto:product.id_producto,activo:0});
        check(!(await client.request('/catalogo')).text.includes('Producto editado'), 'Inactive product hidden from catalog');
        await client.post('/checkout/confirmar');
        check(query('SELECT * FROM pedidos').length === 1, 'Unavailable product cannot be purchased');
        await admin.post('/admin/productos/estado', {id_producto:product.id_producto,activo:1});
        query('UPDATE productos SET existencias=0');
        await client.post('/checkout/confirmar');
        check(query('SELECT * FROM pedidos').length === 1, 'Stock change blocks checkout');
        await client.request('/carrito');
        check((await client.request('/checkout')).location === '/carrito', 'Unavailable items removed from cart');
        await client.post('/logout');
        check((await client.request('/checkout')).location === '/login', 'Logout removes access');
        await client.request('/login');
        r = await client.post('/login', {correo:'client@example.test',password});
        check(r.location === '/checkout', 'Registered client can log in again');
        await other.request('/registro');
        await other.post('/registro', {nombre:'Otro',correo:'other@example.test',password,confirmar_password:password});
        check((await other.request('/pedido-confirmado')).location === '/catalogo', 'Other session cannot view previous order');
        check((await other.request('/missing')).status === 404, 'Unknown route returns 404');
        console.log(`SUCCESS: ${checks} checks`);
    } finally {
        if (server) {
            const stopped = new Promise(resolve => server.once('exit', resolve));
            server.kill(); await stopped;
        }
        if (created) { db('drop'); console.log('Temporary database removed'); }
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
