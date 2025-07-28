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

$id = $_GET['id'] ?? 0;
$actividad = $crud->buscarPorId($id);

if (!$actividad) {
    header('location: ../actividades.php');
    exit;
}

$beneficios = $crud->obtenerBeneficios();
$convocatorias = $crud->obtenerConvocatorias();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="../assets/img/logoefr.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Somos EFR | Editar Actividad</title>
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
    <div class="image-container set-full-height" style="background-image: url('../assets/img/fondoint.jpg')">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="wizard-container">
                        <div class="card wizard-card" data-color="blue" id="wizard">
                            <div class="card-header">
                                <h3 class="card-title text-center" style="color: white;">
                                    <i class="fa-solid fa-edit"></i>&nbsp;Editar Actividad
                                </h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" id="formActividades" action="../Controllers/actividadesController.php" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?= $actividad['id'] ?>">
                                    <div class="form-grid">
                                        <div class="form-group">
                                            <label for="inputName">Nombre Actividad</label>
                                            <input type="text" class="form-control" id="inputName" name="inputName"
                                                value="<?= htmlspecialchars($actividad['nombre']) ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="grupo">Grupo</label>
                                            <input type="text" class="form-control" id="grupo" name="grupo"
                                                value="<?= htmlspecialchars($actividad['grupo']) ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="tipoEvento">Tipo de evento</label>
                                            <input type="text" class="form-control" id="tipoEvento" name="tipoEvento"
                                                value="<?= htmlspecialchars($actividad['tipo']) ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="beneficiarios">Beneficiarios</label>
                                            <select class="form-control" id="beneficiarios" name="beneficiarios">
                                                <option value="">Seleccione una opción</option>
                                                <option value="1" <?= $actividad['beneficiarios'] == '1' ? 'selected' : '' ?>>Beneficiario 1</option>
                                                <option value="2" <?= $actividad['beneficiarios'] == '2' ? 'selected' : '' ?>>Beneficiario 2</option>
                                                <option value="3" <?= $actividad['beneficiarios'] == '3' ? 'selected' : '' ?>>Beneficiario 3</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="convocatoria">Convocatoria</label>
                                            <select class="form-control" id="convocatoria" name="convocatoria">
                                                <option value="">Seleccione una convocatoria</option>
                                                <?php
                                                $convocatorias->data_seek(0);
                                                while ($convocatoria = $convocatorias->fetch_assoc()): ?>
                                                    <option value="<?= $convocatoria['ids'] ?>"
                                                        <?= $convocatoria['ids'] == $actividad['idConvocatoria'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($convocatoria['plazact']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="beneficio">Beneficio</label>
                                            <select class="form-control" id="beneficio" name="beneficio">
                                                <option value="">Seleccione un beneficio</option>
                                                <?php
                                                $beneficios->data_seek(0);
                                                while ($beneficio = $beneficios->fetch_assoc()): ?>
                                                    <option value="<?= $beneficio['idb'] ?>"
                                                        <?= $beneficio['idb'] == $actividad['idBeneficio'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($beneficio['beneficio']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="fechaInicio">Fecha Inicio</label>
                                            <input type="date" class="form-control" id="fechaInicio" name="fechaInicio"
                                                value="<?= $actividad['fechaInicio'] ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="fechaFin">Fecha fin</label>
                                            <input type="date" class="form-control" id="fechaFin" name="fechaFin"
                                                value="<?= $actividad['fechaFin'] ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="estado">Estado</label>
                                            <select class="form-control" id="estado" name="estado">
                                                <option value="Activo" <?= $actividad['estado'] == 'Activo' ? 'selected' : '' ?>>Activo</option>
                                                <option value="Inactivo" <?= $actividad['estado'] == 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="comentario">Comentarios</label>
                                        <textarea class="form-control" id="comentario" name="comentario" rows="3"><?=htmlspecialchars($actividad['comentarios']) ?></textarea>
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
                                    <?php if ($actividad['adjuntos']): ?>
                                        <div class="mt-3">
                                            <label>Archivo actual (click para abrir):</label>
                                            <div class="d-flex align-items-center">
                                                <a href="../<?= $actividad['adjuntos'] ?>" target="_blank" class="me-3" target="_blank">
                                                    <?php
                                                    $ext = pathinfo($actividad['adjuntos'], PATHINFO_EXTENSION);
                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'pdf'])): ?>
                                                        <i class="fas fa-file-image fa-2x text-primary"></i>
                                                    <?php else: ?>
                                                        <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                                    <?php endif; ?>
                                                    <span><?= basename($actividad['adjuntos']) ?></span>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <button type="submit" class="btn-submit">Actualizar Actividad</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/actividades.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>