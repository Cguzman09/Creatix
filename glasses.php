<?php

session_start();

require_once "Controllers/producto.php";

$usuarioLogueado = isset($_SESSION["id_usuario"]);
$nombreUsuario = $_SESSION["nombre"] ?? "";

?>

<!DOCTYPE html>
<html lang="es">

<head>

   <meta charset="UTF-8">

   <meta http-equiv="X-UA-Compatible" content="IE=edge">

   <meta name="viewport" content="width=device-width, initial-scale=1">

   <title>Creatix</title>

   <meta name="keywords" content="">
   <meta name="description" content="">
   <meta name="author" content="">

   <!-- Bootstrap -->
   <link rel="stylesheet" href="css/bootstrap.min.css">

   <!-- Style -->
   <link rel="stylesheet" href="css/style.css">

   <!-- Responsive -->
   <link rel="stylesheet" href="css/responsive.css">

   <!-- Favicon -->
   <link rel="icon" href="images/fevicon.png" type="image/gif">

   <!-- Scrollbar -->
   <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">

   <!-- Font Awesome -->
   <link
      rel="stylesheet"
      href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">

   <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css"
      media="screen">

   <!-- Ajuste del menú -->
   <style>
      .navigation .navbar-nav {
         align-items: center;
         flex-wrap: nowrap;
      }

      .navigation .navbar-nav .usuario-menu .nav-link {
         white-space: nowrap;
         padding-left: 10px;
         padding-right: 10px;
      }

      .navigation .navbar-nav .login_btn {
         width: auto !important;
         margin-left: 8px;
      }

      .navigation .navbar-nav .login_btn .nav-link {
         display: flex !important;
         align-items: center;
         justify-content: center;

         width: auto !important;
         min-width: 145px !important;

         height: 42px;

         padding: 0 22px !important;

         background: #000000 !important;
         color: #ffffff !important;

         border: 2px solid #000000 !important;
         border-radius: 25px !important;

         font-size: 15px !important;
         font-weight: 500 !important;

         line-height: 1 !important;
         white-space: nowrap !important;

         text-align: center;

         margin: 0 !important;

         transition: all 0.3s ease-in-out;
      }

      .navigation .navbar-nav .login_btn .nav-link:hover {
         background: #03cafc !important;
         border-color: #03cafc !important;
         color: #ffffff !important;
      }

      .navigation .navbar-nav .login_btn .nav-link i {
         margin-right: 7px;
         font-size: 15px;
      }


      /* =========================================
         FILTRO DE PRODUCTOS
         ========================================= */

      .filtro-productos {
         background: #ffffff;
         border-radius: 15px;
         padding: 25px;
         box-shadow: 0 3px 15px rgba(0, 0, 0, 0.10);
      }

      .filtro-productos label {
         font-weight: 600;
         color: #222;
         margin-bottom: 7px;
      }

      .filtro-productos .form-control {
         height: 48px;
         border-radius: 25px;
         border: 1px solid #dddddd;
         padding-left: 18px;
      }

      .filtro-productos .form-control:focus {
         border-color: #03cafc !important;
         box-shadow: 0 0 0 0.15rem rgba(3, 202, 252, 0.20);
      }

      .boton-buscar {
         width: 100%;
         height: 48px;

         border: none;
         border-radius: 25px;

         background: #000000;
         color: #ffffff;

         font-size: 15px;
         font-weight: 500;

         transition: all 0.3s ease;
      }

      .boton-buscar:hover {
         background: #03cafc;
         color: #ffffff;
      }

      .mensaje-no-resultados {
         width: 100%;
         text-align: center;
         padding: 50px 20px;
      }

      .mensaje-no-resultados h3 {
         font-size: 25px;
         font-weight: 600;
         color: #222;
      }

      .mensaje-no-resultados p {
         color: #666;
         margin-top: 10px;
      }


      /* =========================================
         BOTON AGREGAR AL CARRITO
         ========================================= */

      .agregar-carrito {
         margin-top: 15px;
         border-radius: 25px;
         padding: 10px 20px;
         font-weight: 500;
      }
   </style>

</head>


