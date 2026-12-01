// Animación al confirmar la compra (GSAP): una rueda verde gira mientras el pedido se registra
// y, cuando el servidor lo confirma, la rueda se cierra y se dibuja la palomita.
// Sin GSAP o sin JavaScript, el formulario se envía de forma normal.
(() => {
    const formulario = document.querySelector("[data-confirmar-pedido]");
    const overlay = document.querySelector("[data-compra-overlay]");
    if (!formulario || !overlay) return;

    const caja = overlay.querySelector(".compra-overlay__caja");
    const svg = overlay.querySelector(".compra-anim");
    const rueda = overlay.querySelector(".compra-anim__rueda");
    const fondo = overlay.querySelector(".compra-anim__fondo");
    const check = overlay.querySelector(".compra-anim__check");
    const texto = overlay.querySelector("[data-compra-texto]");

    const CIRCUNFERENCIA = 2 * Math.PI * 34;
    const ARCO = CIRCUNFERENCIA * 0.26;
    const TIEMPO_MINIMO = 1200; // que la rueda se alcance a ver aunque el servidor responda rápido
    const sinMovimiento = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const esperar = (ms) => new Promise((resolver) => setTimeout(resolver, ms));

    let enviando = false;

    formulario.addEventListener("submit", async (evento) => {
        const gsap = window.gsap;
        if (!gsap) return; // sin GSAP: envío normal
        evento.preventDefault();
        if (enviando) return;
        enviando = true;

        const boton = formulario.querySelector("button[type=submit]");
        if (boton) boton.disabled = true;

        // Estado inicial: rueda como arco corto, fondo y palomita ocultos
        const largoCheck = check.getTotalLength();
        gsap.set(rueda, { strokeDasharray: `${ARCO} ${CIRCUNFERENCIA}`, rotation: -90, svgOrigin: "40 40" });
        gsap.set(fondo, { scale: 0, opacity: 0, svgOrigin: "40 40" });
        gsap.set(check, { strokeDasharray: largoCheck, strokeDashoffset: largoCheck });
        texto.textContent = "Procesando tu pedido…";

        // Mostrar la capa
        overlay.hidden = false;
        document.body.style.overflow = "hidden";
        gsap.timeline({ defaults: { ease: "power2.out" } })
            .fromTo(overlay, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.2 })
            .fromTo(caja, { y: 14, scale: 0.96 }, { y: 0, scale: 1, duration: 0.35 }, "<");

        // La rueda gira mientras esperamos al servidor
        const giro = sinMovimiento
            ? null
            : gsap.to(rueda, { rotation: "+=360", svgOrigin: "40 40", duration: 0.85, ease: "none", repeat: -1 });

        let respuesta;
        try {
            [respuesta] = await Promise.all([
                fetch(formulario.action, {
                    method: "POST",
                    body: new FormData(formulario),
                    credentials: "same-origin",
                }),
                esperar(sinMovimiento ? 0 : TIEMPO_MINIMO),
            ]);
        } catch (error) {
            giro?.kill();
            HTMLFormElement.prototype.submit.call(formulario); // sin conexión con el servidor: envío normal
            return;
        }

        const destino = respuesta.url || formulario.action;
        const confirmado = respuesta.ok && new URL(destino).pathname.endsWith("/pedido-confirmado");

        if (!confirmado) {
            // El servidor devolvió al checkout con un error (por ejemplo, cambió el stock): mostrarlo
            giro?.kill();
            texto.textContent = "No se pudo confirmar el pedido.";
            await esperar(700);
            window.location.href = destino;
            return;
        }

        // Éxito: cerrar la rueda en un círculo, rellenar, dibujar la palomita y continuar
        giro?.kill();
        const exito = gsap.timeline({
            defaults: { ease: "power2.out" },
            onComplete: () => { window.location.href = destino; },
        });

        if (sinMovimiento) {
            gsap.set(rueda, { strokeDasharray: `${CIRCUNFERENCIA} ${CIRCUNFERENCIA}` });
            gsap.set(fondo, { scale: 1, opacity: 1 });
            gsap.set(check, { strokeDashoffset: 0 });
            texto.textContent = "¡Pedido confirmado!";
            exito.to({}, { duration: 0.8 });
            return;
        }

        exito
            .addLabel("cierre")
            .to(rueda, { strokeDasharray: `${CIRCUNFERENCIA} ${CIRCUNFERENCIA}`, rotation: "+=120", svgOrigin: "40 40", duration: 0.45 }, "cierre")
            .to(fondo, { scale: 1, opacity: 1, svgOrigin: "40 40", duration: 0.4, ease: "back.out(1.8)" }, "cierre+=0.3")
            .addLabel("palomita", "-=0.15")
            .to(check, { strokeDashoffset: 0, duration: 0.4, ease: "power3.out" }, "palomita")
            .call(() => { texto.textContent = "¡Pedido confirmado!"; }, null, "palomita")
            .fromTo(texto, { y: 6, opacity: 0 }, { y: 0, opacity: 1, duration: 0.3 }, "palomita")
            .to(svg, { scale: 1.08, transformOrigin: "50% 50%", duration: 0.16, yoyo: true, repeat: 1, ease: "power1.inOut" }, "palomita+=0.3")
            .to({}, { duration: 0.6 }); // una pausa para ver la palomita antes de continuar
    });
})();
