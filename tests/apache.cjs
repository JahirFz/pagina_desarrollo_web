// Read-only Apache checks. Run: node tests/apache.cjs
const assert = require('node:assert/strict');
const base = process.env.PAPELERIA_TEST_URL || 'http://127.0.0.1:8081/papeleria';
(async () => {
    const cases = [
        ['/',302], ['/public/',200], ['/public/catalogo',200], ['/catalogo',302],
        ['/public/login',200], ['/public/assets/css/style.css',200], ['/public/assets/js/app.js',200],
        ['/database/papeleria_db.sql',403], ['/app/config/database.php',403], ['/routes/web.php',403],
        ['/tests/database.php',403], ['/.git/config',403], ['/public/assets/',403], ['/public/no-existe',404],
    ];
    for (const [route, status] of cases) {
        const response = await fetch(base + route, {redirect:'manual'});
        assert.equal(response.status, status, route);
        console.log('PASS ' + status + ' ' + route);
    }
    for (const route of ['/', '/catalogo']) {
        const response = await fetch(base + route);
        assert.equal(response.status, 200, route);
        assert.ok(response.url.startsWith(base + '/public/'), 'Canonical public URL');
        console.log('PASS redirect ' + route);
    }
    console.log('SUCCESS: 16 Apache checks');
})().catch(error => { console.error(error); process.exitCode = 1; });