<body class="main-layout position_head">


   <!-- LOADER -->

   <div class="loader_bg">

      <div class="loader">

         <img
            src="images/loading.gif"
            alt="#">

      </div>

   </div>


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

                           <li class="nav-item active">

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

                           <li class="nav-item">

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

                           <?php if ($usuarioLogueado): ?>


                              <!-- NOMBRE -->

                              <li class="nav-item usuario-menu">

                                 <a
                                    class="nav-link"
                                    href="#">

                                    <i
                                       class="fa fa-user"
                                       aria-hidden="true"></i>

                                    Hola,
                                    <?= htmlspecialchars($nombreUsuario) ?>

                                 </a>

                              </li>


                              <!-- CERRAR SESION -->

                              <li class="nav-item login_btn">

                                 <a
                                    class="nav-link"
                                    href="Controllers/logout.php">

                                    <i
                                       class="fa fa-sign-out"
                                       aria-hidden="true"></i>

                                    Cerrar Sesión

                                 </a>

                              </li>


                           <?php else: ?>


                              <!-- INICIAR SESION -->

                              <li class="nav-item login_btn">

                                 <a
                                    class="nav-link"
                                    href="login.php">

                                    Iniciar Sesión

                                 </a>

                              </li>


                           <?php endif; ?>


                        </ul>

                     </div>

                  </nav>

               </div>

            </div>

         </div>

      </div>

   </header>


   <!-- =========================================
        PRODUCTOS
        ========================================= -->

   <div class="glasses">


      <!-- TITULO -->

      <div class="container">

         <div class="row">

            <div class="col-md-10 offset-md-1">

               <div class="titlepage">

                  <h2>Nuestros productos</h2>

                  <p>

                     Explora nuestra colección de productos
                     listos para personalizar a tu estilo.

                  </p>

               </div>

            </div>

         </div>

      </div>


      <!-- =========================================
           BUSCADOR Y FILTROS
           ========================================= -->

      <div class="container mb-5">

         <div class="row justify-content-center">

            <div class="col-lg-10">


               <div class="filtro-productos">


                  <div class="row">


                     <!-- BUSCAR -->

                     <div class="col-md-5 mb-3">

                        <label for="buscarProducto">

                           Buscar producto

                        </label>

                        <input
                           type="text"
                           id="buscarProducto"
                           class="form-control"
                           placeholder="Ej: Mug mágico...">

                     </div>


                     <!-- CATEGORIA -->

                     <div class="col-md-3 mb-3">

                        <label for="filtroCategoria">

                           Categoría

                        </label>

                        <select
                           id="filtroCategoria"
                           class="form-control">

                           <option value="">

                              Todas las categorías

                           </option>

                           <option value="Mugs">

                              Mugs

                           </option>

                           <option value="Camisetas">

                              Camisetas

                           </option>

                        </select>

                     </div>


                     <!-- PRECIO -->

                     <div class="col-md-2 mb-3">

                        <label for="filtroPrecio">

                           Precio máximo

                        </label>

                        <select
                           id="filtroPrecio"
                           class="form-control">

                           <option value="">

                              Todos

                           </option>

                           <option value="20000">

                              $20.000

                           </option>

                           <option value="40000">

                              $40.000

                           </option>

                           <option value="50000">

                              $50.000

                           </option>

                        </select>

                     </div>


                     <!-- BOTON -->

                     <div class="col-md-2 mb-3 d-flex align-items-end">

                        <button
                           type="button"
                           id="btnBuscar"
                           class="boton-buscar">

                           <i
                              class="fa fa-search"
                              aria-hidden="true"></i>

                           Buscar

                        </button>

                     </div>


                  </div>


               </div>

            </div>

         </div>

      </div>


      <!-- =========================================
           PRODUCTOS
           ========================================= -->

      <div class="container-fluid">

         <div
            class="row"
            id="contenedorProductos">


            <?php if (!empty($productos)): ?>


               <?php foreach ($productos as $producto): ?>


                  <div
                     class="col-xl-3 col-lg-3 col-md-6 col-sm-6 producto"

                     data-nombre="<?= htmlspecialchars(
                                       strtolower(
                                          $producto['nombre']
                                       )
                                    ) ?>"

                     data-categoria="<?= htmlspecialchars(
                                          $producto['categoria']
                                       ) ?>"

                     data-precio="<?= htmlspecialchars(
                                       $producto['precio']
                                    ) ?>">


                     <div class="glasses_box">


                        <!-- IMAGEN -->

                        <figure>

                           <img
                              src="images/<?= htmlspecialchars(
                                             $producto['imagen']
                                          ) ?>"

                              alt="<?= htmlspecialchars(
                                       $producto['nombre']
                                    ) ?>">

                        </figure>


                        <!-- PRECIO -->

                        <h3>

                           <span class="blu">$</span>

                           <?= number_format(
                              $producto['precio'],
                              0,
                              ",",
                              "."
                           ) ?>

                        </h3>


                        <!-- NOMBRE -->

                        <p>

                           <?= htmlspecialchars(
                              $producto['nombre']
                           ) ?>

                        </p>


                        <!-- AGREGAR CARRITO -->

                        <button
                           type="button"
                           class="btn btn-success agregar-carrito"

                           data-id="<?= $producto['id_producto'] ?>"

                           data-nombre="<?= htmlspecialchars(
                                             $producto['nombre']
                                          ) ?>"

                           data-precio="<?= $producto['precio'] ?>"

                           data-imagen="images/<?= htmlspecialchars(
                                                   $producto['imagen']
                                                ) ?>">

                           <i
                              class="fa fa-shopping-cart"
                              aria-hidden="true"></i>

                           Agregar al carrito

                        </button>


                     </div>

                  </div>


               <?php endforeach; ?>


            <?php else: ?>


               <div class="col-md-12 text-center">

                  <div class="mensaje-no-resultados">

                     <h3>

                        No hay productos disponibles.

                     </h3>

                     <p>

                        Actualmente no tenemos productos
                        registrados en el catálogo.

                     </p>

                  </div>

               </div>


            <?php endif; ?>


            <!-- MENSAJE SIN RESULTADOS -->

            <div
               id="mensajeNoResultados"
               class="col-md-12 mensaje-no-resultados"
               style="display: none;">

               <h3>

                  No encontramos productos

               </h3>

               <p>

                  Intenta cambiar el nombre,
                  categoría o precio seleccionado.

               </p>

            </div>


         </div>

      </div>


   </div>


   <!-- =========================================
        FOOTER
        ========================================= -->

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


   <!-- =========================================
        JAVASCRIPT
        ========================================= -->

   <script src="js/jquery.min.js"></script>

   <script src="js/popper.min.js"></script>

   <script src="js/bootstrap.bundle.min.js"></script>

   <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>

   <script src="js/custom.js"></script>

   <script src="js/glasses.js"></script>


</body>

</html>