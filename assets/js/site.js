(function () {
    "use strict";

    var THEME_KEY = "systemcar-theme";
    var VALID = { green: true, red: true, blue: true };

    function applyTheme(theme) {
        if (!VALID[theme]) {
            theme = "green";
        }
        document.documentElement.setAttribute("data-theme", theme);
        try {
            localStorage.setItem(THEME_KEY, theme);
        } catch (e) {}

        document.querySelectorAll("[data-theme-set]").forEach(function (btn) {
            var active = btn.getAttribute("data-theme-set") === theme;
            btn.classList.toggle("is-active", active);
            if (btn.getAttribute("role") === "radio") {
                btn.setAttribute("aria-checked", active ? "true" : "false");
            }
        });
    }

    function bindLogoutConfirm() {
        document.querySelectorAll('a[href="logout.php"]').forEach(function (link) {
            link.addEventListener("click", function (e) {
                if (!window.confirm("Deseja realmente sair da sua conta?")) {
                    e.preventDefault();
                }
            });
        });
    }

    function bindThemeControls() {
        document.querySelectorAll("[data-theme-set]").forEach(function (btn) {
            btn.addEventListener("click", function () {
                applyTheme(btn.getAttribute("data-theme-set") || "green");
            });
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        var saved = null;
        try {
            saved = localStorage.getItem(THEME_KEY);
        } catch (e) {}
        applyTheme(saved && VALID[saved] ? saved : "green");
        bindThemeControls();
        bindLogoutConfirm();
    });
})();
