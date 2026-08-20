<?php

require_once __DIR__ . "/../config/conexion.php";

$sql = "SELECT 
            p.id_producto,
            p.nombre,
            p.descripcion,
            p.precio,
            p.imagen,
            p.disponibilidad,
            c.id_categoria,
            c.nombre AS categoria
        FROM producto p
        INNER JOIN categoria c 
            ON p.id_categoria = c.id_categoria
        ORDER BY p.id_producto ASC";

$resultado = $conexion->query($sql);

$productos = [];

while ($fila = $resultado->fetch_assoc()) {
    $productos[] = $fila;
}
