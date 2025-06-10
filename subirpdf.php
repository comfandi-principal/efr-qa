<?php
error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

$cli = $_SESSION['cli'];


if (!isset($cli)) {
   header("Location: login.php");
}


 

?>
<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8" />
	<link rel="icon" type="image/png" href="assets/img/logoefr.png">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Somos EFR</title>



	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">


	<!-- CSS Files -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

	<link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />



    <style>
      body {
        font-family: 'Outfit', sans-serif;
      }
    </style>

    </head>

<body>


<div class="image-container set-full-height" 
     style="background-image: url('assets/img/fondoint.jpg'); width:100%; height:100%; min-height: 100vh; display: flex; justify-content: center; align-items: center;">
    
    <div class="container">
        <div class="content">
            <h2 class="text-center mb-4">Unir documentos en PDF</h2>

            <!-- Formulario abarca ambos inputs y botón -->
            <form action="unir_pdf.php" method="post" enctype="multipart/form-data">
            <div class="row justify-content-center mt-12">
                <div class="col-sm-6 d-flex flex-column align-items-center">
                    <div class="form-group w-100 text-center">
                        <label for="files" class="form-label ">Seleccionar PDFs:</label>
                        <input type="file" name="files[]" multiple accept="application/pdf" class="form-control text-center">
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mt-3">
                <div class="col-auto">
                    <button type="submit" class="class='btn btn-next btn-fill btn-primary btn-wd btn-sm'">Unir PDFs</button>
                </div>
            </div>
            </form>

            <div class="row justify-content-center mt-4">
                <div class="col-auto">
                    <button class="class='btn btn-next btn-fill btn-info btn-wd btn-sm'" onclick="cerrarPestana()">Cerrar</button>
                </div>
            </div>

        </div>
    </div>

</div>



<script>
    function cerrarPestana() {
        window.close();
    }
</script>

</body>
</html>
