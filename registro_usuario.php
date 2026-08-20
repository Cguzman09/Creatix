<?php
require_once('config/conexion.php');
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro | Creatix</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../Css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../Css/Registro.css">

</head>

<body>

    <!-- ================= MENU ================= -->

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">

        <div class="container">

            <a class="navbar-brand" href="../index.php">

                <img
                    src="../images/logo.png"
                    alt="Logo Creatix"
                    class="logo">

            </a>

            <a href="login.php" class="btn btn-login">

                <i class="bi bi-arrow-left"></i>

                Iniciar Sesión

            </a>

        </div>

    </nav>


    <!-- ================= CONTENIDO ================= -->

    <div class="container-fluid">

        <div class="row min-vh-100">


            <!-- PANEL IZQUIERDO -->

            <div
                class="col-lg-5 d-none d-lg-flex flex-column justify-content-center informacion">

                <h1>Únete a Creatix</h1>

                <p>

                    Personaliza camisetas, mugs, gorras, termos,
                    llaveros y mucho más desde una sola plataforma.

                </p>

                <ul>

                    <li>

                        <i class="bi bi-check-circle-fill"></i>

                        Registro rápido y seguro

                    </li>

                    <li>

                        <i class="bi bi-check-circle-fill"></i>

                        Personalización de productos

                    </li>

                    <li>

                        <i class="bi bi-check-circle-fill"></i>

                        Seguimiento de pedidos

                    </li>

                    <li>

                        <i class="bi bi-check-circle-fill"></i>

                        Promociones exclusivas

                    </li>

                </ul>

            </div>


            <!-- ================= FORMULARIO ================= -->

            <div
                class="col-lg-7 d-flex justify-content-center align-items-center">

                <div class="card registro-card shadow">

                    <div class="card-body">

                        <h2>Crear Cuenta</h2>

                        <p>

                            Completa la información para registrarte.

                        </p>


                        <form
                            id="formRegistro"
                            action="../Controllers/registro_usuario.php"
                            method="POST">


                            <div class="row">


                                <!-- NOMBRE -->

                                <div class="col-md-6 mb-3">

                                    <label for="nombre">
                                        Nombre Completo
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nombre"
                                        name="nombre"
                                        placeholder="Ingrese su nombre"
                                        maxlength="30"
                                        required>

                                </div>


                                <!-- DOCUMENTO -->

                                <div class="col-md-6 mb-3">

                                    <label for="documento">
                                        Documento
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="documento"
                                        name="documento"
                                        placeholder="Documento"
                                        maxlength="10"
                                        required>

                                </div>

                            </div>


                            <!-- CORREO -->

                            <div class="mb-3">

                                <label for="correo">
                                    Correo Electrónico
                                </label>

                                <input
                                    type="email"
                                    class="form-control"
                                    id="correo"
                                    name="correo"
                                    placeholder="correo@ejemplo.com"
                                    maxlength="50"
                                    required>

                            </div>


                            <!-- TELÉFONO -->

                            <div class="mb-3">

                                <label for="telefono">
                                    Teléfono
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="telefono"
                                    name="telefono"
                                    placeholder="3001234567"
                                    maxlength="10"
                                    required>

                            </div>


                            <!-- DIRECCIÓN -->

                            <div class="mb-3">

                                <label for="direccion">
                                    Dirección
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="direccion"
                                    name="direccion"
                                    placeholder="Dirección"
                                    maxlength="30"
                                    required>

                            </div>


                            <!-- CONTRASEÑA -->

                            <div class="mb-3 position-relative">

                                <label for="password">
                                    Contraseña
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Mínimo 8 caracteres"
                                    minlength="6"
                                    required>

                                <i
                                    class="bi bi-eye-slash"
                                    id="mostrarPassword">
                                </i>

                            </div>


                            <!-- BOTÓN -->

                            <button
                                class="btn btn-primary w-100"
                                type="submit">

                                Crear Cuenta

                            </button>


                        </form>


                        <!-- LOGIN -->

                        <div class="text-center mt-4">

                            ¿Ya tienes una cuenta?

                            <a href="login.php">

                                Iniciar Sesión

                            </a>

                        </div>


                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ================= FOOTER ================= -->

    <footer>

        <div class="container text-center">

            <h5>Creatix</h5>

            <p>

                Plataforma para la personalización de productos.

            </p>

            <p>

                contacto@creatix.com

            </p>

            <small>

                © 2026 Creatix. Todos los derechos reservados.

            </small>

        </div>

    </footer>


    <!-- Bootstrap JS -->

    <script src="../Js/bootstrap.bundle.min.js"></script>


    <!-- JavaScript del registro -->

    <script src="..//js/registro_usuario.js"></script>

</body>

</html>