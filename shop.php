<?php
session_start();

$usuarioLogueado = isset($_SESSION["id_usuario"]);
$nombreUsuario = $_SESSION["nombre"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">

<head>
   <!-- basic -->
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">

   <!-- mobile metas -->
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="viewport" content="initial-scale=1, maximum-scale=1">

   <!-- site metas -->
   <title>Creatix</title>
   <meta name="keywords" content="">
   <meta name="description" content="">
   <meta name="author" content="">

   <!-- bootstrap css -->
   <link rel="stylesheet" href="css/bootstrap.min.css">

   <!-- style css -->
   <link rel="stylesheet" href="css/style.css">

   <!-- Responsive -->
   <link rel="stylesheet" href="css/responsive.css">

   <!-- fevicon -->
   <link rel="icon" href="images/fevicon.png" type="image/gif" />

   <!-- Scrollbar Custom CSS -->
   <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">

   <!-- Fancybox -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
</head>

<body class="main-layout position_head">

   <!-- loader -->
   <div class="loader_bg">
      <div class="loader">
         <img src="images/loading.gif" alt="#" />
      </div>
   </div>
   <!-- end loader -->


   <!-- header -->
   <header>

      <div class="header">

         <div class="container-fluid">

            <div class="row">

               <!-- logo -->
               <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">

                  <div class="full">

                     <div class="center-desk">

                        <div class="logo">

                           <a href="index.php">
                              <img src="images/logo.png" alt="#" />
                           </a>

                        </div>

                     </div>

                  </div>

               </div>


               <!-- menu -->
               <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">

                  <nav class="navigation navbar navbar-expand-md navbar-dark">

                     <button class="navbar-toggler"
                        type="button"
                        data-toggle="collapse"
                        data-target="#navbarsExample04"
                        aria-controls="navbarsExample04"
                        aria-expanded="false"
                        aria-label="Toggle navigation">

                        <span class="navbar-toggler-icon"></span>

                     </button>


                     <div class="collapse navbar-collapse" id="navbarsExample04">

                        <ul class="navbar-nav mr-auto">

                           <!-- Inicio -->
                           <li class="nav-item">

                              <a class="nav-link" href="index.php">
                                 Inicio
                              </a>

                           </li>


                           <!-- Nosotros -->
                           <li class="nav-item">

                              <a class="nav-link" href="about.php">
                                 Nosotros
                              </a>

                           </li>


                           <!-- Catalogo -->
                           <li class="nav-item">

                              <a class="nav-link" href="glasses.php">
                                 Catalogo
                              </a>

                           </li>


                           <!-- Ofertas -->
                           <li class="nav-item active">

                              <a class="nav-link" href="shop.php">
                                 Ofertas
                              </a>

                           </li>


                           <!-- Carrito -->
                           <li class="nav-item">

                              <a class="nav-link" href="carrito.php">

                                 <i class="fa fa-shopping-cart" aria-hidden="true"></i>

                                 Carrito

                              </a>

                           </li>


                           <!-- Usuario -->

                           <?php if ($usuarioLogueado): ?>

                              <!-- Nombre del usuario -->

                              <li class="nav-item d_none">

                                 <a class="nav-link" href="#">

                                    <i class="fa fa-user" aria-hidden="true"></i>

                                    <?= htmlspecialchars($nombreUsuario) ?>

                                 </a>

                              </li>


                              <!-- Cerrar sesión -->

                              <li class="nav-item d_none login_btn">
                                 <a class="nav-link" href="Controllers/logout.php">
                                    <i class="fa fa-sign-out" aria-hidden="true"></i>
                                    Cerrar Sesión
                                 </a>
                              </li>


                           <?php else: ?>

                              <!-- Iniciar sesión -->

                              <li class="nav-item d_none login_btn">

                                 <a class="nav-link" href="login.php">

                                    <i class="fa fa-user" aria-hidden="true"></i>

                                    Iniciar Sesión

                                 </a>

                              </li>

                           <?php endif; ?>


                           <!-- Busqueda -->

                           <li class="nav-item d_none sea_icon">

                              <a class="nav-link" href="#">

                                 <i class="fa fa-shopping-bag" aria-hidden="true"></i>

                                 <i class="fa fa-search" aria-hidden="true"></i>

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

   <!-- end header -->


   <!-- Our shop section -->

   <div id="about" class="shop">

      <div class="container-fluid">

         <div class="row">

            <div class="col-md-5">

               <div class="shop_img">

                  <figure>
                     <img src="images/shop_img.png" alt="#" />
                  </figure>

               </div>

            </div>


            <div class="col-md-7 padding_right0">

               <div class="max_width">

                  <div class="titlepage">

                     <h2>
                        Los mejores productos en nuestra tienda
                     </h2>

                     <p>
                        Descubre nuestra amplia selección de productos
                        personalizables, diseñados para adaptarse a tus gustos
                        y necesidades. En Creatix podrás crear artículos únicos
                        con diseños exclusivos, ideales para regalar,
                        promocionar tu marca o expresar tu estilo.
                     </p>

                     <a class="read_more" href="glasses.php">
                        Compra ahora
                     </a>

                  </div>

               </div>

            </div>

         </div>

      </div>

   </div>

   <!-- end Our shop section -->


   <!-- footer -->

   <footer>

      <div class="footer">

         <div class="container">

            <div class="row">

               <div class="col-md-8 offset-md-2">

                  <ul class="location_icon">

                     <li>

                        <a href="#">
                           <i class="fa fa-phone" aria-hidden="true"></i>
                        </a>

                        <br>

                        +57 3226487766

                     </li>


                     <li>

                        <a href="#">
                           <i class="fa fa-envelope" aria-hidden="true"></i>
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
                        © 2026 Creatix. Todos los derechos reservados.
                     </p>

                  </div>

               </div>

            </div>

         </div>

      </div>

   </footer>

   <!-- end footer -->


   <!-- Javascript files -->

   <script src="js/jquery.min.js"></script>

   <script src="js/popper.min.js"></script>

   <script src="js/bootstrap.bundle.min.js"></script>

   <script src="js/jquery-3.0.0.min.js"></script>

   <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>

   <script src="js/custom.js"></script>

</body>

</html>