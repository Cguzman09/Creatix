<?php

require_once "../config/conexion.php";

// Verificar que el formulario haya sido enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

// Recibir los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$password = trim($_POST["password"] ?? "");

// Validar campos
if ($nombre === "" || $correo === "" || $password === "") {
    die("Todos los campos son obligatorios.");
}

// Validar correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("El correo electrónico no es válido.");
}

// Verificar si el correo ya existe
$consulta = $conexion->prepare(
    "SELECT id_usuario FROM Usuario WHERE correo = ?"
);

$consulta->bind_param("s", $correo);
$consulta->execute();

$resultado = $consulta->get_result();

if ($resultado->num_rows > 0) {
    die("El correo electrónico ya está registrado.");
}

// Encriptar contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Registrar usuario
$insertar = $conexion->prepare(
    "INSERT INTO Usuario (nombre, correo, contraseña)
     VALUES (?, ?, ?)"
);

$insertar->bind_param(
    "sss",
    $nombre,
    $correo,
    $passwordHash
);

if ($insertar->execute()) {

    echo "Usuario registrado correctamente.";
} else {

    echo "Error al registrar el usuario.";
}

$insertar->close();
$consulta->close();
$conexion->close();
