(() => {
    const normalizar = (texto) =>
        texto
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .toLowerCase()
            .trim();

    // Búsqueda y filtro del catálogo
    const campoBusqueda = document.querySelector("[data-busqueda-productos]");
    const filtroCategoria = document.querySelector("[data-filtro-categoria]");
    const tarjetas = [...document.querySelectorAll("[data-producto]")];
    const sinResultados = document.querySelector("[data-sin-resultados]");

    const filtrarProductos = () => {
        if (!campoBusqueda || !filtroCategoria) return;

        const texto = normalizar(campoBusqueda.value);
        const categoria = normalizar(filtroCategoria.value);
        let visibles = 0;

        tarjetas.forEach((tarjeta) => {
            const nombre = normalizar(tarjeta.dataset.nombre || "");
            const categoriaProducto = normalizar(tarjeta.dataset.categoria || "");
            const coincide =
                nombre.includes(texto) &&
                (!categoria || categoriaProducto === categoria);

            tarjeta.hidden = !coincide;
            if (coincide) visibles++;
        });

        if (sinResultados) {
            sinResultados.hidden = visibles > 0;
        }
    };

    campoBusqueda?.addEventListener("input", filtrarProductos);
    filtroCategoria?.addEventListener("change", filtrarProductos);

    // Confirmar que ambas contraseñas coincidan en el registro
    const formularioRegistro = document.querySelector("[data-formulario-registro]");

    if (formularioRegistro) {
        const password = formularioRegistro.querySelector("#password");
        const confirmacion = formularioRegistro.querySelector("#confirmar_password");

        const validarPasswords = () => {
            if (password && confirmacion) {
                confirmacion.setCustomValidity(
                    password.value === confirmacion.value
                        ? ""
                        : "Las contraseñas no coinciden."
                );
            }
        };

        password?.addEventListener("input", validarPasswords);
        confirmacion?.addEventListener("input", validarPasswords);
        formularioRegistro.addEventListener("submit", validarPasswords);
    }

    // Mostrar u ocultar contraseñas
    document.querySelectorAll("[data-mostrar-password]").forEach((boton) => {
        boton.addEventListener("click", () => {
            const campo = document.getElementById(boton.dataset.mostrarPassword);
            if (!campo) return;

            const mostrar = campo.type === "password";
            campo.type = mostrar ? "text" : "password";
            boton.textContent = mostrar ? "Ocultar contraseña" : "Mostrar contraseña";
        });
    });
})();