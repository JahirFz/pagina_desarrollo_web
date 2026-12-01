(() => {
    const normalizar = (texto) =>
        texto
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .toLowerCase()
            .trim();

    // Búsqueda, filtro por categoría y orden del catálogo
    const grid = document.querySelector("[data-grid-productos]");

    if (grid) {
        const campoBusqueda = document.querySelector("[data-busqueda-productos]");
        const radiosCategoria = [...document.querySelectorAll("[data-filtro-categoria]")];
        const orden = document.querySelector("[data-orden-productos]");
        const tarjetas = [...grid.querySelectorAll("[data-producto]")];
        const sinResultados = document.querySelector("[data-sin-resultados]");
        const totalResultados = document.querySelector("[data-total-resultados]");
        const titulo = document.querySelector("[data-titulo-catalogo]");

        const categoriaActual = () =>
            radiosCategoria.find((radio) => radio.checked)?.value || "";

        const filtrarProductos = () => {
            const texto = normalizar(campoBusqueda?.value || "");
            const categoria = normalizar(categoriaActual());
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

            if (sinResultados) sinResultados.hidden = visibles > 0;
            if (totalResultados) totalResultados.textContent = String(visibles);
            if (titulo) {
                const base = categoriaActual() || "Todos los productos";
                titulo.textContent = texto ? `Resultados para “${campoBusqueda.value.trim()}”` : base;
            }

            // Mantener la URL en sintonía para poder compartir o recargar
            const url = new URL(window.location.href);
            campoBusqueda?.value.trim() ? url.searchParams.set("q", campoBusqueda.value.trim()) : url.searchParams.delete("q");
            categoriaActual() ? url.searchParams.set("categoria", categoriaActual()) : url.searchParams.delete("categoria");
            history.replaceState(null, "", url);
        };

        const ordenarProductos = () => {
            const criterio = orden?.value || "relevancia";
            const ordenadas = [...tarjetas].sort((a, b) => {
                const precioA = parseFloat(a.dataset.precio) || 0;
                const precioB = parseFloat(b.dataset.precio) || 0;
                if (criterio === "precio-asc") return precioA - precioB;
                if (criterio === "precio-desc") return precioB - precioA;
                if (criterio === "nombre") return (a.dataset.nombre || "").localeCompare(b.dataset.nombre || "", "es");
                return tarjetas.indexOf(a) - tarjetas.indexOf(b);
            });
            ordenadas.forEach((tarjeta) => grid.appendChild(tarjeta));
        };

        // En el catálogo, el buscador del encabezado filtra sin recargar
        campoBusqueda?.form?.addEventListener("submit", (evento) => {
            evento.preventDefault();
            filtrarProductos();
        });
        campoBusqueda?.addEventListener("input", filtrarProductos);
        radiosCategoria.forEach((radio) => radio.addEventListener("change", filtrarProductos));
        orden?.addEventListener("change", ordenarProductos);

        filtrarProductos();
    }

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