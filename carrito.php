<?php

session_start();

require_once "config/conexion.php";

/*
|--------------------------------------------------------------------------
| Verificar sesión
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["id_usuario"])) {

   header("Location: login.php");
   exit;
}

$id_usuario = $_SESSION["id_usuario"];
$nombreUsuario = $_SESSION["nombre"] ?? "";


/*
|--------------------------------------------------------------------------
| Buscar carrito del usuario
|--------------------------------------------------------------------------
*/

$sql = "SELECT id_carrito, total
        FROM carrito
        WHERE id_usuario = ?
        LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

$resultadoCarrito = $stmt->get_result();

$carrito = $resultadoCarrito->fetch_assoc();

$id_carrito = $carrito["id_carrito"] ?? null;
$totalCarrito = $carrito["total"] ?? 0;


/*
|--------------------------------------------------------------------------
| Buscar productos del carrito
|--------------------------------------------------------------------------
*/

$productosCarrito = [];

if ($id_carrito !== null) {

   $sql = "SELECT
                dc.id_detalle,
                dc.cantidad,
                dc.subtotal,
                p.id_producto,
                p.nombre,
                p.precio,
                p.imagen
            FROM detalle_carrito dc
            INNER JOIN producto p
                ON dc.id_producto = p.id_producto
            WHERE dc.id_carrito = ?
            ORDER BY dc.id_detalle ASC";

   $stmt = $conexion->prepare($sql);

   $stmt->bind_param(
      "i",
      $id_carrito
   );

   $stmt->execute();

   $resultadoProductos = $stmt->get_result();

   while ($fila = $resultadoProductos->fetch_assoc()) {

      $productosCarrito[] = $fila;
   }
}


/*
|--------------------------------------------------------------------------
| Cantidad total de productos
|--------------------------------------------------------------------------
*/

$cantidadProductos = 0;

foreach ($productosCarrito as $producto) {

   $cantidadProductos += $producto["cantidad"];
}

?>

<!DOCTYPE html>

<html lang="es">

<head>

   <meta charset="utf-8">

   <meta
      http-equiv="X-UA-Compatible"
      content="IE=edge">

   <meta
      name="viewport"
      content="width=device-width, initial-scale=1">

   <meta
      name="viewport"
      content="initial-scale=1, maximum-scale=1">

   <title>Creatix</title>

   <meta
      name="keywords"
      content="">

   <meta
      name="description"
      content="">

   <meta
      name="author"
      content="">

   <!-- Bootstrap -->

   <link
      rel="stylesheet"
      href="css/bootstrap.min.css">

   <!-- Style -->

   <link
      rel="stylesheet"
      href="css/style.css">

   <!-- Responsive -->

   <link
      rel="stylesheet"
      href="css/responsive.css">

   <!-- Favicon -->

   <link
      rel="icon"
      href="images/fevicon.png"
      type="image/gif">

   <!-- Scrollbar -->

   <link
      rel="stylesheet"
      href="css/jquery.mCustomScrollbar.min.css">

   <!-- Font Awesome -->

   <link
      rel="stylesheet"
      href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">

   <!-- Fancybox -->

   <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css"
      media="screen">

</head>


