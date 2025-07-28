<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set("America/Lima");
session_start();

$rol = $_SESSION['rol'];

if ($rol == 2) {
?>

    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8" />
        <link rel="icon" type="image/png" href="assets/img/logoefr.png">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <title>Somos EFR | Carga masiva colaboradores</title>
        <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
        <meta name="viewport" content="width=device-width" />
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
        <!-- CSS Files -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
        <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />
        <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>
        <script src="assets/js/alertasswee.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@panzoom/panzoom@9.4.0/dist/panzoom.min.js"></script>
        <link href="assets/css/main.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>

    <body>
        <nav class="navbar navbar-default navbar-fixed-top">
            <?php include('nav.php'); ?>
        </nav>
        <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg')" width="100%" height="100%">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2">
                    <div class="wizard-container">
                        <div class="card wizard-card" data-color="blue" id="wizard">
                            <div class="card-header">
                                <h3><i class="fas fa-cloud-upload-alt me-2"></i>Carga masiva colaboradores</h3>
                                <p class="mb-0">Sube información de colaboradores de forma rápida y segura</p>
                            </div>
                            <form method="POST" id="formCargaMasiva" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <div class="drop-area" id="dropArea">
                                            <i class="fas fa-file-csv"></i>
                                            <h4>Arrastra y suelta tu archivo CSV aquí</h4>
                                            <p class="text-muted">o haz clic para buscar en tu equipo</p>
                                            <input type="file" id="fileInput" class="file-input" name="archivo" accept=".csv">
                                        </div>
                                        <div class="file-info" id="fileInfo">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-csv fa-2x me-3 text-primary"></i>
                                                <div>
                                                    <h6 class="mb-0" id="fileName">Nombre del archivo</h6>
                                                    <small id="fileSize">Tamaño del archivo</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Contenedor para vista previa del CSV -->
                                        <div class="preview-container" id="previewContainer">
                                            <div class="preview-header">
                                                <h5><i class="fas fa-table me-2"></i>&nbsp;Vista Previa (Primeras 5 filas)</h5>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" id="closePreview">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="preview-table" id="previewTable">
                                                    <!-- La tabla se generará dinámicamente por su id -->
                                                </table>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-sm" onclick="descargaPlantilla()">
                                            <i class="fa-solid fa-file-csv me-2"></i>&nbsp;Descarga plantilla
                                        </button>
                                    </div>
                                    
                                    <div class="instructions">
                                        <div class="instruction-title">
                                            <i class="fas fa-info-circle me-2"></i>&nbsp;
                                            Instrucciones:
                                        </div>
                                        <ul class="mb-0">
                                            <li>Sólo se aceptan archivos en formato CSV</li>
                                            <li>El archivo debe contener exactamente las columnas requeridas: Cédula, Nombre completo, gerencia, etc. Otros campos serán ignorados</li>
                                            <li>Tamaño máximo: 10MB por archivo</li>
                                            <li>Para seleccionar un archivo, arrástralo o haz click en el área de arriba</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="btn-container">
                                        <button type="button" class="btn btn-preview" id="btnPreview" disabled>
                                            <i class="fas fa-eye me-2"></i>&nbsp;Previsualizar
                                        </button>
                                        <button type="submit" class="btn btn-upload" id="btnUpload" disabled>
                                            <i class="fas fa-upload me-2"></i>&nbsp;Cargar Archivo
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
} else {
    header('location: login.php');
}
?>