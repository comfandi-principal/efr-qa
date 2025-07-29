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
        <!-- SheetJS para procesamiento Excel en cliente -->
        <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
        <style>
            /* Estilos adicionales para mejorar la experiencia Excel */
            .drop-area.excel-active {
                background-color: #e8f4e8;
                border-color: #28a745;
            }

            .file-info .excel-icon {
                color: #217346;
                font-size: 1.8rem;
            }

            .excel-badge {
                background-color: #217346;
                color: white;
                padding: 2px 8px;
                border-radius: 4px;
                font-size: 0.8rem;
                margin-left: 8px;
            }

            .cell-error {
                position: relative;
                background-color: #ffdddd !important;
                border: 1px solid #ff9999 !important;
            }

            .cell-error:hover::after {
                content: attr(title);
                position: absolute;
                background: #ffe6e6;
                border: 1px solid #ff9999;
                padding: 5px;
                z-index: 100;
                top: 100%;
                left: 0;
                white-space: pre-wrap;
            }
        </style>
    </head>

    <body>
        <nav class="navbar navbar-default navbar-fixed-top">
            <?php include('nav.php'); ?>
        </nav>
        <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg'); background-size:contain;" height="100%">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8 col-sm-offset-2">
                        <div class="wizard-container">
                            <div class="card wizard-card" data-color="blue" id="wizard">
                                <div class="card-header">
                                    <h3><i class="fa-solid fa-users"></i>&nbsp;Carga masiva beneficios</h3>
                                    <p class="mb-0">Sube información de beneficios otorgados de forma rápida y segura</p>
                                </div>
                                <form method="POST" id="formCargaMasiva" action="Controllers/procesar_carga.php" enctype="multipart/form-data">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <!-- Área de alerta de errores globales -->
                                            <div class="alert-container" id="globalAlertContainer" style="display: none;">
                                                <div class="alert alert-danger" role="alert">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                    <span id="globalAlertText"></span>
                                                </div>
                                            </div>

                                            <!-- Área de alerta para errores de validación -->
                                            <div class="alert-container" id="validationAlertContainer" style="display: none;">
                                                <div class="alert alert-danger" role="alert">
                                                    <i class="fas fa-exclamation-circle me-2"></i>
                                                    <span id="validationAlertText"></span>
                                                </div>
                                            </div>

                                            <div class="drop-area" id="dropArea">
                                                <i class="fas fa-file-excel"></i>
                                                <h4>Arrastra y suelta tu archivo Excel aquí</h4>
                                                <p class="text-muted">o haz clic para buscar en tu equipo</p>
                                                <input type="file" id="fileInput" class="file-input" name="archivo" accept=".xlsx, .xls">
                                            </div>
                                            <div class="file-info mb-2" id="fileInfo">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-excel excel-icon me-3"></i>
                                                    <div>
                                                        <h6 class="mb-0" id="fileName">Nombre del archivo</h6>
                                                        <small id="fileSize">Tamaño del archivo</small>
                                                    </div>
                                                    <span class="excel-badge">EXCEL</span>
                                                </div>
                                            </div>

                                            <!-- Contenedor para vista previa del Excel -->
                                            <div class="preview-container" id="previewContainer">
                                                <div class="preview-header">
                                                    <h5><i class="fas fa-table me-2"></i>&nbsp;Vista Previa</h5>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="closePreview">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>

                                                <!-- Estados de carga -->
                                                <div class="status-container">
                                                    <div class="status-card" id="loadingStatus" style="display:none;">
                                                        <div class="spinner-border text-primary" role="status"></div>
                                                        <div class="status-text">Procesando archivo...</div>
                                                    </div>

                                                    <div class="status-card" id="errorStatus" style="display:none;">
                                                        <i class="fas fa-times-circle text-danger"></i>
                                                        <div class="status-text" id="errorText"></div>
                                                    </div>

                                                    <div class="status-card" id="successStatus" style="display:none;">
                                                        <i class="fas fa-check-circle text-success"></i>
                                                        <div class="status-text" id="successText"></div>
                                                    </div>
                                                </div>

                                                <!-- Barra de progreso -->
                                                <div class="progress-container" id="progressContainer" style="display:none;">
                                                    <div class="progress">
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                            id="uploadProgress" role="progressbar"
                                                            style="width: 0%"></div>
                                                    </div>
                                                    <div class="status-info">
                                                        <span id="statusText">Iniciando...</span>
                                                    </div>
                                                </div>

                                                <!-- Vista previa de datos -->
                                                <div class="table-responsive mb-3" id="previewTableContainer" style="display:none;">
                                                    <table class="preview-table" id="previewTable">
                                                        <!-- La tabla se generará dinámicamente -->
                                                    </table>
                                                </div>
                                            </div>
                                            <button type="button" class="btn-sm mt-3" onclick="descargaPlantilla()">
                                                <i class="fa-solid fa-file-excel me-2"></i>&nbsp;Descarga plantilla
                                            </button>
                                        </div>

                                        <div class="instructions">
                                            <div class="instruction-title"><i class="fas fa-info-circle me-2"></i>&nbsp;Instrucciones:</div>
                                            <ul class="mb-0">
                                                <li>Columnas requeridas: código, grupo, beneficio, fecha, inversión, facilitador, tiempo, duración</li>
                                                <li>Formato fecha: DD/MM/AAAA</li>
                                                <li>Tiempo: horas, dias, semanas o meses</li>
                                                <li>Duración: número entero</li>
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
        <script src="assets/js/cargaMasivaBeneficios.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    </body>

    </html>
<?php
} else {
    header('location: login.php');
}
?>