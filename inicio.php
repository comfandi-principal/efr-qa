<?php

include("conecta.php");



$result = $conexion ->query("SELECT idr
                              FROM rifa
                             WHERE ganador <> 1
                             ORDER BY idr ASC");

$total = $result->num_rows;

?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>

    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/navbar-top-fixed.css" rel="stylesheet">

    <style>
      .content {
        margin-top: 80px;
      }

    </style>

    <script>
      function reload(segs) {
          setTimeout(function() {
          location.reload();
          },parseInt(segs) * 10);
      }
   </script>

  </head>
  <body>


    <div class="container">
        <div align="center"><img src="assets/img/comfandi.png" alt="foto logo comfandi" width="500" ></div>
      <h2 align="center">DIA DEL TRABAJADOR</h2>
  		<div class="content background">

        <!--  Cargar Archivo -->

          <h3 align="center">Cargar Lista de Participantes</h3>

          <div class="row">
             <div class="col-sm-3 col-sm-offset-4">
                <form action="import.php" method="POST" enctype="multipart/form-data" id="import_form">
                   <div class="col text-center">
                      <label for="centro"></label>
                      <select class="form-control" name="centro" required>
                        <option value="">Seleccione Centro</option>
                        <option value="1">Arroyohondo</option>
                        <option value="27">Buga</option>
                        <option value="20">Cartago</option>
                        <option value="15">Pance</option>
                        <option value="23">Tablones</option>
                        <option value="24">Tulua</option>

                      </select>
                   </div>
             </div>
          </div>
          <br>
          <div class="row">
             <div class="col-sm-8 col-sm-offset-4">
                   <div class="col text-center">
                      <input type="file" name="file" />
                   </div>
             </div>
          </div>
          <br>
          <div class="row">
             <div class="col-sm-8 col-sm-offset-2">
                   <div class="col text-center">
                      <input type="submit" class="btn btn-primary" name="import_data" value="IMPORT">
                    </div>
               </form>
             </div>
          </div>
          <br>
          <div class="row">
             <div class="col-sm-8 col-sm-offset-2">
                   <div class="col text-center">
                      <label for="afiliados">Total Afiliados Inscritos</label>
                      <input type="text" class="form-control form-control-sm" style="text-align:center" name="afiliados" value="<?php echo $total; ?>" readonly>
                    </div>
             </div>
          </div>
          <br>
          <div class="row">
             <div class="col-sm-8 col-sm-offset-2">
                   <div class="col text-center">
                     <?php if ($total > 0) {?>
                       <form class="" action="rifa.php" method="post">
                         <input type="submit" class="btn btn-primary" name="import_data" value="Iniciar Sorteo Nro 1">
                       </form>
                    <?php } ?>
                    </div>
             </div>
          </div>


       </div>
    </div>


     <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
     <script src="assets/js/bootstrap.min.js"></script>

  </body>
</html>
