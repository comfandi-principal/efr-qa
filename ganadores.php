<?php

include("conecta.php");



$result = $conexion ->query("SELECT idr
                              FROM rifa
                             ORDER BY idr ASC");

$total = $result->num_rows;

$result1 = $conexion ->query("SELECT idr,cedula,nombres
                                FROM rifa
                               WHERE ganador = 1
                               ORDER BY nombres ASC");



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
      <h2>Total participantes Sorteos <?php echo $total ?></h2>
  		<div class="content background">


             <div class="table-responsive ">
               <table class="table table-striped table-bordered table-condensed">
                 <tr>
                   <th class="text-center">Item</th>
                   <th class="text-center">Documento</th>
                   <th class="text-center">Nombres</th>
                 </tr>
                 <tbody>
                   <?php
                       $j = 0;
                       while($row1 = $result1->fetch_assoc())
                           {
                            $j = $j + 1;
                     ?>
                   <tr>
                     <td class="text-center"><?php echo $j ?></td>
                     <td><?php echo $row1['cedula']; ?></td>
                     <td><?php echo $row1['nombres']; ?></td>
                   </tr>
                 <?php } ?>
                 </tbody>
                 </table>
               </div>
        </div>

      </div>


     <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
     <script src="assets/js/bootstrap.min.js"></script>

  </body>
</html>
