/* Capa de datos: todas las operaciones se resuelven en Laravel. */
window.MJA = window.MJA || {};
MJA.api = (function () {
    var config = MJA.config;

    function tokenCsrf() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.content : "";
    }

    async function peticion(ruta, opciones) {
        var respuesta = await fetch(ruta, Object.assign({
            credentials: "same-origin",
            headers: {
                "Accept": "application/json",
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": tokenCsrf()
            }
        }, opciones || {}));

        if (respuesta.status === 401 || respuesta.status === 419) {
            location.href = config.rutas.login;
            throw new Error("Sesión caducada. Vuelve a iniciar sesión.");
        }
        if (respuesta.status === 204) return null;
        var datos = await respuesta.json().catch(function () { return null; });
        if (!respuesta.ok) {
            throw new Error((datos && datos.message) || "No se pudo completar la petición.");
        }
        return datos && datos.data !== undefined ? datos.data : datos;
    }

    return {
        inicio: function () { return peticion(config.apiBase + "/inicio"); },
        peliculas: {
            listar: function () { return peticion(config.apiBase + "/peliculas"); },
            buscar: function (estado) {
                var p = new URLSearchParams({ orden: estado.orden });
                if (estado.q) p.set("q", estado.q);
                if (estado.genero) p.set("genero", estado.genero);
                if (estado.anio) p.set("anio", estado.anio);
                if (estado.min) p.set("min", estado.min);
                if (estado.lista) p.set("lista", "1");
                return peticion(config.apiBase + "/peliculas?" + p.toString());
            }
        },
        generos: {
            listar: function () { return peticion(config.apiBase + "/generos"); }
        },
        miLista: {
            ids: function () { return peticion(config.apiBase + "/mi-lista"); },
            alternar: async function (id) {
                var datos = await peticion(config.apiBase + "/mi-lista/" + id + "/alternar", { method: "POST" });
                return datos.en;
            }
        },
        auth: {
            login: function (usuario, password, recordar) {
                return peticion(config.rutas.login, {
                    method: "POST",
                    body: JSON.stringify({ username: usuario, password: password, remember: recordar })
                });
            },
            logout: async function () {
                await peticion(config.rutas.logout, { method: "POST" });
                location.href = config.rutas.login;
            }
        }
    };
})();
