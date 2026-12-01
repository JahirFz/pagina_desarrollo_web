(() => {
    const normalizar = (texto) =>
        texto
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .toLowerCase()
            .trim();

    // Agregar al carrito sin salir de la página: actualiza el contador y muestra un aviso
    const contador = document.querySelector("[data-contador-carrito]");
    const enlaceCarrito = document.querySelector("[data-enlace-carrito]");
    let toast = null;
    let ocultarToast = null;

    const mostrarAviso = (mensaje, ok) => {
        if (!toast) {
            toast = document.createElement("div");
            toast.className = "toast-carrito";
            toast.setAttribute("role", "status");
            toast.setAttribute("aria-live", "polite");
            document.body.appendChild(toast);
        }
        toast.classList.toggle("toast-carrito--error", !ok);
        toast.textContent = mensaje;
        if (ok && enlaceCarrito) {
            const ver = document.createElement("a");
            ver.href = enlaceCarrito.href;
            ver.textContent = "Ver carrito";
            toast.appendChild(ver);
        }
        requestAnimationFrame(() => toast.classList.add("is-visible"));
        clearTimeout(ocultarToast);
        ocultarToast = setTimeout(() => toast.classList.remove("is-visible"), 3500);
    };

    const actualizarContador = (cantidad) => {
        if (!contador) return;
        contador.textContent = cantidad > 99 ? "99+" : String(cantidad);
        contador.hidden = cantidad < 1;
        enlaceCarrito?.setAttribute("aria-label", `Carrito, ${cantidad} ${cantidad === 1 ? "producto" : "productos"}`);
        contador.classList.remove("is-bump");
        void contador.offsetWidth;
        contador.classList.add("is-bump");
    };

    document.querySelectorAll("[data-agregar-carrito]").forEach((formulario) => {
        formulario.addEventListener("submit", async (evento) => {
            evento.preventDefault();
            const boton = formulario.querySelector("button[type=submit]");
            if (boton?.disabled) return;
            const textoOriginal = boton?.textContent;
            if (boton) boton.disabled = true;

            try {
                const respuesta = await fetch(formulario.action, {
                    method: "POST",
                    body: new FormData(formulario),
                    headers: { "X-Requested-With": "fetch", Accept: "application/json" },
                    credentials: "same-origin",
                });
                const datos = await respuesta.json();
                actualizarContador(Number(datos.cantidad) || 0);
                mostrarAviso(datos.mensaje, Boolean(datos.ok));

                if (datos.ok && boton) {
                    boton.textContent = "Agregado";
                    boton.classList.add("is-agregado");
                    setTimeout(() => {
                        boton.textContent = textoOriginal;
                        boton.classList.remove("is-agregado");
                    }, 1400);
                }
            } catch (error) {
                // Si algo falla, se usa el envío normal (lleva al carrito)
                formulario.submit();
                return;
            } finally {
                if (boton) boton.disabled = false;
            }
        });
    });

    // Carrito: +, − y Eliminar sin recargar. El servidor procesa el formulario y redirige al
    // carrito; se toma ese HTML ya actualizado y se reemplaza solo el contenido principal.
    const carrito = document.querySelector("[data-carrito-dinamico]");

    if (carrito) {
        let ocupado = false;

        carrito.addEventListener("submit", async (evento) => {
            const formulario = evento.target;
            if (!(formulario instanceof HTMLFormElement)) return;
            evento.preventDefault();
            if (ocupado) return;
            ocupado = true;

            const boton = evento.submitter || formulario.querySelector("button[type=submit]");
            const idProducto = formulario.querySelector("[name=id_producto]")?.value;
            const accion = formulario.getAttribute("action");
            carrito.setAttribute("aria-busy", "true");
            if (boton) boton.disabled = true;

            try {
                const respuesta = await fetch(formulario.action, {
                    method: "POST",
                    body: new FormData(formulario),
                    credentials: "same-origin",
                });
                if (!respuesta.ok) throw new Error(String(respuesta.status));

                const nuevo = new DOMParser().parseFromString(await respuesta.text(), "text/html");
                const nuevoCarrito = nuevo.querySelector("[data-carrito-dinamico]");
                if (!nuevoCarrito) throw new Error("respuesta sin carrito");

                carrito.innerHTML = nuevoCarrito.innerHTML;

                const nuevoContador = nuevo.querySelector("[data-contador-carrito]");
                if (nuevoContador) {
                    actualizarContador(nuevoContador.hidden ? 0 : parseInt(nuevoContador.textContent, 10) || 0);
                }

                // Devolver el foco al mismo botón del mismo producto (o al título si el producto ya no está)
                const mismo = idProducto && [...carrito.querySelectorAll("form")].find((f) =>
                    f.getAttribute("action") === accion &&
                    f.querySelector("[name=id_producto]")?.value === idProducto);
                const destino = mismo?.querySelector("button:not(:disabled)") || carrito.querySelector("h1");
                if (destino) {
                    if (destino.tagName === "H1") destino.setAttribute("tabindex", "-1");
                    destino.focus({ preventScroll: true });
                }
            } catch (error) {
                // Si algo falla, se usa el envío normal (recarga la página)
                formulario.submit();
                return;
            } finally {
                ocupado = false;
                carrito.removeAttribute("aria-busy");
            }
        });
    }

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