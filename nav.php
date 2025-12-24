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

    /* Estilos para permitir submenús en Bootstrap */
    .dropdown-submenu {
      position: relative;
    }

    .dropdown-submenu>.dropdown-menu {
      top: 0;
      left: 100%;
      margin-left: 0.1rem;
      margin-top: -0.1rem;
    }
  </style>

</head>

<body>


  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <!--<a class="navbar-brand" href="#">vivienda</a> -->
      <?php

      include("conecta.php");
      $cli  = $_SESSION['cli'];
      $rol  = $_SESSION['rol'];
      $clv  = $_SESSION['clv'];
      $tipo = $_SESSION['tipo'];
      $menu = $_SESSION['menu'];
      $cod  = $_SESSION['cod'];
      $ger  = $_SESSION['gerencia'];
      $dir  = $_SESSION['direccion'];
      $jer  = $_SESSION['jefatura'];

      $sql = "SELECT idsm, menu, opcion FROM menu 
        WHERE id = '$menu'
        ORDER BY 
            CASE 
                WHEN menu = 'Salir' THEN 3 
                WHEN idsm = '0' THEN 1 
                ELSE 2 
            END";
      $resultm = $conexion->query($sql);
      $i = 0;

      $sql1 = "SELECT COUNT(*) total FROM colaboradores WHERE jefe = $cod";
      $resultj = $conexion->query($sql1);
      $rowj = $resultj->fetch_assoc();
      $total = (int)$rowj['total'];

      ?>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="nav navbar-nav " class="col-sm-2">
          <?php $i = 0;
          while ($rowm = $resultm->fetch_assoc()) {

            $pag = $rowm['opcion'];
            $m = $rowm['menu'];
            $op = $rowm['idsm'];

            if ($op == '0') {
              ?>
              <li class="nav-item">
                <a class="navbar-brand" aria-current="page" href="<?php echo $pag ?>"><?php echo $m ?></a>
              </li>
            <?php
            } else {
              $i++; ?>

              <?php if ($i == 1) { ?>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdownMenuLink" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Opciones
                  </a>
                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                  <?php }

              if ($m === 'Ajustar aprobador' && $rol == 2) { ?>
                    <li class="dropdown-submenu">
                      <a class="dropdown-item dropdown-toggle" href="#"><?php echo $m; ?></a>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="cargaMasivaColaboradores.php">Carga masiva de colaboradores</a></li>
                        <li><a class="dropdown-item" href="cargaMasivaBeneficios.php">Carga Masiva Beneficios</a></li>
                        <li><a class="dropdown-item" href="logEnvioCorreos.php">Log envío de correos</a></li>
                      </ul>
                    </li>
                  <?php } else { ?>
                    <li>
                      <a class="dropdown-item <?php echo $m === 'Ajustar aprobador' ? 'dropdown-toggle' : ''; ?>"
                        href="<?php echo $pag ?>"><?php echo $m ?></a>
                    </li>
                  <?php }
              if ($i == $resultm->num_rows) { ?>
                  </ul>
                </li>
              <?php }
            }
          }  if ($tipo == 0) {?>
          <li class="nav-item">
            <a class="dropdown-item" href="cambiarclave.php">Cambiar clave</a>
          </li>
          <?php } if ($total >= 1){ ?>
            <li class="nav-item">
               <a class="navbar-brand" aria-current="page" href="vencimientocont.php">Vencimiento Contratos</a>
            </li>
          <?php } ?>
           <li class="nav-link">
               <a class="navbar-brand" aria-current="page" href="login.php">Salir</a>
            </li>
        </ul>
      </div>
    </div>
  </nav>

  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelectorAll('.dropdown-submenu').forEach(function (element) {
      element.addEventListener('mouseenter', function () {
        let submenu = element.querySelector('.dropdown-menu');
        if (submenu) submenu.classList.add('show');
      });
      element.addEventListener('mouseleave', function () {
        let submenu = element.querySelector('.dropdown-menu');
        if (submenu) submenu.classList.remove('show');
      });
    });
  </script>
</body>

</html>