<body class="main-layout position_head">


   <!-- loader -->

   <div class="loader_bg">

      <div class="loader">

         <img
            src="images/loading.gif"
            alt="#">

      </div>

   </div>

   <!-- end loader -->


   <!-- HEADER -->

   <header>

      <div class="header">

         <div class="container-fluid">

            <div class="row">


               <!-- LOGO -->

               <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">

                  <div class="full">

                     <div class="center-desk">

                        <div class="logo">

                           <a href="index.php">

                              <img
                                 src="images/logo.png"
                                 alt="#">

                           </a>

                        </div>

                     </div>

                  </div>

               </div>


               <!-- MENU -->

               <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">

                  <nav class="navigation navbar navbar-expand-md navbar-dark">


                     <button
                        class="navbar-toggler"
                        type="button"
                        data-toggle="collapse"
                        data-target="#navbarsExample04"
                        aria-controls="navbarsExample04"
                        aria-expanded="false"
                        aria-label="Toggle navigation">

                        <span class="navbar-toggler-icon"></span>

                     </button>


                     <div
                        class="collapse navbar-collapse"
                        id="navbarsExample04">


                        <ul class="navbar-nav mr-auto">


                           <!-- INICIO -->

                           <li class="nav-item">

                              <a
                                 class="nav-link"
                                 href="index.php">

                                 Inicio

                              </a>

                           </li>


                           <!-- NOSOTROS -->

                           <li class="nav-item">

                              <a
                                 class="nav-link"
                                 href="about.php">

                                 Nosotros

                              </a>

                           </li>


                           <!-- CATALOGO -->

                           <li class="nav-item">

                              <a
                                 class="nav-link"
                                 href="glasses.php">

                                 Catalogo

                              </a>

                           </li>


                           <!-- OFERTAS -->

                           <li class="nav-item">

                              <a
                                 class="nav-link"
                                 href="shop.php">

                                 Ofertas

                              </a>

                           </li>


                           <!-- CARRITO -->

                           <li class="nav-item active">

                              <a
                                 class="nav-link"
                                 href="carrito.php">

                                 <i
                                    class="fa fa-shopping-cart"
                                    aria-hidden="true"></i>

                                 Carrito

                              </a>

                           </li>


                           <!-- USUARIO -->

                           <?php if (!empty($nombreUsuario)): ?>


                              <!-- NOMBRE DEL USUARIO -->

                              <li class="nav-item d_none">

                                 <a
                                    class="nav-link"
                                    href="#">

                                    <i
                                       class="fa fa-user"
                                       aria-hidden="true"></i>

                                    <?= htmlspecialchars($nombreUsuario) ?>

                                 </a>

                              </li>


                              <!-- CERRAR SESIÓN -->

                              <li class="nav-item d_none login_btn">
                                 <a class="nav-link" href="Controllers/logout.php">
                                    <i class="fa fa-sign-out" aria-hidden="true"></i>
                                    Cerrar Sesión
                                 </a>
                              </li>

                           <?php else: ?>


                              <!-- INICIAR SESIÓN -->

                              <li class="nav-item d_none login_btn">

                                 <a
                                    class="nav-link"
                                    href="login.php">

                                    <i
                                       class="fa fa-user"
                                       aria-hidden="true"></i>

                                    Iniciar Sesión

                                 </a>

                              </li>


                           <?php endif; ?>


                           <!-- BUSQUEDA -->

                           <li class="nav-item d_none sea_icon">

                              <a
                                 class="nav-link"
                                 href="#">

                                 <i
                                    class="fa fa-shopping-bag"
                                    aria-hidden="true"></i>

                                 <i
                                    class="fa fa-search"
                                    aria-hidden="true"></i>

                              </a>

                           </li>


                        </ul>

                     </div>

                  </nav>

               </div>

            </div>

         </div>

      </div>

   </header>

   <!-- END HEADER -->


   <!-- CARRITO -->

   <div class="glasses">

      <div class="container">


         <!-- TITULO -->

         <div class="row">

            <div class="col-md-10 offset-md-1">

               <div class="titlepage">

                  <h2>Carrito de Compras</h2>

                  <p>

                     Revisa los productos seleccionados antes de confirmar tu pedido.

                  </p>

               </div>

            </div>

         </div>


         <?php if (count($productosCarrito) > 0): ?>


            <!-- TABLA -->

            <div class="table-responsive mt-4">

               <table
                  class="table table-bordered table-hover text-center align-middle">


                  <thead class="thead-dark">

                     <tr>

                        <th>Producto</th>

                        <th>Imagen</th>

                        <th>Precio</th>

                        <th>Cantidad</th>

                        <th>Subtotal</th>

                        <th>Acciones</th>

                     </tr>

                  </thead>


                  <tbody>


                     <?php foreach ($productosCarrito as $producto): ?>


                        <tr>


                           <!-- PRODUCTO -->

                           <td>

                              <?= htmlspecialchars(
                                 $producto["nombre"]
                              ) ?>

                           </td>


                           <!-- IMAGEN -->

                           <td>

                              <img
                                 src="images/<?= htmlspecialchars(
                                                $producto["imagen"]
                                             ) ?>"
                                 alt="<?= htmlspecialchars(
                                          $producto["nombre"]
                                       ) ?>"
                                 width="80">

                           </td>


                           <!-- PRECIO -->

                           <td>

                              $

                              <?= number_format(
                                 $producto["precio"],
                                 0,
                                 ",",
                                 "."
                              ) ?>

                           </td>


                           <!-- CANTIDAD -->

                           <td>

                              <input
                                 type="number"
                                 value="<?= $producto["cantidad"] ?>"
                                 min="1"
                                 class="form-control text-center cantidad-producto"
                                 data-id-detalle="<?= $producto["id_detalle"] ?>">

                           </td>


                           <!-- SUBTOTAL -->

                           <td>

                              $

                              <?= number_format(
                                 $producto["subtotal"],
                                 0,
                                 ",",
                                 "."
                              ) ?>

                           </td>


                           <!-- ACCIONES -->

                           <td>


                              <button
                                 type="button"
                                 class="btn btn-success btn-sm actualizar-carrito"
                                 data-id-detalle="<?= $producto["id_detalle"] ?>">

                                 Actualizar

                              </button>


                              <button
                                 type="button"
                                 class="btn btn-danger btn-sm eliminar-carrito"
                                 data-id-detalle="<?= $producto["id_detalle"] ?>">

                                 Eliminar

                              </button>


                           </td>


                        </tr>


                     <?php endforeach; ?>


                  </tbody>

               </table>

            </div>


            <!-- RESUMEN -->

            <div class="row mt-5">

               <div class="col-md-4 offset-md-8">

                  <div class="card shadow">

                     <div class="card-body">


                        <h4 class="mb-4">

                           Resumen de Compra

                        </h4>


                        <p>

                           Productos:

                           <strong>

                              <?= $cantidadProductos ?>

                           </strong>

                        </p>


                        <p>

                           Subtotal:

                           <strong>

                              $

                              <?= number_format(
                                 $totalCarrito,
                                 0,
                                 ",",
                                 "."
                              ) ?>

                           </strong>

                        </p>


                        <p>

                           Envío:

                           <strong>

                              Pendiente

                           </strong>

                        </p>


                        <hr>


                        <h3>

                           Total:

                           <span style="color:#6fb936">

                              $

                              <?= number_format(
                                 $totalCarrito,
                                 0,
                                 ",",
                                 "."
                              ) ?>

                           </span>

                        </h3>


                        <button
                           class="read_more mt-3">

                           Continuar Compra

                        </button>


                     </div>

                  </div>

               </div>

            </div>


         <?php else: ?>


            <!-- CARRITO VACIO -->

            <div class="text-center mt-5 mb-5">

               <h3>

                  Tu carrito está vacío.

               </h3>


               <p>

                  Agrega productos desde nuestro catálogo.

               </p>


               <a
                  href="glasses.php"
                  class="read_more">

                  Ir al catálogo

               </a>

            </div>


         <?php endif; ?>


      </div>

   </div>

   <!-- END CARRITO -->


   <!-- FOOTER -->

   <footer>

      <div class="footer">

         <div class="container">

            <div class="row">

               <div class="col-md-8 offset-md-2">

                  <ul class="location_icon">


                     <li>

                        <a href="#">

                           <i
                              class="fa fa-phone"
                              aria-hidden="true"></i>

                        </a>

                        <br>

                        +57 3226487766

                     </li>


                     <li>

                        <a href="#">

                           <i
                              class="fa fa-envelope"
                              aria-hidden="true"></i>

                        </a>

                        <br>

                        creatix09@gmail.com

                     </li>


                  </ul>

               </div>

            </div>

         </div>


         <div class="copyright">

            <div class="container">

               <div class="row">

                  <div class="col-md-12">

                     <p>

                        © 2026 Creatix.
                        Todos los derechos reservados.

                     </p>

                  </div>

               </div>

            </div>

         </div>

      </div>

   </footer>

   <!-- END FOOTER -->


   <!-- JAVASCRIPT -->

   <script src="js/jquery.min.js"></script>

   <script src="js/popper.min.js"></script>

   <script src="js/bootstrap.bundle.min.js"></script>

   <script src="js/jquery-3.0.0.min.js"></script>

   <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>

   <script src="js/custom.js"></script>


   <!-- JAVASCRIPT DEL CARRITO -->

   <script>
      const botonesActualizar =
         document.querySelectorAll(".actualizar-carrito");


      botonesActualizar.forEach(boton => {

         boton.addEventListener("click", function() {


            const idDetalle =
               this.dataset.idDetalle;


            const fila =
               this.closest("tr");


            const inputCantidad =
               fila.querySelector(".cantidad-producto");


            const cantidad =
               parseInt(inputCantidad.value);


            if (isNaN(cantidad) || cantidad < 1) {

               alert(
                  "La cantidad debe ser mínimo 1."
               );

               return;

            }


            const datos =
               new FormData();


            datos.append(
               "accion",
               "actualizar"
            );


            datos.append(
               "id_detalle",
               idDetalle
            );


            datos.append(
               "cantidad",
               cantidad
            );


            fetch(
                  "Controllers/carrito.php", {
                     method: "POST",
                     body: datos
                  }
               )

               .then(
                  respuesta =>
                  respuesta.json()
               )

               .then(data => {


                  if (data.success) {

                     alert(
                        data.mensaje
                     );

                     location.reload();

                  } else {

                     alert(
                        data.mensaje
                     );

                  }

               })

               .catch(error => {

                  console.error(
                     "Error:",
                     error
                  );

                  alert(
                     "Ocurrió un error al actualizar el carrito."
                  );

               });


         });

      });


      const botonesEliminar =
         document.querySelectorAll(".eliminar-carrito");


      botonesEliminar.forEach(boton => {


         boton.addEventListener(
            "click",
            function() {


               const idDetalle =
                  this.dataset.idDetalle;


               const confirmar =
                  confirm(
                     "¿Seguro que deseas eliminar este producto del carrito?"
                  );


               if (!confirmar) {

                  return;

               }


               const datos =
                  new FormData();


               datos.append(
                  "accion",
                  "eliminar"
               );


               datos.append(
                  "id_detalle",
                  idDetalle
               );


               fetch(
                     "Controllers/carrito.php", {
                        method: "POST",
                        body: datos
                     }
                  )

                  .then(
                     respuesta =>
                     respuesta.json()
                  )

                  .then(data => {


                     if (data.success) {

                        alert(
                           data.mensaje
                        );

                        location.reload();

                     } else {

                        alert(
                           data.mensaje
                        );

                     }

                  })

                  .catch(error => {

                     console.error(
                        "Error:",
                        error
                     );

                     alert(
                        "Ocurrió un error al eliminar el producto."
                     );

                  });


            }
         );

      });
   </script>


</body>

</html>