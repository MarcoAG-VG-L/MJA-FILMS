/* PÁGINA DE LOGIN: el servidor Laravel valida las credenciales. */

(function () {
    var config = MJA.config;
    var formulario = document.getElementById("login-form");
    var usuario = document.getElementById("username");
    var password = document.getElementById("password");
    var recordar = document.getElementById("remember");
    var errorTexto = document.getElementById("login-error");
    var botonEnviar = formulario.querySelector(".login-submit");
    var botonVer = document.getElementById("toggle-password");

    // Mostrar / ocultar contraseña
    botonVer.addEventListener("click", function () {
        var oculta = password.type === "password";
        password.type = oculta ? "text" : "password";
        botonVer.setAttribute("aria-pressed", String(oculta));
        botonVer.setAttribute("aria-label", oculta ? "Ocultar contraseña" : "Mostrar contraseña");
        password.focus();
    });

    [usuario, password].forEach(function (campo) {
        campo.addEventListener("input", function () {
            errorTexto.textContent = "";
            formulario.classList.remove("con-error");
        });
    });

    formulario.addEventListener("submit", async function (evento) {
        evento.preventDefault();
        botonEnviar.disabled = true;
        botonEnviar.classList.add("cargando");

        try {
            var resultado = await MJA.api.auth.login(usuario.value, password.value, recordar.checked);
            location.href = resultado.redirect || config.rutas.inicio;
        } catch (error) {
            errorTexto.textContent = error.message;
            formulario.classList.remove("con-error");
            void formulario.offsetWidth; // reinicia la animación
            formulario.classList.add("con-error");
            password.value = "";
            password.focus();
            botonEnviar.disabled = false;
            botonEnviar.classList.remove("cargando");
        }
    });
})();
