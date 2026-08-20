/*====================================
        REGISTRO CREATIX
=====================================*/

// Esperar que cargue toda la página
document.addEventListener("DOMContentLoaded", function () {

    // Formulario
    const formulario = document.getElementById("formRegistro");

    // Icono mostrar contraseña
    const icono = document.getElementById("mostrarPassword");

    // Campo contraseña
    const password = document.getElementById("password");


    /*====================================
            MOSTRAR CONTRASEÑA
    =====================================*/

    icono.addEventListener("click", function () {

        if (password.type === "password") {

            password.type = "text";

            icono.classList.remove("bi-eye-slash");
            icono.classList.add("bi-eye");

        } else {

            password.type = "password";

            icono.classList.remove("bi-eye");
            icono.classList.add("bi-eye-slash");

        }

    });


    /*====================================
            VALIDAR FORMULARIO
    =====================================*/

    formulario.addEventListener("submit", function (e) {

        e.preventDefault();

        let nombre = document.getElementById("nombre").value.trim();
        let documento = document.getElementById("documento").value.trim();
        let correo = document.getElementById("correo").value.trim();
        let telefono = document.getElementById("telefono").value.trim();
        let direccion = document.getElementById("direccion").value.trim();
        let clave = document.getElementById("password").value.trim();

        // Expresión regular para correo
        let expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // Validar nombre
        if (nombre === "") {

            alert("Debe ingresar el nombre completo.");

            return;

        }

        // Validar documento
        if (documento === "") {

            alert("Debe ingresar el documento.");

            return;

        }

        if (isNaN(documento)) {

            alert("El documento debe contener solo números.");

            return;

        }

        // Validar correo
        if (!expresionCorreo.test(correo)) {

            alert("Ingrese un correo electrónico válido.");

            return;

        }

        // Validar teléfono
        if (telefono.length < 10) {

            alert("Ingrese un número de teléfono válido.");

            return;

        }

        // Validar dirección
        if (direccion === "") {

            alert("Debe ingresar la dirección.");

            return;

        }

        // Validar contraseña
        if (clave.length < 8) {

            alert("La contraseña debe tener mínimo 8 caracteres.");

            return;

        }

        // Registro exitoso
        alert("¡Registro realizado correctamente!");

        formulario.reset();

        password.type = "password";

        icono.classList.remove("bi-eye");
        icono.classList.add("bi-eye-slash");

    });

});