<?php

error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];
 $cod = $_SESSION['cod'];

 $resultd = $conexion -> query ("SELECT idj,descripcion 
                                   FROM jeranquia 
                                  WHERE referencia = 0 AND tipo = 1
                                  ORDER BY descripcion ASC");


 if (!isset($cli)) {
	header("Location: login.php");
 }

 $direccion = mysqli_real_escape_string($conexion,(strip_tags($_POST["direccion"],ENT_QUOTES)));

 if ($direccion <> "") {


       $result = $conexion ->query("SELECT c.codigo CODIGO,c.cedula CEDULA,c.nombres NOMBREC,c.cargo CARGO,j.descripcion as NCARGO,
                                           c.direccion DIRECCION,j1.descripcion as NDIRECCION,c.gerencia GERENCIA,
                                           j2.descripcion as NGERENCIA,c.jefatura JEFATURA,j3.descripcion as NJEFATURA,
                                           c.coordinacion COORDINACION,j4.descripcion as NCOORDINACION,c.estado ESTADO,
                                           c.jefe JEFE,c1.nombres NJEFE,c.correo
                                      FROM colaboradores c
                                     LEFT JOIN jeranquia j ON c.cargo = j.idj
                                     LEFT JOIN jeranquia j1 ON c.direccion = j1.idj
                                     LEFT JOIN jeranquia j2 ON c.gerencia = j2.idj
                                     LEFT JOIN jeranquia j3 ON c.jefatura = j3.idj
                                     LEFT JOIN jeranquia j4 ON c.coordinacion = j4.idj
                                     LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
                                     WHERE c.direccion = $direccion");

          $arreglo  = array();
          while($row = $result->fetch_assoc())
          {
            $arreglo[] = $row;
          }

          $fecha = date('dmY');

          $filename = "reportes/colaboradores.csv"; //le doy un nombre al archivo
          file_put_contents($filename, ""); //creamos el archivo
          $cab = "CODIGO;CEDULA;NOMBREC;CARGO;NCARGO;DIRECCION;NDIRECCION;GERENCIA;NGERENCIA;JEFATURA;NJEFATURA;COORDINACION;NCOORDINACION;ESTADO;JEFE;NJEFE;CORREO";
          file_put_contents($filename,$cab, FILE_APPEND);
          file_put_contents($filename, PHP_EOL, FILE_APPEND); //agrego un salto de linea
          for($i = 0; $i < count($arreglo); $i++)
          {
              file_put_contents($filename, implode(";", $arreglo[$i]), FILE_APPEND); //escribo en el archivo separando el arreglo con comas
              file_put_contents($filename, PHP_EOL, FILE_APPEND); //agrego un salto de linea
          }


          if (file_exists($filename)) { //verifico que el archivo haya sido creado
      			header('Content-Description: File Transfer');
      			header('Content-Type: application/octet-stream');
      			header('Content-Disposition: attachment; filename='.basename($filename));
      			header('Content-Transfer-Encoding: binary');
      			header('Expires: 0');
      			header('Cache-Control: must-revalidate');
      			header('Pragma: public');
      			header('Content-Length: ' . filesize($filename));
      			ob_clean();
      			flush();
      			readfile($filename);
      	} else
      	{
      		//en caso no se haya creado el archivo, muestro un mensaje
      		echo "Hubo un error al momento de crear el archivo, verifique los permisos de las carpetas del servidor.";
      	}

    } //end if

?>
 <!DOCTYPE html>
 <html lang="es" dir="ltr">
   <head>
     <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
     <title>Exportar gestión efr</title>

     <link href="assets/css/bootstrap.min.css" rel="stylesheet">
     <link href="assets/css/navbar-top-fixed.css" rel="stylesheet">
     <link rel="icon" type="image/png" href="assets/img/logoefr.png">

     <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>


      <canvas class="my-4 w-100" width="900" height="100"></canvas>

    <style media="screen">
      footer {
       position: fixed;
       height: 100px;
       bottom: 0;
       width: 100%;
      }
    </style>

    <script language="javascript">
        var cuenta=0;
        var car = $("#cargos").val();
        function enviado() {
          if (cuenta == 0 && car <> '')
            {
              cuenta++;
              return true;
            }
          else
              {
                alert("Se esta generando el archivo, por favor espere un momento ...");
                return false;
              }
        }
    </script>


   </head>
   <body>

     <nav class="navbar navbar-default navbar-fixed-top">
       <?php  include('nav.php');  ?>
     </nav>

            <h2 class="text-center">Gestión de beneficios efr</h2>
            <br>

         <form class="form-inline" method="POST">

           <div class="container">

             <div class="row justify-content-center">
                <div class="col-sm-2 col-sm-offset-1">
                   <label>Dirección</label>
                   <select class="form-control" name="direccion" id="direccion" required>
					 <option value="">Seleccione grupo</option>
					  <?php while($rowd = $resultd->fetch_assoc()){ ?>
					 <option value="<?php echo $rowd ['idj']; ?>"><?php echo $rowd ['descripcion']; ?></option>
					  <?php } ?>
				   </select>
                </div>

              </div>
              <br>

              <div class="row justify-content-center">
                  <div class="col-sm-6 col-sm-offset-1 align-items-center">
                    <button type="submit" class="btn btn-primary btn-sm"  title="Generar reporte">
                      <span class="glyphicon glyphicon-download-alt" aria-hidden="true">  Descargar</span></button>
                  </div>
              </div>

           </div>

         </form>
         <br>


<footer>
  <center>
    <p>gocs&copy; Santiago de Cali - Valle del Cauca - <?php echo date("d M Y");?></p>
  </center>
</footer>




   </body>
 </html>
