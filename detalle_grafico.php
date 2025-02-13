<?php 

    error_reporting(0);     
    date_default_timezone_set("America/Lima");
    session_start();


    include ('conecta.php');

    $cat = mysqli_real_escape_string($conexion,(strip_tags($_GET["categoria"],ENT_QUOTES)));
    $fechai = mysqli_real_escape_string($conexion,(strip_tags($_GET["fi"],ENT_QUOTES)));
    $fechaf = mysqli_real_escape_string($conexion,(strip_tags($_GET["ff"],ENT_QUOTES)));

    $cat = $cat + 1;

    if ($cat == 1) {
        $tit = "Somos Compromiso";

        $result = $conexion ->query("SELECT COUNT(ids) total,b.beneficio
                                       FROM solicitud s
                                      INNER JOIN beneficios b ON s.beneficio = b.idb
                                      WHERE s.grupo = $cat
                                        AND substring(fechasolicitud,1,10)  BETWEEN '$fechai' AND '$fechaf'
                                      GROUP BY b.beneficio");

        $result1 = $conexion -> query("SELECT COUNT(ids) total,j.descripcion dir
                                         FROM solicitud s
                                        INNER JOIN colaboradores c ON s.codigo = c.codigo
                                        INNER JOIN jeranquia j ON c.gerencia = j.idj
                                        WHERE grupo = $cat
                                          AND substring(fechasolicitud,1,10)  BETWEEN '$fechai' AND '$fechaf'
                                        GROUP BY j.descripcion");

        $result2 = $conexion ->query("SELECT ids,s.codigo,c.nombres,substring(fechasolicitud,1,10) fechasol,j.descripcion direccion, j1.descripcion gerencia,
                                             CASE WHEN s.estado = 'P' THEN 'Pendiente'
                                                  WHEN s.estado = 'T' THEN 'Pendiente'
                                                  WHEN s.estado = 'R' THEN 'Rechazado'
                                                  WHEN s.estado = 'A' THEN 'Aprobado' END AS estado,b.beneficio grupo,b1.beneficio beneficio, s.fecha,s.fechafin
                                        FROM solicitud s
                                       INNER JOIN colaboradores c ON s.codigo = c.codigo
                                       INNER JOIN jeranquia j ON c.direccion = j.idj
                                       INNER JOIN jeranquia j1 ON c.gerencia = j1.idj
                                       INNER JOIN beneficios b ON  s.grupo = b.idb
                                       INNER JOIN beneficios b1 ON  s.beneficio = b1.idb
                                       WHERE grupo = $cat
                                         AND substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'");

    }
    elseif ($cat == 2) {
        $tit = "Somos confianza";

        $result = $conexion ->query("SELECT COUNT(ids) total,b.beneficio
                                       FROM solicitud s
                                      INNER JOIN beneficios b ON s.beneficio = b.idb
                                      WHERE s.grupo = $cat
                                        AND substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'
                                      GROUP BY b.beneficio");

        $result1 = $conexion -> query("SELECT COUNT(ids) total,j.descripcion dir
                                         FROM solicitud s
                                        INNER JOIN colaboradores c ON s.codigo = c.codigo
                                        INNER JOIN jeranquia j ON c.gerencia = j.idj
                                        WHERE grupo = $cat
                                          AND substring(fechasolicitud,1,10)  BETWEEN '$fechai' AND '$fechaf'
                                        GROUP BY j.descripcion");


        $result2 = $conexion ->query("SELECT ids,s.codigo,c.nombres,substring(fechasolicitud,1,10) fechasol,j.descripcion direccion, j1.descripcion gerencia,
                                             CASE WHEN s.estado = 'P' THEN 'Pendiente'
                                                  WHEN s.estado = 'T' THEN 'Pendiente'
                                                  WHEN s.estado = 'A' THEN 'Aprobado' END AS estado,b.beneficio grupo,b1.beneficio beneficio, s.fecha,s.fechafin
                                        FROM solicitud s
                                       INNER JOIN colaboradores c ON s.codigo = c.codigo
                                       INNER JOIN jeranquia j ON c.direccion = j.idj
                                       INNER JOIN jeranquia j1 ON c.gerencia = j1.idj
                                       INNER JOIN beneficios b ON  s.grupo = b.idb
                                       INNER JOIN beneficios b1 ON  s.beneficio = b1.idb
                                       WHERE grupo = $cat
                                         AND substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'");

    }
    elseif ($cat == 3) {
        $tit = "Somos familia";

        $result = $conexion ->query("SELECT COUNT(ids) total,b.beneficio
                                       FROM solicitud s
                                      INNER JOIN beneficios b ON s.beneficio = b.idb
                                      WHERE s.grupo = $cat
                                        AND substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'
                                      GROUP BY b.beneficio");

        $result1 = $conexion -> query("SELECT COUNT(ids) total,j.descripcion dir
                                         FROM solicitud s
                                        INNER JOIN colaboradores c ON s.codigo = c.codigo
                                        INNER JOIN jeranquia j ON c.gerencia = j.idj
                                        WHERE grupo = $cat
                                          AND substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'
                                        GROUP BY j.descripcion");

        $result2 = $conexion ->query("SELECT ids,s.codigo,c.nombres,substring(fechasolicitud,1,10) fechasol,j.descripcion direccion, j1.descripcion gerencia,
                                             CASE WHEN s.estado = 'P' THEN 'Pendiente'
                                                  WHEN s.estado = 'T' THEN 'Pendiente'
                                                  WHEN s.estado = 'A' THEN 'Aprobado' END AS estado,b.beneficio grupo,b1.beneficio beneficio, s.fecha,s.fechafin
                                        FROM solicitud s
                                       INNER JOIN colaboradores c ON s.codigo = c.codigo
                                       INNER JOIN jeranquia j ON c.direccion = j.idj
                                       INNER JOIN jeranquia j1 ON c.gerencia = j1.idj
                                       INNER JOIN beneficios b ON  s.grupo = b.idb
                                       INNER JOIN beneficios b1 ON  s.beneficio = b1.idb
                                       WHERE grupo = $cat
                                         AND Substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'");



    }
    elseif ($cat == 4) {
        $tit = "Somos futuro";

        $result = $conexion ->query("SELECT COUNT(ids) total,b.beneficio
                                       FROM solicitud s
                                      INNER JOIN beneficios b ON s.beneficio = b.idb
                                      WHERE s.grupo = $cat
                                        AND substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'
                                      GROUP BY b.beneficio");


        $result1 = $conexion -> query("SELECT COUNT(ids) total,j.descripcion dir
                                         FROM solicitud s
                                        INNER JOIN colaboradores c ON s.codigo = c.codigo
                                        INNER JOIN jeranquia j ON c.gerencia = j.idj
                                        WHERE grupo = $cat
                                          AND substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'
                                        GROUP BY j.descripcion");

        $result2 = $conexion ->query("SELECT ids,s.codigo,c.nombres,substring(fechasolicitud,1,10) fechasol,j.descripcion direccion, j1.descripcion gerencia,
                                             CASE WHEN s.estado = 'P' THEN 'Pendiente'
                                                  WHEN s.estado = 'T' THEN 'Pendiente'
                                                  WHEN s.estado = 'A' THEN 'Aprobado' END AS estado,b.beneficio grupo,b1.beneficio beneficio, s.fecha,s.fechafin
                                        FROM solicitud s
                                       INNER JOIN colaboradores c ON s.codigo = c.codigo
                                       INNER JOIN jeranquia j ON c.direccion = j.idj
                                       INNER JOIN jeranquia j1 ON c.gerencia = j1.idj
                                       INNER JOIN beneficios b ON  s.grupo = b.idb
                                       INNER JOIN beneficios b1 ON  s.beneficio = b1.idb
                                       WHERE grupo = $cat
                                         AND substring(fechasolicitud,1,10) BETWEEN '$fechai' AND '$fechaf'");


    }
    
    $a = 0;
    

    while($row = $result->fetch_assoc()) {

       $tdet = $row['total'];
       $det[] = array($row['beneficio'], intval($tdet));
       $a = $a + $tdet;
        
    }

    $data_detailed = $det;

    while($row1 = $result1->fetch_assoc()){

       $datos[] = array($row1['dir'],intval($row1['total']));

    }



?>
<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="utf-8" />
	<link rel="icon" type="image/png" href="assets/img/logoefr.png">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Somos EFR</title>

     <!-- Estilos de DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>

    <!-- DataTables -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

	<!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
	<link href="css/navbar-top-fixed.css" rel="stylesheet">
  <!--<link href="css/style_nav.css" rel="stylesheet">-->


	<style>
		.content {
			margin-top: 120px;
		}
	</style>


</head>
<body>

    <!-- Div donde se dibujará el gráfico detallado -->

    <div class="container center-h center-v">
       <div class="row">

       <div id="chart_div_detailed" class="col-sm-5"></div>

       <div id="chart_div_pie" class="col-sm-7"></div>

       </div>
    </div>


    <?php
    // Datos para el gráfico detallado (obtener los datos para la categoría seleccionada)
    // Aquí puedes utilizar algún método para obtener los datos específicos para la categoría seleccionada
    // Por ejemplo, desde una base de datos, o una API, etc.
    $selected_category = isset($_GET['categoria']) ? $_GET['categoria'] : ''; // Obtener la categoría desde la URL

   

    // Convertir los datos a formato JSON
    $json_data_detailed = json_encode($data_detailed);
    ?>

    <script type="text/javascript">
        // Obtener los datos detallados desde PHP
        var data_detailed = <?php echo $json_data_detailed; ?>;

        // Crear el gráfico detallado de Highcharts
        Highcharts.chart('chart_div_detailed', {
            chart: {
                type: 'column'
            },
            title: {
                text: '<?php echo $tit; ?>'
            },
            xAxis: {
                type: 'category'
            },
            yAxis: {
                title: {
                    text: 'Cantidad'
                }
            },
            legend: {
                enabled: false
            },
            series: [{
                name: 'Total por dirección',
                data: data_detailed,
                dataLabels: {
                    enabled: true,
                    color: '#FFFFFF',
                    align: 'center',
                    format: '{point.y}', // Mostrar el valor de cada columna
                    y: 20, // Desplazamiento vertical de los valores
                    style: {
                        fontSize: '14px',
                        fontFamily: 'Verdana, sans-serif'
                    }
                }
            }]
        });
    </script>

    <!--  Grafica pie -->
   <?php  $json_data_pie = json_encode($datos); ?>

<script>
    //Datos para el gráfico
    var data = [
        ['GESTION HUMANA', 1],
        ['MERCADEO SOCIAL', 2],
        ['SALUD', 2],
    ];
 
 
    var datapie = <?php echo $json_data_pie; ?>;

    
    // Configuración del gráfico
    var chart = Highcharts.chart('chart_div_pie', {
        chart: {
            type: 'pie',
            options3d: {
                enabled: true,
                alpha: 45,
                beta: 0
            }
        },
        title: {
            text: 'Gráfico beneficios por gerencia'
        },
        plotOptions: {
            pie: {
                innerSize: 100,
                depth: 45
            }
        },
        series: [{
            name: 'Total',
            data: datapie
        }]
    });
</script>


<script type="text/javascript">
        function goBack() {
            window.history.back(); // Método para volver a la página anterior
        }
    </script>

<div class="container py-3">

        <table id="Tabla" class="table table-sm table-striped table-hover mt-4">
            <thead class="table-dark">
                <tr>
                            <th>Item</th>
                            <th>Solicitud</th>
                            <th>Código</th>
                            <th>Nombres</th>
                            <th>Fecha Sol</th>
                            <th>Dirección</th>
                            <th>Gerencia</th>
                            <th>Estado</th>
                            <th>Grupo</th>
                            <th>Beneficio</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha fin</th>
                </tr>

            </thead>

            <tbody>
              <?php 

                  $i = 0;
                  while ($row2 = $result2 -> fetch_assoc()) {  $i = $i + 1;
                   
                  ?>
                <tr>
                <td>
                    <?= $i; ?></td>
                    <td><?= $row2['ids']; ?></td>
                    <td><?= $row2['codigo']; ?></td>
                    <td style="text-transform:capitalize;"><?= $row2['nombres']; ?></td>
                    <td><?= $row2['fechasol']; ?></td>
                    <td style="text-transform:capitalize;"><?= $row2['direccion']; ?></td>
                    <td style="text-transform:capitalize;"><?= $row2['gerencia']; ?></td>
                    <td><?= $row2['estado']; ?></td>
                    <td><?= $row2['grupo']; ?></td>
                    <td><?= $row2['beneficio']; ?></td>
                    <td><?= $row2['fecha']; ?></td>
                    <td><?= $row2['fechafin']; ?></td>
                </tr>
              <?php }  ?>

                
            </tbody>
        </table>

 </div> 

 <script>
    $(document).ready(function () {
        $('#Tabla').DataTable();
    });
</script>


</body>
</html>
