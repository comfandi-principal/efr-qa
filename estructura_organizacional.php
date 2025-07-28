<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set("America/Lima");
session_start();

$rol = $_SESSION['rol'] ?? null;

if ($rol == 2) {
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Somos EFR | Gestión de Cargos</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- CSS Files -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />
    <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>
    <script src="assets/js/alertasswee.js"></script>
    <link href="assets/css/main.css" rel="stylesheet" />
    <link href="assets/css/estructura_organizacional.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-default navbar-fixed-top">
        <?php include('nav.php'); ?>
    </nav>
    <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg')" width="100%" height="100%">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="wizard-container">
                        <div class="card wizard-card" data-color="blue" id="wizard">
                            <div class="card-header">
                                <h3 class="card-title text-center" style="color: white;"><i class="fas fa-users-cog me-2"></i>&nbsp;Gestión de Cargos</h3>
                            </div>
                            <div class="card-body">
                                <div class="step-indicator">
                                    <!-- Nuevo paso 0: Acción -->
                                    <div class="step active" id="step0">
                                        <span class="step-label">Acción</span>
                                    </div>
                                    <!-- Pasos existentes renumerados -->
                                    <div class="step" id="step1">
                                        <span class="step-label">Tipo de Cargo</span>
                                    </div>
                                    <div class="step" id="step2">
                                        <span class="step-label">Detalles</span>
                                    </div>
                                    <div class="step" id="step3">
                                        <span class="step-label">Responsable</span>
                                    </div>
                                    <div class="step" id="step4">
                                        <span class="step-label">Confirmación</span>
                                    </div>
                                </div>
                                
                                <form id="cargo-form">
                                    <!-- Secciones cargadas dinámicamente -->
                                    <?php include('Partials/seccion_accion.php'); ?>
                                    <?php include('Partials/seccion_tipo.php'); ?>
                                    <?php include('Partials/seccion_detalles_crear.php'); ?>
                                    <?php include('Partials/seccion_detalles_editar.php'); ?>
                                    <?php include('Partials/seccion_responsable.php'); ?>
                                    <?php include('Partials/seccion_confirmacion.php'); ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cargar todos los scripts JS -->
    <script src="assets/js/seccion_accion.js"></script>
    <script src="assets/js/seccion_tipo.js"></script>
    <script src="assets/js/seccion_detalles_crear.js"></script>
    <script src="assets/js/seccion_detalles_editar.js"></script>
    <script src="assets/js/seccion_responsable.js"></script>
    <script src="assets/js/seccion_confirmacion.js"></script>
    <script src="assets/js/estructura_organizacional.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
} else {
    header('location: login.php');
}
?>