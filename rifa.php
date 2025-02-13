<?php

include("conecta.php");



$result = $conexion ->query("SELECT idr
                              FROM rifa
                             WHERE ganador <> 1
                             ORDER BY idr ASC");

$total = $result->num_rows;
$d = rand(1,$total);
$f = $d + 10;


$result1 = $conexion ->query("SELECT idr,cedula,nombres
                                FROM rifa
                               WHERE idr between '$d' and '$f'
                                AND ganador <> 1
                               ORDER BY idr ASC");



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
  <a class="badge badge-primary" href="ganadores.php" target="_blank">Ver Resultados</a>
    <div class="container">
      <h2>Total participantes Sorteos <?php echo $total ?></h2>
  		<div class="content background">


             <div class="table-responsive ">
               <table class="table table-striped table-bordered table-condensed">
                 <tr>
                   <th class="text-center">Puesto</th>
                   <th class="text-center">Documento</th>
                   <th class="text-center">Nombres</th>
                   <th class="text-center">Resultado</th>
                 </tr>
                 <tbody>
                   <?php
                       $j = 0;
                       $i = rand(1,10);
                       while($row1 = $result1->fetch_assoc())
                           {
                            $j = $j + 1;
                            $a = $row1['idr'];
                     ?>
                   <tr>
                     <td class="text-center"><?php echo $a ?></td>
                     <td><?php echo $row1['cedula']; ?></td>
                     <td><?php echo $row1['nombres']; ?></td>
                     <td class="text-center">
                           <?php
                                     if ($j == $i) {
                                       echo "GANADOR";

                                       $result2 = $conexion ->query("UPDATE rifa
                                                                        SET ganador = 1
                                                                      WHERE idr = '$a'");
                                     }

                            ?>
                     </td>
                   </tr>
                 <?php } ?>
                 </tbody>
                 </table>
               </div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm" title="Jugar" onclick="reload(3);">JUGAR</button>

      </div>


     <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
     <script src="assets/js/bootstrap.min.js"></script>

  </body>
</html>
