<?php

/**
 * conexion.php
 * Conexión a la base de datos MySQL mediante MySQLi.
 * Ajusta las credenciales según tu servidor.
 */

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "creatix";

// Mostrar los errores de MySQLi como excepciones
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
