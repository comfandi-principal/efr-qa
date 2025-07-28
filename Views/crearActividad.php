<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set("America/Lima");
session_start();

$rol = $_SESSION['rol'] ?? null;
if ($rol != 2) {
    header('location: ../login.php');
    exit;
}

require_once("../conecta.php");
require_once('../Actions/Crud_Actividad.php');
$crud = new CrudActividad($conexion);

$beneficios = $crud->obtenerBeneficios();
$grupos = $crud->obtenerGrupos();
$combos = $crud->listarCombos();
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="../assets/img/logoefr.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Somos EFR | Crear Actividad</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- CSS Files -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />
    <script src="../assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>
    <link href="../assets/css/main.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-default navbar-fixed-top">
        <?php include('../nav_sin_bootstrap.php'); ?>
    </nav>
    <?php if (isset($_GET['error'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '¡Error al crear la actividad!'
            });
        </script>
    <?php endif; ?>
    <div class="image-container set-full-height" style="background-image: url('../assets/img/fondoint.jpg')">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="wizard-container">
                        <div class="card wizard-card" data-color="blue" id="wizard">
                            <div class="card-header">
                                <h3 class="card-title text-center" style="color: white;">
                                    <i class="fa-solid fa-plus"></i>&nbsp;Crear Nueva Actividad
                                </h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" id="formActividades" action="../Controllers/actividadesController.php" enctype="multipart/form-data">
                                    <!-- <form method="POST" id="formActividades" action="../testForm.php" enctype="multipart/form-data"> -->

                                    <input type="hidden" name="action" value="create">
                                    <div class="form-grid">
                                        <div class="form-group">
                                            <label for="inputName">Nombre Actividad</label>
                                            <input type="text" class="form-control" id="inputName" name="inputName" placeholder="Ingrese el nombre de la actividad" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="grupo">Grupo</label>
                                            <!-- <input type="text" class="form-control" id="grupo" name="grupo" placeholder="Ingrese el grupo" required> -->
                                            <select class="form-control" id="grupo" name="grupo" required>
                                                <option value="">Seleccione un grupo</option>
                                                <?php while ($grupo = $grupos->fetch_assoc()): ?>
                                                    <option value="<?= $grupo['idb'] ?>">
                                                        <?= htmlspecialchars($grupo['beneficio']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Beneficio</label>
                                            <select class="form-control" name="beneficio" id="beneficio" required>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="beneficiarios">Requiere beneficiarios?</label>
                                            <select class="form-control" id="beneficiarios" name="beneficiarios">
                                                <option value="">Seleccione una opción</option>
                                                <option value="Si">Si</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="fechaInicio">Fecha Inicio</label>
                                            <input type="date" class="form-control" id="fechaInicio" name="fechaInicio" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="fechaFin">Fecha fin</label>
                                            <input type="date" class="form-control" id="fechaFin" name="fechaFin" required>
                                        </div>
                                        <div class="form-group ">
                                            <label for="estado">Estado Actividad</label>
                                        <select class="form-control" id="estado" name="estado" required>
                                            <option value="Activo" selected>Activo</option>
                                            <option value="Inactivo">Inactivo</option>
                                            <option value="Completado">Completado</option>
                                        </select>
                                    </div>
                                    <div class="form-group align-items-center">
                                        <label for="campos_adicionales" style="margin-top: 2.4em;">
                                            <input type="checkbox" id="campos_adicionales" name="campos_adicionales" /> Habilitar campos adicionales?
                                        </label><br />
                                    </div>
                                    <div class="form-group ">
                                        <label for="estado">Asignar Combo:</label>
                                        <select class="form-control" id="idCombo" name="idCombo" required>
                                                <option value="">Seleccione un combo</option>
                                                <option value="0" class="text-danger">- Sin Combo -</option>
                                                <?php while ($combo = $combos->fetch_assoc()): ?>
                                                    <option value="<?= $combo['idb'] ?>">
                                                        <?= htmlspecialchars($combo['detalle']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                    </div>
                                    
                                </div>
                                    
                                    <div class="drop-area" id="dropArea">
                                        <i class="fas fa-file-pdf"></i>
                                        <h4>Arrastra y suelta tu archivo aquí</h4>
                                        <p class="text-muted">Formatos aceptados: PDF, JPG, PNG</p>
                                        <input type="file" id="fileInput" class="file-input" name="archivo" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>
                                    <div class="file-info" id="fileInfo">
                                        <div class="file-content">
                                            <div class="file-icon">
                                                <i class="fas fa-file-pdf" id="fileTypeIcon"></i>
                                            </div>
                                            <div class="file-details">
                                                <h5 id="fileName">Nombre del archivo</h5>
                                                <small id="fileSize">Tamaño del archivo</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn-submit">Crear Actividad</button>
                                    </div>

                                    <div class="col-md-4"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $("#grupo").on('change', function() {
                $("#grupo option:selected").each(function() {
                    idb = $(this).val();
                    $.post("../beneficio.php", {
                        idb: idb
                    }, function(data) {
                        $("#beneficio").html(data);
                    });
                });
            });

        });
    </script>
    <script src="../assets/js/actividades.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>