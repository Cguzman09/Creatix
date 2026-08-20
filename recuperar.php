<?php

session_start();

require_once "config/conexion.php";

$mensaje = "";
$tipoMensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"] ?? "");

    if ($correo === "") {

        $mensaje = "Por favor, ingresa tu correo electrónico.";
        $tipoMensaje = "danger";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Ingresa un correo electrónico válido.";
        $tipoMensaje = "danger";
    } else {

        /*
        |--------------------------------------------------------------------------
        | Buscar usuario
        |--------------------------------------------------------------------------
        */

        $sql = "SELECT id_usuario, nombre, correo
                FROM usuario
                WHERE correo = ?
                LIMIT 1";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "s",
            $correo
        );

        $stmt->execute();

        $resultado = $stmt->get_result();


        if ($resultado->num_rows === 0) {

            $mensaje = "No existe una cuenta registrada con ese correo.";
            $tipoMensaje = "danger";
        } else {

            $usuario = $resultado->fetch_assoc();

            /*
            |--------------------------------------------------------------------------
            | Guardar temporalmente el usuario para continuar
            |--------------------------------------------------------------------------
            */

            $_SESSION["recuperar_id"] = $usuario["id_usuario"];
            $_SESSION["recuperar_correo"] = $usuario["correo"];

            header("Location: nueva_contraseña.php");

            exit;
        }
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

    <title>Recuperar Contraseña | Creatix</title>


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
                                class="bi bi-envelope-lock-fill icono"></i>


                            <h2 class="mt-3">

                                Recuperar contraseña

                            </h2>


                            <p class="text-muted">

                                Ingresa el correo electrónico asociado a tu cuenta.

                                <br>

                                Te permitiremos establecer una nueva contraseña.

                            </p>


                        </div>


                        <form
                            method="POST"
                            action="recuperar.php">


                            <div class="mb-3">


                                <label class="form-label">

                                    Correo electrónico

                                </label>


                                <input
                                    type="email"
                                    name="correo"
                                    class="form-control"
                                    placeholder="correo@ejemplo.com"
                                    required>


                            </div>


                            <div class="d-grid">


                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    Continuar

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


                            ¿Recordaste tu contraseña?


                            <br>


                            <a href="login.php">

                                Iniciar sesión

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