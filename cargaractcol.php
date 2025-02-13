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

 ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <title>Somos EFR</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <!-- JavaScript Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  <script src="https://unpkg.com/@popperjs/core@2" crossorigin="anonymous"></script>
  
  <link rel="icon" type="image/png" href="assets/img/logoefr.png">


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        #mensajeBoton {
            display: none;
            position: absolute;
            background-color: #f1f1f1;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        #boton {
            position: relative;
        }
    </style> 


</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
    <?php   include('nav.php');  ?>
  </nav>

<div class="container py-3">

    <div class="row justify-content-center">
        <div class="col-auto">   
               <h3>Cargar actualización de aprobadores</h3>
        </div>
    </div>

    <br>
    <br>
    <br>
    
    <div class="row justify-content-center">
            <div class="col-auto">      
                <div class="form-group">
                    <input class="form-control form-control-sm" type="file" id="archivo_csv" accept=".csv">

                </div>
            </div>

            <div class="col-sm-5 col-sm-offset-1" id="boton">
                <div class="form-group">
                    <button id="btnSubirArchivo" class="btn btn-next btn-fill btn-primary btn-wd btn-sm">Subir archivo</button>
                    <!--div id="mensajeBoton">El archivo debe contener los siguientes campos: 
                                           1. código del jefe o estado (A,I) 
                                           2. código del colaborador, en este orden, sin encabezados y separado por ;
                                           3. </div -->
                </div>
            </div>
    </div>
    <br><br>
    <div class="row justify-content-center">
        <div class="col-auto">      
            <div class="form-group">
                <h5 class="text-center">Esta interfaz permite hacer 4 tipos de actualizaciones masivas.</h5>
                <div class="ms-8 me-auto">
                    <ol>
                    <li><span class="badge bg-primary rounded-pill">Actualizar estado</span>
                        <p>La primera columna es el estado A activo o I inactivo, seguido de (;), la segunda columna el código de colaborador</p>
                    </li>
                    <li><span class="badge bg-primary rounded-pill">Actualizar aprobador de colaborador</span>
                        <p>La primera columna es el código del aprobador, seguido de (;), la segunda columna el código de colaborador</p>
                    </li>
                    <li><span class="badge bg-primary rounded-pill">Actualizar código de colaborador</span>
                        <p>La primera columna es el código nuevo, seguido de (;), la segunda columna el código actual seguido de (;), y una tercera columna con la letra (C).</p>
                    </li>
                    <li><span class="badge bg-primary rounded-pill">Carga masiva de colaboradores</span>
                    
                    </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div id="procesando" class="row justify-content-center" style="display: none">
        <div class="text-center">
        <button class="btn btn-primary" type="button" disabled>
                   <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                   Procesando...
               </button>    
        </div>    
    </div>

    <br>
    <br>
    <br>

    <div class="row justify-content-center">
        <div class="col-sm-12 col-sm-offset-1">
            <div id="progressBar" style="display: none; width: 0%; background-color: #ccc;">Progreso: 0%</div>
            <div id="statusMessage"></div>
        </div>
    </div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var boton = document.getElementById('boton');
            var mensajeBoton = document.getElementById('mensajeBoton');

            boton.addEventListener('mouseover', function() {
                mensajeBoton.style.display = 'block';
            });

            boton.addEventListener('mouseout', function() {
                mensajeBoton.style.display = 'none';
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $("#btnSubirArchivo").click(function() {
                var archivo = $("#archivo_csv")[0].files[0];
                if (archivo) {
                    var formData = new FormData();
                    formData.append("archivo_csv", archivo);

                    $("#btnSubirArchivo").hide();
                    document.getElementById('procesando').style.display = 'block';

                    $.ajax({
                        url: "procesar_archivo.php",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        
                        success: function(data) {
                            $("#statusMessage").text(data);
                            $("#progressBar").hide();
                            $("#procesando").hide();
                            $("#btnSubirArchivo").show();
                        },
                        error: function(xhr, status, error) {
                            console.log(error);
                            $("#statusMessage").text("Error al procesar el archivo.");
                            $("#progressBar").hide();
                            $("#procesando").hide();
                            $("#btnSubirArchivo").show();
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
