<?php

require_once('config/conexion.php');

$mensaje = "";
$tipoMensaje = "";


/*
|--------------------------------------------------------------------------
| Mensaje de recuperación de contraseña
|--------------------------------------------------------------------------
*/

if (isset($_GET["recuperada"]) && $_GET["recuperada"] == "1") {

    $mensaje = "Tu contraseña fue actualizada correctamente.";
    $tipoMensaje = "exito";
}


/*
|--------------------------------------------------------------------------
| Mensajes de inicio de sesión
|--------------------------------------------------------------------------
*/

if (isset($_GET["error"])) {

    if ($_GET["error"] === "campos") {

        $mensaje = "Por favor, completa todos los campos.";
        $tipoMensaje = "error";
    } elseif ($_GET["error"] === "usuario") {

        $mensaje = "El correo electrónico no está registrado.";
        $tipoMensaje = "error";
    } elseif ($_GET["error"] === "password") {

        $mensaje = "La contraseña es incorrecta.";
        $tipoMensaje = "error";
    }
}

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Creatix</title>


    <link
        rel="stylesheet"
        href="css/login.css">


    <style>
        /*
        |--------------------------------------------------------------------------
        | Mensajes
        |--------------------------------------------------------------------------
        */

        .mensaje-error {

            background: #ffe5e5;

            color: #d60000;

            border: 1px solid #ffb3b3;

            border-radius: 10px;

            padding: 12px 15px;

            margin-bottom: 20px;

            text-align: center;

            font-size: 14px;

            font-weight: 500;

        }


        .mensaje-exito {

            background: #e5f8e9;

            color: #218838;

            border: 1px solid #a8dfb2;

            border-radius: 10px;

            padding: 12px 15px;

            margin-bottom: 20px;

            text-align: center;

            font-size: 14px;

            font-weight: 500;

        }
    </style>

</head>


<body>


    <div class="login-container">


        <!-- HEADER -->

        <header class="login-header">


            <a
                href="index.php"
                class="btn-volver">

                ← Volver al inicio

            </a>


            <a href="index.php">

                <img
                    src="images/logo.png"
                    alt="Logo Creatix"
                    class="logo-login">

            </a>


            <p>

                PERSONALIZA TUS IDEAS

            </p>


        </header>



        <!-- LOGIN -->

        <div class="login-card">


            <h2>

                Iniciar Sesión

            </h2>


            <!-- MENSAJE -->

            <?php if ($mensaje !== ""): ?>

                <div
                    class="<?= $tipoMensaje === 'exito'
                                ? 'mensaje-exito'
                                : 'mensaje-error' ?>">

                    <?= htmlspecialchars($mensaje) ?>

                </div>

            <?php endif; ?>



            <!-- FORMULARIO -->

            <form
                id="loginForm"
                action="Controllers/login_inicio.php"
                method="POST">


                <input
                    type="email"
                    id="correo"
                    name="correo"
                    placeholder="Correo electrónico"
                    required>


                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Contraseña"
                    required>


                <button type="submit">

                    Ingresar

                </button>


            </form>



            <!-- OPCIONES -->

            <div class="opciones">


                <a href="recuperar.php">

                    ¿Olvidaste tu contraseña?

                </a>


                <a href="registro_usuario.php">

                    Registrarse

                </a>


            </div>


        </div>



        <!-- FOOTER -->

        <footer>


            <p>

                Plataforma especializada en la personalización de productos.

            </p>


            <p>

                contacto@creatix.com

            </p>


            <small>

                © 2026 Creatix. Todos los derechos reservados.

            </small>


        </footer>


    </div>


</body>

</html>