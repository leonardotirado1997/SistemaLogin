(function () {
    "use strict";

    function clearErrors(form) {
        form.querySelectorAll(".field__hint").forEach(function (el) {
            el.textContent = "";
        });
        form.querySelectorAll("input.field--invalid").forEach(function (input) {
            input.classList.remove("field--invalid");
        });
    }

    function setError(input, message) {
        if (!input) return;
        input.classList.add("field--invalid");
        var hint = document.querySelector('[data-error-for="' + input.id + '"]');
        if (hint) hint.textContent = message;
    }

    function isEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    function isStrongPassword(value) {
        return value.length >= 8
            && /[A-Z]/.test(value)
            && /\d/.test(value)
            && /[^A-Za-z0-9]/.test(value);
    }

    function bindLogin(form) {
        var email = form.querySelector("#email");
        var senha = form.querySelector("#senha");

        function validate() {
            clearErrors(form);
            var ok = true;
            if (!email.value.trim()) {
                setError(email, "Informe o e-mail.");
                ok = false;
            } else if (!isEmail(email.value.trim())) {
                setError(email, "E-mail inválido.");
                ok = false;
            }
            if (!senha.value) {
                setError(senha, "Informe a senha.");
                ok = false;
            } else if (senha.value.length < 6) {
                setError(senha, "Senha muito curta.");
                ok = false;
            }
            return ok;
        }

        form.addEventListener("submit", function (e) {
            if (!validate()) e.preventDefault();
        });

        ["input", "blur"].forEach(function (evt) {
            form.addEventListener(evt, function (e) {
                if (e.target.matches("input")) validate();
            }, true);
        });
    }

    function bindCadastro(form) {
        var nome = form.querySelector("#nome");
        var email = form.querySelector("#email");
        var senha = form.querySelector("#senha");
        var senha2 = form.querySelector("#senha_confirm");

        function validate() {
            clearErrors(form);
            var ok = true;
            if (!nome.value.trim() || nome.value.trim().length < 2) {
                setError(nome, "Nome com pelo menos 2 caracteres.");
                ok = false;
            }
            if (!email.value.trim()) {
                setError(email, "Informe o e-mail.");
                ok = false;
            } else if (!isEmail(email.value.trim())) {
                setError(email, "E-mail inválido.");
                ok = false;
            }
            if (!isStrongPassword(senha.value)) {
                setError(senha, "Mín. 8 caracteres, maiúscula, número e símbolo.");
                ok = false;
            }
            if (senha2.value !== senha.value) {
                setError(senha2, "As senhas precisam ser iguais.");
                ok = false;
            }
            return ok;
        }

        form.addEventListener("submit", function (e) {
            if (!validate()) e.preventDefault();
        });

        ["input", "blur"].forEach(function (evt) {
            form.addEventListener(evt, function (e) {
                if (e.target.matches("input")) validate();
            }, true);
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        var login = document.getElementById("form-login");
        if (login) bindLogin(login);
        var cadastro = document.getElementById("form-cadastro");
        if (cadastro) bindCadastro(cadastro);
    });
})();
