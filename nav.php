


<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
      body {
        font-family: 'Outfit', sans-serif;
      }
    </style>

</head>
  <body>


  <nav class="navbar navbar-expand-lg navbar-light bg-light">
   <div class="container-fluid">
    <!--<a class="navbar-brand" href="#">vivienda</a> -->



         <?php

         include("conecta.php");
          $cli = $_SESSION['cli'];
          $rol = $_SESSION['rol'];
          $clv = $_SESSION['clv'];
          $tipo = $_SESSION['tipo'];
          $menu = $_SESSION['menu'];

          $sql = "SELECT idsm,menu,opcion FROM menu WHERE id = '$menu'";

          $resultm = $conexion -> query ($sql);
          $i = 0;

         ?>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="nav navbar-nav " class="col-sm-2">
                <?php $i = 0; while ($rowm = $resultm->fetch_assoc()) {
                   $pag = $rowm['opcion'];
                   $m = $rowm['menu'];
                   $op = $rowm['idsm'];

                   if ($op == '0'){
                ?>
                <li class="nav-item">
                  <a class="navbar-brand"  aria-current="page" href="<?php echo $pag ?>"><?php echo $m ?></a>
                </li>
                <?php 
                   }
                   else {  $i++; ?>
                        
                    <?php if ($i == 1) { ?>
                         <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                           Opciones
                          </a>
                          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                           <?php } ?>
                         
                            <li>
                             <a class="dropdown-item active" href="<?php echo $pag ?>"><?php echo $m ?></a>
                            </li>
                            <?php if ($i == $resultm->num_rows ) { ?>
                          </ul>
                        </li>
                   <?php
                          }
                      }
                   } ?> 
            </ul>
        </div>
   </div>
 </nav>

   <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
