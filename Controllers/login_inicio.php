<?php

session_start();

require_once "../config/conexion.php";


/*
|--------------------------------------------------------------------------
| Verificar que venga del formulario
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Obtener datos del formulario
|--------------------------------------------------------------------------
*/

$correo = trim($_POST["correo"] ?? "");
$password = $_POST["password"] ?? "";


/*
|--------------------------------------------------------------------------
| Verificar campos vacíos
|--------------------------------------------------------------------------
*/

if ($correo === "" || $password === "") {

    header("Location: ../login.php?error=campos");
    exit;
}


/*
|--------------------------------------------------------------------------
| Buscar usuario por correo
|--------------------------------------------------------------------------
*/

$sql = "SELECT id_usuario, nombre, correo, contraseña
        FROM usuario
        WHERE correo = ?
        LIMIT 1";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("s", $correo);

$stmt->execute();

$resultado = $stmt->get_result();


/*
|--------------------------------------------------------------------------
| Verificar si existe el usuario
|--------------------------------------------------------------------------
*/

if ($resultado->num_rows === 0) {

    header("Location: ../login.php?error=usuario");
    exit;
}


$usuario = $resultado->fetch_assoc();


/*
|--------------------------------------------------------------------------
| Verificar contraseña
|--------------------------------------------------------------------------
*/

if (!password_verify($password, $usuario["contraseña"])) {

    header("Location: ../login.php?error=password");
    exit;
}


/*
|--------------------------------------------------------------------------
| Inicio de sesión correcto
|--------------------------------------------------------------------------
*/

$_SESSION["id_usuario"] = $usuario["id_usuario"];

$_SESSION["nombre"] = $usuario["nombre"];

$_SESSION["correo"] = $usuario["correo"];


/*
|--------------------------------------------------------------------------
| Redirigir al catálogo
|--------------------------------------------------------------------------
*/

header("Location: ../glasses.php");

exit;
