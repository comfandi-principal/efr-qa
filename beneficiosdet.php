<?php
error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];
 $cod = $_SESSION['cod'];


 if (!isset($rol)) {
	header("Location: login.php");
 }

 $fecha1 = mysqli_real_escape_string($conexion,(strip_tags($_POST["fecha1"],ENT_QUOTES)));
 $fecha2 = mysqli_real_escape_string($conexion,(strip_tags($_POST["fecha2"],ENT_QUOTES)));
 $estado = mysqli_real_escape_string($conexion,(strip_tags($_POST["estado"],ENT_QUOTES)));

 if ($estado == "A") {
    $nestado = "Aprobado";
 }elseif ($estado == "P") {
   $nestado = "Pendiente";
 }elseif ($estado == "R") {
   $nestado = "Rechazado";
 } elseif ($estado == "T") {
   $nestado = "Todos";
   $estado = "A','P','R";
 } else {
   $nestado = "Seleccione estado";
 }


   $result = $conexion ->query("SELECT COUNT(ids) total,direccion,gerencia,b.beneficio grupo,b1.beneficio, s.estado
                                  FROM solicitud s
                                 INNER JOIN colaboradores c ON s.codigo = c.codigo
                                 INNER JOIN beneficios b ON s.grupo = b.idb
                                 INNER JOIN beneficios b1 ON s.beneficio = b1.idb
                                 WHERE SUBSTRING(fechasolicitud,1,10) BETWEEN '$fecha1' AND '$fecha2'
                                   AND s.estado IN ('$estado')
                                 GROUP BY direccion,gerencia,b.beneficio,b1.beneficio,s.estado
                                 ORDER BY direccion,gerencia,b.beneficio,b1.beneficio ASC");


   $result1 = $conexion ->query("SELECT COUNT(ids) total,b.beneficio
                                   FROM solicitud s
                                   LEFT JOIN beneficios b ON s.beneficio = b.idb
                                  WHERE SUBSTRING(s.fechasolicitud,1,10) BETWEEN '$fecha1' AND '$fecha2'
                                    AND s.estado IN ('$estado')
                                  GROUP BY b.beneficio");


  $benef = "";
  while ($row1 = $result1->fetch_array(MYSQLI_BOTH))
  {
     $benef = $benef."{ name: '".$row1['beneficio']."', y: ".$row1['total']."},";
  }

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <title>Somos EFR</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

	<link href="assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="assets/css/navbar-top-fixed.css" rel="stylesheet">
	<link rel="icon" type="image/png" href="assets/img/logoefr.png">

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

  <script src="https://code.highcharts.com/highcharts.js"></script>
  <script src="https://code.highcharts.com/modules/exporting.js"></script>
  <script src="https://code.highcharts.com/modules/export-data.js"></script>
  <script src="https://code.highcharts.com/modules/accessibility.js"></script>

  <canvas class="my-4 w-100" width="900" height="100"></canvas>

  <figure class="highcharts-figure">
    <div id="container"></div>
  </figure>

  <script type="text/javascript">
   // Radialize the colors grafica
    Highcharts.setOptions({
      colors: Highcharts.map(Highcharts.getOptions().colors, function (color) {
        return {
          radialGradient: {
            cx: 0.5,
            cy: 0.3,
            r: 0.7
          },
          stops: [
            [0, color],
            [1, Highcharts.color(color).brighten(-0.3).get('rgb')] // darken
          ]
        };
      })
    });

    // Build the chart
    Highcharts.chart('container', {
      chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
      },
      title: {
        text: <?php echo "'Reporte de beneficios detallado'";  ?>
      },
      tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
      },
      accessibility: {
        point: {
          valueSuffix: '%'
        }
      },
      plotOptions: {
        pie: {
          allowPointSelect: true,
          cursor: 'pointer',
          dataLabels: {
            enabled: true,
            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
            connectorColor: 'silver'
          }
        }
      },
      series: [{
        name: 'Valor',
        data: [
          <?php echo $benef; ?>
        ]
      }]
    });
  </script>


	<style>
		.content {
			margin-top: 80px;
		}
	</style>

</head>

<body>

  <nav class="navbar navbar-default navbar-fixed-top">
    <?php  include('nav.php');  ?>
  </nav>




<div class="container">
	<div class="content">

    <form class="form-inline" method="POST">
      <div class="row row-cols-sm-0 row-cols-md-3 g-3  shadow-lg p-3 mb-3 bg-white rounded">
         <div class="col-sm-1 col-sm-offset-0">
             <div class="form-group">
               <label>Fecha inicial</label>
               <input name="fecha1" type="date" class="form-control form-control-sm" value="<?php if (isset($fecha1)) {
                 echo $fecha1; } ?>" required>
             </div>
         </div>

         <div class="col-sm-1 col-sm-offset-1">
             <div class="form-group">
               <label>Fecha final</label>
               <input name="fecha2" type="date" class="form-control form-control-sm"  value="<?php if (isset($fecha2)) {
                 echo $fecha2; } ?>" required>
             </div>
         </div>

         <div class="col-sm-1 col-sm-offset-1">
             <div class="form-group">
               <label>Estado</label>
               <select class="form-control form-control-sm" name="estado" onchange="form.submit()">
                 <option value=""><?php if (isset($estado)) {
                   echo $nestado;} else { echo "Seleccione estado";
                 } ?></option>
                 <option value="A">Aprobado</option>
                 <option value="P">Pendiente</option>
                 <option value="R">Rechazado</option>
                 <option value="T">Todos</option>
               </select>
             </div>
         </div>

       </div>
    </form>
    <br>


      <div class="table-responsive">
      <table class="table table-striped table-bordered table-condensed">
        <thead>
          <tr>
            <th scope="col">Item</th>
            <th scope="col">Dirección</th>
            <th scope="col">Gerencia</th>
            <th scope="col">Grupo</th>
            <th scope="col">Beneficio</th>
            <th scope="col">Estado</th>
            <th scope="col">Total</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc())
              {
                 $i = $i + 1;
                 $dir = $row['direccion'];

                 if ($dir <> $dir1) {
                   $i = 1;
                   $acun = $row['total'];
                 }
                 else {
                   $acun = $acun + $row['total'];
                 }

                 $dir1 = $row['direccion'];


          ?>
          <tr>
            <th class="text-left" style="font-size:75%;"><?php echo $i; ?></th>
            <th class="text-left" style="font-size:75%;"><?php echo $row['direccion']; ?></th>
            <td class="text-left" style="font-size:75%;"><?php echo $row['gerencia']; ?></td>
            <td class="text-left" style="font-size:75%;"><?php echo $row['grupo']; ?></td>
            <td class="text-left" style="font-size:75%;"><?php echo $row['beneficio']; ?></td>
            <td class="text-left" style="font-size:75%;"><?php echo $row['estado']; ?></td>
            <td class="text-left" style="font-size:75%;" ><?php echo $row['total']; ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      </div>

  </div>
</div>  <!-- fin container -->


	  </div><center>
	  <p>gocs&copy; Santiago de Cali - Valle del Cauca - <?php echo date("d M Y");?></p
	  </center>



</body>
</html>
