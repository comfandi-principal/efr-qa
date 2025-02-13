<?php
//error_reporting(0);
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


 if (!$result = $conexion->query("CALL GHREPRANKIN('$cli')"))
 {
              echo "Error: (" . $conexion->errno . ") " . $conexion->error;
 }
 else {


          $result1 = $conexion ->query("SELECT distinct(s.codigo),nombres
                                          FROM solicitud s
                                         INNER JOIN colaboradores c ON s.codigo = c.codigo
                                         WHERE SUBSTRING(fechasolicitud,1,10) BETWEEN '$fecha1' AND '$fecha2'
                                         ORDER BY s.codigo asc");


          $colab = "";
          while ($row1 = $result1->fetch_assoc())
          {
              $colab = $colab."'".$row1['nombres']."',";
          }

          $result2 = $conexion ->query("SELECT '{name:' inicio,' data:[' inicio1, GROUP_CONCAT(t.total SEPARATOR ',') as total,']},' fin,
                                               GROUP_CONCAT(t.codigo SEPARATOR ',')
                                          FROM tmpreporterankin t
                                          LEFT JOIN beneficios b ON t.idb = b.idb
                                         WHERE idc = '$cli'
                                         GROUP BY t.codigo");

          $result3 = $conexion ->query("SELECT beneficio
                                          FROM beneficios
                                         ORDER BY beneficio ASC");

          $ben = array();

          while ($row3 = $result3->fetch_assoc()) {

              $ben[] = $row3['beneficio'];
          }

          $graf = "";
          $inicio = array();
          $inicio1 = array();
          $total = array();
          $fin = array();

          while ($row2 = $result2->fetch_assoc())
          {



          }

           //$graf = $graf.$row2['inicio']..",".$row2['inicio1'].$row2['total'].$row2['fin'];
   }  //fin else
?>

<!DOCTYPE html>
<html lang="en">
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

  <script src="assets/js/highcharts.js"></script>
  <script src="assets/js/exporting.js"></script>
  <script src="assets/js/modules/export-data.js"></script>
  <script src="assets/js/accessibility.js"></script>


  <canvas class="my-4 w-100" width="900" height="100"></canvas>

  <figure class="highcharts-figure">
    <div id="container"></div>
    <p class="highcharts-description">
        Bar chart showing horizontal columns. This chart type is often
        beneficial for smaller screens, as the user can scroll through the data
        vertically, and axis labels are easy to read.
    </p>
  </figure>


  <script type="text/javascript">
        Highcharts.chart('container', {
          chart: {
              type: 'bar'
          },
          title: {
              text: 'Historic World Population by Region'
          },
          subtitle: {
              text: 'Source: <a href="https://en.wikipedia.org/wiki/World_population">Wikipedia.org</a>'
          },
          xAxis: {
              categories: [<?php echo $colab; ?>],
              title: {
                  text: null
              }
          },
          yAxis: {
              min: 0,
              title: {
                  text: 'Population (millions)',
                  align: 'high'
              },
              labels: {
                  overflow: 'justify'
              }
          },
          tooltip: {
              valueSuffix: ' millions'
          },
          plotOptions: {
              bar: {
                  dataLabels: {
                      enabled: true
                  }
              }
          },
          legend: {
              layout: 'vertical',
              align: 'right',
              verticalAlign: 'top',
              x: -40,
              y: 80,
              floating: true,
              borderWidth: 1,
              backgroundColor:
                  Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
              shadow: true
          },
          credits: {
              enabled: true
          },
          series: [
            <?php echo $graf; ?>
          ]
      });

  </script>


	<style>
		.content {
			margin-top: 80px;
		}
    .highcharts-figure,
    .highcharts-data-table table {
        min-width: 310px;
        max-width: 800px;
        margin: 1em auto;
    }

    #container {
        height: 400px;
    }

    .highcharts-data-table table {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #ebebeb;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }

    .highcharts-data-table caption {
        padding: 1em 0;
        font-size: 1.2em;
        color: #555;
    }

    .highcharts-data-table th {
        font-weight: 600;
        padding: 0.5em;
    }

    .highcharts-data-table td,
    .highcharts-data-table th,
    .highcharts-data-table caption {
        padding: 0.5em;
    }

    .highcharts-data-table thead tr,
    .highcharts-data-table tr:nth-child(even) {
        background: #f8f8f8;
    }

    .highcharts-data-table tr:hover {
        background: #f1f7ff;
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
               <label>Fecha Final</label>
               <input name="fecha2" type="date" class="form-control form-control-sm" onchange="form.submit()" value="<?php if (isset($fecha2)) {
                 echo $fecha2; } ?>" required>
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
            <th scope="col">grupo</th>
            <th scope="col">Beneficio</th>
            <th scope="col">Estado</th>
            <th scope="col">Total</th>
          </tr>
        </thead>
        <tbody>
        <?php //while ($row = $result->fetch_assoc()) { $i = $i + 1; ?>
          <tr>
            <th class="text-left" style="font-size:75%;"><?php //echo $i; ?></th>
            <th class="text-left" style="font-size:75%;"><?php //echo $row['direccion']; ?></th>
            <td class="text-left" style="font-size:75%;"><?php //echo $row['gerencia']; ?></td>
            <td class="text-left" style="font-size:75%;"><?php //echo $row['grupo']; ?></td>
            <td class="text-left" style="font-size:75%;"><?php //echo $row['beneficio']; ?></td>
            <td class="text-left" style="font-size:75%;"><?php //echo $row['estado']; ?></td>
            <td class="text-left" style="font-size:75%;" ><?php //echo $row['total']; ?></td>
          </tr>
          <?php //} ?>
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
