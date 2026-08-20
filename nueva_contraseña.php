<?php

session_start();

require_once "config/conexion.php";

/*
|--------------------------------------------------------------------------
| Verificar que el usuario haya pasado por recuperación
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION["recuperar_id"]) ||
    !isset($_SESSION["recuperar_correo"])
) {

    header("Location: recuperar.php");
    exit;
}


$id_usuario = $_SESSION["recuperar_id"];
$correo = $_SESSION["recuperar_correo"];

$mensaje = "";
$tipoMensaje = "";


/*
|--------------------------------------------------------------------------
| Procesar nueva contraseña
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST["password"] ?? "";
    $confirmarPassword = $_POST["confirmar_password"] ?? "";


    /*
    |--------------------------------------------------------------------------
    | Validar campos
    |--------------------------------------------------------------------------
    */

    if ($password === "" || $confirmarPassword === "") {

        $mensaje = "Debes completar todos los campos.";
        $tipoMensaje = "danger";
    } elseif (strlen($password) < 6) {

        $mensaje = "La contraseña debe tener mínimo 6 caracteres.";
        $tipoMensaje = "danger";
    } elseif ($password !== $confirmarPassword) {

        $mensaje = "Las contraseñas no coinciden.";
        $tipoMensaje = "danger";
    } else {

        /*
        |--------------------------------------------------------------------------
        | Crear hash seguro
        |--------------------------------------------------------------------------
        */

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        /*
        |--------------------------------------------------------------------------
        | Actualizar contraseña
        |--------------------------------------------------------------------------
        */

        $sql = "UPDATE usuario
                SET contraseña = ?
                WHERE id_usuario = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "si",
            $passwordHash,
            $id_usuario
        );

        $stmt->execute();


        /*
        |--------------------------------------------------------------------------
        | Eliminar datos temporales de recuperación
        |--------------------------------------------------------------------------
        */

        unset($_SESSION["recuperar_id"]);
        unset($_SESSION["recuperar_correo"]);


        /*
        |--------------------------------------------------------------------------
        | Redirigir al login
        |--------------------------------------------------------------------------
        */

        header("Location: login.php?recuperada=1");
        exit;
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

    <title>Nueva Contraseña | Creatix</title>


    <!-- Bootstrap -->

    <link
        rel="stylesheet"
        href="css/bootstrap.min.css">


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <!-- CSS -->

    <link
        rel="stylesheet"
        href="css/recuperar.css">

</head>


<body>


    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark shadow barra">

        <div class="container">


            <a
                class="navbar-brand"
                href="index.php">

                <img
                    src="images/logo.png"
                    alt="Logo Creatix"
                    class="logo">

            </a>


            <a
                href="login.php"
                class="btn btn-login">

                <i class="bi bi-arrow-left"></i>

                Iniciar Sesión

            </a>


        </div>

    </nav>


    <!-- CONTENIDO -->

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-5 col-md-7">


                <div class="card recuperar-card shadow">

                    <div class="card-body">


                        <div class="text-center">


                            <i
                                class="bi bi-shield-lock-fill icono"></i>


                            <h2 class="mt-3">

                                Nueva contraseña

                            </h2>


                            <p class="text-muted">

                                Crea una nueva contraseña para tu cuenta.

                            </p>


                            <p class="text-muted">

                                <?= htmlspecialchars($correo) ?>

                            </p>


                        </div>


                        <form
                            method="POST"
                            action="nueva_contraseña.php">


                            <!-- Nueva contraseña -->

                            <div class="mb-3">


                                <label class="form-label">

                                    Nueva contraseña

                                </label>


                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Nueva contraseña"
                                    minlength="6"
                                    required>


                            </div>


                            <!-- Confirmar contraseña -->

                            <div class="mb-3">


                                <label class="form-label">

                                    Confirmar contraseña

                                </label>


                                <input
                                    type="password"
                                    name="confirmar_password"
                                    class="form-control"
                                    placeholder="Repite la contraseña"
                                    minlength="6"
                                    required>


                            </div>


                            <!-- Botón -->

                            <div class="d-grid">


                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    Cambiar contraseña

                                </button>


                            </div>


                        </form>


                        <?php if ($mensaje !== ""): ?>

                            <div
                                class="alert alert-<?= $tipoMensaje ?> mt-4 text-center">

                                <?= htmlspecialchars($mensaje) ?>

                            </div>

                        <?php endif; ?>


                        <hr>


                        <div class="text-center">


                            <a href="login.php">

                                Volver a iniciar sesión

                            </a>


                        </div>


                    </div>

                </div>


            </div>

        </div>

    </div>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="container">

            <p>

                © 2026 Creatix. Todos los derechos reservados.

            </p>

        </div>

    </footer>


    <!-- Bootstrap -->

    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>