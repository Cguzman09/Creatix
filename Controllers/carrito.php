<?php

session_start();

require_once "../config/conexion.php";

header("Content-Type: application/json; charset=UTF-8");

/*
|--------------------------------------------------------------------------
| Verificar sesión
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["id_usuario"])) {

    echo json_encode([
        "success" => false,
        "mensaje" => "Debes iniciar sesión."
    ]);

    exit;
}

$id_usuario = $_SESSION["id_usuario"];


/*
|--------------------------------------------------------------------------
| Identificar acción
|--------------------------------------------------------------------------
*/

$accion = $_POST["accion"] ?? "agregar";


/*
|--------------------------------------------------------------------------
| AGREGAR PRODUCTO
|--------------------------------------------------------------------------
*/

if ($accion === "agregar") {

    $id_producto = intval($_POST["id_producto"] ?? 0);

    if ($id_producto <= 0) {

        echo json_encode([
            "success" => false,
            "mensaje" => "Producto no válido."
        ]);

        exit;
    }


    /*
    | Buscar producto
    */

    $sql = "SELECT id_producto, precio
            FROM producto
            WHERE id_producto = ?
            LIMIT 1";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_producto);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {

        echo json_encode([
            "success" => false,
            "mensaje" => "El producto no existe."
        ]);

        exit;
    }

    $producto = $resultado->fetch_assoc();

    $precio = (int)$producto["precio"];


    /*
    | Buscar carrito
    */

    $sql = "SELECT id_carrito
            FROM carrito
            WHERE id_usuario = ?
            LIMIT 1";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();


    /*
    | Crear carrito si no existe
    */

    if ($resultado->num_rows === 0) {

        $fecha = date("Y-m-d");
        $total = 0;

        $sql = "INSERT INTO carrito
                (fecha, total, id_usuario)
                VALUES (?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param(
            "sii",
            $fecha,
            $total,
            $id_usuario
        );

        $stmt->execute();

        $id_carrito = $conexion->insert_id;
    } else {

        $carrito = $resultado->fetch_assoc();

        $id_carrito = $carrito["id_carrito"];
    }


    /*
    | Verificar si producto ya existe
    */

    $sql = "SELECT id_detalle, cantidad
            FROM detalle_carrito
            WHERE id_carrito = ?
            AND id_producto = ?
            LIMIT 1";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "ii",
        $id_carrito,
        $id_producto
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    /*
    | Producto existente
    */

    if ($resultado->num_rows > 0) {

        $detalle = $resultado->fetch_assoc();

        $id_detalle = $detalle["id_detalle"];

        $cantidad = $detalle["cantidad"] + 1;

        $subtotal = $cantidad * $precio;


        $sql = "UPDATE detalle_carrito
                SET cantidad = ?, subtotal = ?
                WHERE id_detalle = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "iii",
            $cantidad,
            $subtotal,
            $id_detalle
        );

        $stmt->execute();
    } else {

        /*
        | Producto nuevo
        */

        $cantidad = 1;

        $subtotal = $precio;


        $sql = "INSERT INTO detalle_carrito
                (cantidad, subtotal, id_carrito, id_producto)
                VALUES (?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "iiii",
            $cantidad,
            $subtotal,
            $id_carrito,
            $id_producto
        );

        $stmt->execute();
    }


    /*
    | Actualizar total
    */

    $sql = "SELECT SUM(subtotal) AS total
            FROM detalle_carrito
            WHERE id_carrito = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "i",
        $id_carrito
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    $fila = $resultado->fetch_assoc();

    $total = (int)($fila["total"] ?? 0);


    $sql = "UPDATE carrito
            SET total = ?
            WHERE id_carrito = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ii",
        $total,
        $id_carrito
    );

    $stmt->execute();


    echo json_encode([
        "success" => true,
        "mensaje" => "Producto agregado al carrito.",
        "total" => $total
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| ACTUALIZAR CANTIDAD
|--------------------------------------------------------------------------
*/

if ($accion === "actualizar") {

    $id_detalle = intval($_POST["id_detalle"] ?? 0);

    $cantidad = intval($_POST["cantidad"] ?? 0);


    if ($id_detalle <= 0 || $cantidad <= 0) {

        echo json_encode([
            "success" => false,
            "mensaje" => "Datos no válidos."
        ]);

        exit;
    }


    /*
    | Buscar detalle y verificar que pertenezca
    | al usuario actual
    */

    $sql = "SELECT
                dc.id_detalle,
                p.precio,
                dc.id_carrito
            FROM detalle_carrito dc

            INNER JOIN carrito c
                ON dc.id_carrito = c.id_carrito

            INNER JOIN producto p
                ON dc.id_producto = p.id_producto

            WHERE dc.id_detalle = ?
            AND c.id_usuario = ?

            LIMIT 1";


    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ii",
        $id_detalle,
        $id_usuario
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows === 0) {

        echo json_encode([
            "success" => false,
            "mensaje" => "El producto no pertenece a tu carrito."
        ]);

        exit;
    }


    $detalle = $resultado->fetch_assoc();

    $precio = (int)$detalle["precio"];

    $id_carrito = $detalle["id_carrito"];


    /*
    | Calcular nuevo subtotal
    */

    $subtotal = $precio * $cantidad;


    /*
    | Actualizar detalle
    */

    $sql = "UPDATE detalle_carrito

            SET cantidad = ?,
                subtotal = ?

            WHERE id_detalle = ?";


    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "iii",
        $cantidad,
        $subtotal,
        $id_detalle
    );

    $stmt->execute();


    /*
    | Recalcular total
    */

    $sql = "SELECT SUM(subtotal) AS total
            FROM detalle_carrito
            WHERE id_carrito = ?";


    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "i",
        $id_carrito
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    $fila = $resultado->fetch_assoc();

    $total = (int)($fila["total"] ?? 0);


    /*
    | Guardar nuevo total
    */

    $sql = "UPDATE carrito
            SET total = ?
            WHERE id_carrito = ?";


    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ii",
        $total,
        $id_carrito
    );

    $stmt->execute();


    echo json_encode([
        "success" => true,
        "mensaje" => "Cantidad actualizada.",
        "total" => $total
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| ELIMINAR PRODUCTO
|--------------------------------------------------------------------------
*/

if ($accion === "eliminar") {

    $id_detalle = intval($_POST["id_detalle"] ?? 0);

    if ($id_detalle <= 0) {

        echo json_encode([
            "success" => false,
            "mensaje" => "Detalle no válido."
        ]);

        exit;
    }


    /*
    | Buscar el detalle y verificar que
    | pertenezca al usuario actual
    */

    $sql = "SELECT dc.id_detalle, dc.id_carrito
            FROM detalle_carrito dc

            INNER JOIN carrito c
                ON dc.id_carrito = c.id_carrito

            WHERE dc.id_detalle = ?
            AND c.id_usuario = ?

            LIMIT 1";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ii",
        $id_detalle,
        $id_usuario
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows === 0) {

        echo json_encode([
            "success" => false,
            "mensaje" => "El producto no pertenece a tu carrito."
        ]);

        exit;
    }


    $detalle = $resultado->fetch_assoc();

    $id_carrito = $detalle["id_carrito"];


    /*
    | Eliminar producto
    */

    $sql = "DELETE FROM detalle_carrito
            WHERE id_detalle = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "i",
        $id_detalle
    );

    $stmt->execute();


    /*
    | Recalcular total del carrito
    */

    $sql = "SELECT SUM(subtotal) AS total
            FROM detalle_carrito
            WHERE id_carrito = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "i",
        $id_carrito
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    $fila = $resultado->fetch_assoc();

    $total = (int)($fila["total"] ?? 0);


    /*
    | Actualizar total
    */

    $sql = "UPDATE carrito
            SET total = ?
            WHERE id_carrito = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ii",
        $total,
        $id_carrito
    );

    $stmt->execute();


    echo json_encode([
        "success" => true,
        "mensaje" => "Producto eliminado del carrito.",
        "total" => $total
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| Acción desconocida
|--------------------------------------------------------------------------
*/

echo json_encode([
    "success" => false,
    "mensaje" => "Acción no válida."
]);
