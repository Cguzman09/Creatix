document.addEventListener("DOMContentLoaded", function () {

    const loginForm = document.getElementById("loginForm");
    const correo = document.getElementById("correo");
    const password = document.getElementById("password");

    const correoError = document.getElementById("correoError");
    const passwordError = document.getElementById("passwordError");
    const loginMessage = document.getElementById("loginMessage");

    const mostrarPassword = document.getElementById("mostrarPassword");


    // Mostrar / ocultar contraseña

    if (mostrarPassword) {

        mostrarPassword.addEventListener("click", function () {

            if (password.type === "password") {
                password.type = "text";
                mostrarPassword.textContent = "🙈";
            } else {
                password.type = "password";
                mostrarPassword.textContent = "👁";
            }

        });

    }


    // Validación del formulario

    loginForm.addEventListener("submit", function (event) {

        event.preventDefault();

        correoError.textContent = "";
        passwordError.textContent = "";
        loginMessage.textContent = "";

        let formularioValido = true;


        // Validar correo

        const correoValor = correo.value.trim();

        const correoValido =
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correoValor);

        if (correoValor === "") {

            correoError.textContent =
                "El correo electrónico es obligatorio.";

            formularioValido = false;

        } else if (!correoValido) {

            correoError.textContent =
                "Ingresa un correo electrónico válido.";

            formularioValido = false;

        }


        // Validar contraseña

        const passwordValor = password.value;

        if (passwordValor === "") {

            passwordError.textContent =
                "La contraseña es obligatoria.";

            formularioValido = false;

        } else if (passwordValor.length < 6) {

            passwordError.textContent =
                "La contraseña debe tener mínimo 6 caracteres.";

            formularioValido = false;

        }


        // Enviar formulario

        if (formularioValido) {

            loginForm.submit();

        }

    });

});