<?php

// Conexión con la base de datos
require_once "../config/conexion.php";

// Verificar que el formulario haya sido enviado mediante POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

// Recibir los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$documento = trim($_POST["documento"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$password = trim($_POST["password"] ?? "");

// Verificar campos vacíos
if (
    $nombre === "" ||
    $documento === "" ||
    $correo === "" ||
    $telefono === "" ||
    $direccion === "" ||
    $password === ""
) {
    die("Todos los campos son obligatorios.");
}

// Verificar correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("El correo electrónico no es válido.");
}

// Verificar si el correo ya existe
$consulta = $conexion->prepare(
    "SELECT id_usuario
     FROM Usuario
     WHERE correo = ?"
);

$consulta->bind_param("s", $correo);
$consulta->execute();

$resultado = $consulta->get_result();

if ($resultado->num_rows > 0) {

    $consulta->close();
    $conexion->close();

    die("El correo electrónico ya está registrado.");
}

// Encriptar contraseña
$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// Insertar usuario
$insertar = $conexion->prepare(
    "INSERT INTO Usuario
    (
        nombre,
        documento,
        correo,
        telefono,
        direccion,
        contraseña
    )
    VALUES (?, ?, ?, ?, ?, ?)"
);

$insertar->bind_param(
    "ssssss",
    $nombre,
    $documento,
    $correo,
    $telefono,
    $direccion,
    $passwordHash
);

// Ejecutar INSERT
if ($insertar->execute()) {

?>

    <!DOCTYPE html>
    <html lang="es">

    <head>

        <meta charset="UTF-8">

        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Registro exitoso | Creatix</title>

        <style>
            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: Arial, sans-serif;
                background: #f5f5f5;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .mensaje {
                background: white;
                width: 90%;
                max-width: 500px;
                padding: 45px 30px;
                text-align: center;
                border-radius: 15px;
                box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
            }

            .icono {
                width: 70px;
                height: 70px;
                background: #28a745;
                color: white;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 40px;
                margin: 0 auto 20px;
            }

            h1 {
                color: #222;
                margin-bottom: 15px;
            }

            p {
                color: #666;
                font-size: 16px;
                margin-bottom: 25px;
            }

            .boton {
                display: inline-block;
                padding: 12px 30px;
                background: #007bff;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-size: 16px;
            }

            .boton:hover {
                background: #0056b3;
            }
        </style>

    </head>

    <body>

        <div class="mensaje">

            <div class="icono">
                ✓
            </div>

            <h1>¡Registro exitoso!</h1>

            <p>
                Tu usuario ha sido registrado correctamente.
                Ya puedes iniciar sesión en Creatix.
            </p>

            <a href="../login.php" class="boton">
                Iniciar Sesión
            </a>

        </div>

    </body>

    </html>

<?php

} else {

    echo "Error al registrar el usuario: " . $insertar->error;
}

// Cerrar conexiones
$insertar->close();
$consulta->close();
$conexion->close();

?>