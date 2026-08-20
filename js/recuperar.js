/*=========================================
        CREATIX
        RECUPERAR CONTRASEÑA
=========================================*/

// Obtener elementos del formulario
const formulario = document.getElementById("formRecuperar");
const correo = document.getElementById("correo");
const mensaje = document.getElementById("mensaje");

// Expresión regular para validar el correo
const expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// Evento del formulario
formulario.addEventListener("submit", function (e) {

    // Evita que el formulario se envíe
    e.preventDefault();

    // Elimina espacios en blanco
    const email = correo.value.trim();

    // Validar campo vacío
    if (email === "") {

        mensaje.innerHTML = `
            <div class="alert alert-danger">
                Debes ingresar tu correo electrónico.
            </div>
        `;

        correo.focus();
        return;
    }

    // Validar formato del correo
    if (!expresionCorreo.test(email)) {

        mensaje.innerHTML = `
            <div class="alert alert-warning">
                Ingresa un correo electrónico válido.
            </div>
        `;

        correo.focus();
        return;
    }

    // Simulación del envío del correo
    mensaje.innerHTML = `
        <div class="alert alert-success">
            Se ha enviado un enlace de recuperación a tu correo electrónico.
        </div>
    `;

    // Limpiar formulario
    formulario.reset();

});