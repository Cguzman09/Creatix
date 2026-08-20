document.addEventListener("DOMContentLoaded", function () {

    const formulario = document.getElementById("registroForm");

    const nombre = document.getElementById("nombre");
    const documento = document.getElementById("documento");
    const correo = document.getElementById("correo");
    const telefono = document.getElementById("telefono");
    const direccion = document.getElementById("direccion");
    const password = document.getElementById("password");

    const mostrarPassword =
        document.getElementById("mostrarPassword");


    /* =========================
       MOSTRAR / OCULTAR PASSWORD
    ========================= */

    mostrarPassword.addEventListener("click", function () {

        if (password.type === "password") {

            password.type = "text";

            mostrarPassword.textContent = "🙈";

        } else {

            password.type = "password";

            mostrarPassword.textContent = "👁";

        }

    });


    /* =========================
       VALIDACIÓN DEL FORMULARIO
    ========================= */

    formulario.addEventListener("submit", function (event) {

        let valido = true;


        // Limpiar mensajes anteriores

        document.querySelectorAll(".error").forEach(function (elemento) {

            elemento.textContent = "";

        });


        /* NOMBRE */

        if (nombre.value.trim() === "") {

            document.getElementById("nombreError").textContent =
                "El nombre es obligatorio.";

            valido = false;
        }


        /* DOCUMENTO */

        if (documento.value.trim() === "") {

            document.getElementById("documentoError").textContent =
                "El documento es obligatorio.";

            valido = false;

        } else if (!/^[0-9]+$/.test(documento.value.trim())) {

            document.getElementById("documentoError").textContent =
                "El documento debe contener solamente números.";

            valido = false;
        }


        /* CORREO */

        const correoValido =
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (correo.value.trim() === "") {

            document.getElementById("correoError").textContent =
                "El correo es obligatorio.";

            valido = false;

        } else if (!correoValido.test(correo.value.trim())) {

            document.getElementById("correoError").textContent =
                "Ingrese un correo electrónico válido.";

            valido = false;
        }


        /* TELÉFONO */

        if (telefono.value.trim() === "") {

            document.getElementById("telefonoError").textContent =
                "El teléfono es obligatorio.";

            valido = false;

        } else if (!/^[0-9]+$/.test(telefono.value.trim())) {

            document.getElementById("telefonoError").textContent =
                "El teléfono debe contener solamente números.";

            valido = false;
        }


        /* DIRECCIÓN */

        if (direccion.value.trim() === "") {

            document.getElementById("direccionError").textContent =
                "La dirección es obligatoria.";

            valido = false;
        }


        /* CONTRASEÑA */

        if (password.value.trim() === "") {

            document.getElementById("passwordError").textContent =
                "La contraseña es obligatoria.";

            valido = false;

        } else if (password.value.length < 6) {

            document.getElementById("passwordError").textContent =
                "La contraseña debe tener mínimo 6 caracteres.";

            valido = false;
        }


        /* EVITAR ENVÍO SI EXISTEN ERRORES */

        if (!valido) {

            event.preventDefault();

        }

    });

});