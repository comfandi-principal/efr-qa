<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Somos EFR</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/carousel/">
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">

	<!-- CSS Files -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
	  <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />

    </head>
    <body>
      <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.png')" width="80%" height="90%">
    
      <?php

            include("conecta.php");

            $arch = mysqli_real_escape_string($conexion,(strip_tags($_POST["arch"],ENT_QUOTES)));

            if ($arch == '') {
                echo ('<div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><strong>No se encontro un archivo con las evidencias ..</strong></div>');
            }
            else{
                header('content-type: application/pdf');
                readfile($arch);
            }


     ?>


    </body>
    </html>