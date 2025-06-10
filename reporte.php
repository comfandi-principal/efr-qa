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
    
    $fechai = date("Y-m-d", strtotime($fecha1));
    $fechaf = date("Y-m-d", strtotime($fecha2));


    $result = $conexion ->query("SELECT b.beneficio AS grupo, COUNT(ids) AS total
                                   FROM beneficios b
                                   LEFT JOIN solicitud s ON b.idb = s.grupo 
                                   AND substring(fechasolicitud,1,10)  BETWEEN '$fechai' AND '$fechaf'
                                  WHERE b.referencia = 0
                                    AND s.estado <> 'R'
                                  GROUP by b.beneficio");

    $result3 = $conexion -> query("SELECT COUNT(ids) total,j.descripcion dir
                                     FROM solicitud s
                                    INNER JOIN colaboradores c ON s.codigo = c.codigo
                                    INNER JOIN jeranquia j ON c.direccion = j.idj
                                    WHERE substring(fechasolicitud,1,10)  BETWEEN '$fechai' AND '$fechaf'
                                      AND s.estado <> 'R'
                                    GROUP BY j.descripcion");
    
    $result5 = $conexion -> query("SELECT COUNT(DISTINCT(codigo)) AS solicitantes FROM solicitud");
    $result6 = $conexion -> query("SELECT COUNT(DISTINCT(codigo)) AS totalc FROM colaboradores WHERE estado = 'A'");
    $result7 = $conexion -> query("SELECT COUNT(ids) AS tben FROM solicitud WHERE YEAR(fechasolicitud) = YEAR(CURDATE()) AND estado <> 'R'");

    
//AND STR_TO_DATE(substring(fechasolicitud,1,10),'%d/%m/%Y')  BETWEEN '$fechai' AND '$fechaf'


    $cons = "CALL GHGRAFICA('$fechai','$fechaf','$cod')";
    if (!$result2 = $conexion->query($cons))
    {
            echo "Error: (" . $conexion->errno . ") " . $conexion->error;
    } 

    $result1 = $conexion ->query("SELECT estado,beneficio,total
                                   FROM graficas
                                  WHERE idc = $cod");


    $ta = 0;

    while($row = $result->fetch_assoc()) {
        
        $a = $row['total'];

        $efrg[] = array($row['grupo'],intval($a));

        $ta = $ta + $a;
        
    }



    while($row1 = $result1->fetch_assoc()) {

        $det[] = array($row1['estado'], $row1['beneficio'],intval($row1['total']));
        
    }

   $data_detailed = $det;


   while($row3 = $result3->fetch_assoc()){

     $b = $row3['total'];

    $datos[] = array($row3['dir'],round(intval(($b*100)/$ta),0));

 }

 $result4 = $conexion -> query("SELECT  COUNT(ids) AS totals,
                                        SUM(CASE WHEN estado = 'R' THEN 1 ELSE 0 END) AS totalr
                                  FROM solicitud");

 $row4 = $result4->fetch_assoc();
 $tsol = $row4['totals'];
 $tsolr = $row4['totalr'];

 $row5 = $result5->fetch_assoc();
 $tsl = number_format($row5['solicitantes'], 0, ',', '.');

 $row6 = $result6->fetch_assoc();
 $tca = number_format($row6['totalc'], 0, ',', '.');

 $row7 = $result7->fetch_assoc();
 $tben = number_format($row7['tben'], 0, ',', '.');


?>
<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="utf-8" />
	<link rel="icon" type="image/png" href="assets/img/logoefr.png">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Somos EFR</title>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-more.js"></script>
    <script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>



	<!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
	<link href="css/navbar-top-fixed.css" rel="stylesheet">
  <!--<link href="css/style_nav.css" rel="stylesheet">-->


	<style>
		.content {
			margin-top: 120px;
		}
	</style>

<style>
    .highcharts-figure {
    display: flex; /* Establece el contenedor de figura como un flex container */
    justify-content: space-between; /* Distribuye los elementos div con espacio entre ellos */
}
    
    .chart-container {
    width: 48%;
    height: 200px;
    float: left;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}


.highcharts-figure,
.highcharts-data-table table {
    width: 400px;
    margin: 0 auto;
}

.highcharts-data-table table {
    font-family: Verdana, sans-serif;
    border-collapse: collapse;
    border: 1px solid #ebebeb;
    margin: 10px auto;
    text-align: left;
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

@media (max-width: 600px) {
    .highcharts-figure,
    .highcharts-data-table table {
        width: 100%;
    }

    .highcharts-figure .chart-container {
        width: 300px;
        float: none;
        margin: 0 auto;
    }
}
.highcharts-description {
    text-align: center; /* Alinea el contenido horizontalmente */
    display: flex;
    justify-content: center; /* Centra horizontalmente */
    align-items: center; /* Centra verticalmente */
    height: 100%; /* Establece la altura del contenedor para centrar verticalmente */
}
p {
  font: oblique bold 120% cursive;
}

 </style>

<style>
        .container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 50px;
        }
        .rectangulo {
            width: 400px;
            height: 130px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
            border-radius: 10px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            padding: 10px;
            text-align: center;
            position: relative;
        }
        .titulo {
            font-size: 16px;
            font-weight: bold;
            background: rgba(0, 0, 0, 0.5); /* Fondo semitransparente */
            padding: 5px;
            width: 70%;
            text-align: center;
            border-radius: 8px;
            position: absolute;
            top: 20px; /* Ajusta la posición arriba */
            left: 37%;
            transform: translateX(-50%); /* Centra el título horizontalmente */

        }
        .rect1 { background-image: url('assets/img/fondorepc.png'); }
        .rect2 { background-image: url('assets/img/fondorepc1.png'); }
        .rect3 { background-image: url('assets/img/fondorepc2.gif'); }
    </style>

    <style>
         @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        .blink {
            font-size: 24px;
            font-weight: bold;
            color: while;
            animation: blink 2s ease-in-out 3;  
        }
    </style>




</head>
<body>
<nav class="navbar navbar-default navbar-fixed-top">
	<?php include('nav.php');     ?>
</nav>

<center><h2 >Solicitudes de beneficios</h2></center>

<div class="container">
        <div class="rectangulo rect1">
            <div class="titulo">Total Colaboradores Activos <?php echo "<p class='blink'>$tca</p>";?></div>
        </div>
        <div class="rectangulo rect2">
            <div class="titulo">Total Colaboradores que han solicitado beneficios <br><?php echo "<p class='blink'>$tsl</p>";?></div>
        </div>
        <div class="rectangulo rect3">
            <div class="titulo">Medidas solicitadas en <?php echo date("Y")?><br><?php echo "<p class='blink'>$tben</p>";?></div>
        </div>
    </div>

<br><br>


<center>
    <form class="form-inline" method="POST">
      <div class="row row-cols-sm-0 row-cols-md-4 g-3  shadow-lg p-3 mb-3 bg-white rounded justify-content-center">

         <div class="col-sm-3">
             <div class="form-group">
               <label>Fecha inicial </label>
               <input name="fecha1" type="date" class="form-control-sm" value="<?php if (isset($fecha1)) {
                 echo $fecha1; } ?>" required>
             </div>
         </div>

         <div class="col-sm-3">
             <div class="form-group">
               <label>Fecha Final </label>
               <input name="fecha2" type="date" class="form-control-sm"  value="<?php if (isset($fecha2)) {
                 echo $fecha2; } ?>" required>
             </div>
         </div>

         <div class="col-sm-3">
             <div class="form-group">
                <button type="submit" class="btn btn-sm btn-primary">
                    <span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
                    Consultar
                </button>
              </div>
         </div>

      </div>
    </form>
    </div>
</div>

</center>

    <br>
    <br>

    <!-- Div donde se dibujará el gráfico general -->


    <div class="container center-h center-v">
       <div class="row">

            <div id="chart_div_general" class="col-sm-5"></div>
            <div id="chart_div_estados" class="col-sm-7"></div>
            <div id="chart_div_pie" class="col-sm-7"></div>

       </div>
    </div>


    

    <?php
    // Datos para el gráfico general

    /*$data_general = array(
        array('efr', 10),
        array('Incidentes', 15),
    );*/

    // Convertir los datos a formato JSON
    $json_data_general = json_encode($efrg);


    // Datos para el gráfico estados

    /*$data_estados1 = array(
    array('Pendiente','Somos Compromiso', 10),
    array('Pendiente', 'Somos confianza', 20),
    array('Pendiente', 'Somos familia', 30),
    array('Cerrado','Somos Compromiso', 40),
    array('Cerrado', 'Somos confianza', 60),
    array('Cerrado', 'Somos familia', 70),
    array('Cerrado', 'Somos futuro', 80),
    );*/

    // Convertir los datos a formato JSON
    //$json_data_estados = json_encode($data_estados);
    
   

    ?>

    <script type="text/javascript">
        // Obtener los datos generales desde PHP
        var data_general = <?php echo $json_data_general; ?>;


        // Crear el gráfico general de Highcharts
        Highcharts.chart('chart_div_general', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Total Solicitudes efr'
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
                name: 'Total',
                data: data_general,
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
            }],

            plotOptions: {
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function () {
                                // Redirigir a la página del gráfico detallado con la categoría seleccionada
                                var nuevaURL = 'detalle_grafico.php?fi=<?php echo $fechai; ?>&ff=<?php echo $fechaf; ?>&categoria=' + this.category;
                                    window.open(nuevaURL, "_blank");
                            }
                        }
                    }
                }
            }
        });
    </script>

    <script>
        // Obtener los datos desde PHP
        var data = <?php echo json_encode($data_detailed); ?>;

        // Organizar los datos para Highcharts
        var categories = [];
        var seriesData = {};

        data.forEach(function(item) {
            var categoria = item[0];  //estado
            var anio = item[1];    // grupo
            var valor = item[2];   //total

            if (!categories.includes(anio)) {
                categories.push(anio);
            }

            if (!seriesData[categoria]) {
                seriesData[categoria] = [];
            }

            seriesData[categoria].push(valor);
        });

        // Crear la gráfica
        Highcharts.chart('chart_div_estados', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Estadistica por estado'
            },
            xAxis: {
                categories: categories
            },
            yAxis: {
                title: {
                    text: 'Cantidad'
                }
            },
            series: Object.keys(seriesData).map(function(categoria) {
                return {
                    name: categoria,
                    data: seriesData[categoria]
                };
            })
        });
    </script>    

<!--  Grafica pie -->
   <?php  $json_data_pie = json_encode($datos); ?>

   <script>
    // Datos para el gráfico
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
            text: 'Porcentaje de beneficios por dirección'
        },
        plotOptions: {
            pie: {
                innerSize: 100,
                depth: 45,
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '{point.name}: {point.percentage:.1f} %'
                },
                point: {
                    events: {
                        click: function () {
                            // Redireccionar a otra página con el detalle del gráfico
                            var url = 'detalle_grafico_ues.php?fi=<?php echo $fechai; ?>&ff=<?php echo $fechaf; ?>&categoria=' + encodeURIComponent(this.name);
                            window.open(url, '_blank');
                        }
                    }
                }
            }
        },
        series: [{
            name: 'Total beneficios grupo %',
            data: datapie
        }]
    });
</script>








</body>
</html>

