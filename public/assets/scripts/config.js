/* Rutas del proyecto Laravel. */
window.MJA = window.MJA || {};
(function () {
    var base = new URL("../../", document.currentScript.src).pathname;
    MJA.config = {
        apiBase: base + "api",
        rutas: {
            login: base + "login",
            inicio: base,
            explorar: base + "explorar",
            logout: base + "logout"
        }
    };
})();
