<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set("America/Lima");
session_start();

$rol = $_SESSION['rol'] ?? null;
if ($rol != 2) {
    header('location: login.php');
    exit;
}

require_once("conecta.php");
require_once('Actions/Crud_Actividad.php');
$crud = new CrudActividad($conexion);
$beneficios = $crud->obtenerBeneficios();
$actividades = $crud->listarTodo();
$idb = isset($_POST['idb']) ? (int)$_POST['idb'] : 0;

$query = "SELECT id, nombre 
          FROM actividades 
          WHERE idBeneficio = $idb";

$result = $conexion->query($query);

$options = '<option value="">Seleccione actividad</option>';

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $options .= "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
    }
}

echo $options;


$beneficiosArray = [];
while ($beneficio = $beneficios->fetch_assoc()) {
    $beneficiosArray[$beneficio['idb']] = $beneficio['beneficio'];
}

// Mensajes de éxito/error
$successMessage = $_GET['success'] ?? null;
$errorMessage = $_GET['error'] ?? null;
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Somos EFR | Gestión de Actividades</title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        <?php if ($successMessage): ?>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: '<?= $successMessage === "1" ? "Operación realizada correctamente" : $successMessage ?>',
                    confirmButtonColor: '#3498db'
                });
            });
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '<?= $errorMessage === "1" ? "Ocurrió un error en la operación" : $errorMessage ?>',
                    confirmButtonColor: '#3498db'
                });
            });
        <?php endif; ?>
    </script>
</head>

<body>
    <nav class="navbar navbar-default navbar-fixed-top">
        <?php include('nav_sin_bootstrap.php'); ?>
    </nav>
    <?php if (isset($_GET['success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Operación realizada correctamente.'
            });
        </script>
    <?php elseif (isset($_GET['error'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Hubo un problema en la operación.'
            });
        </script>
    <?php endif; ?>
    <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg'); background-size:cover" width="90%">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="wizard-container">
                        <div class="card wizard-card" data-color="blue" id="wizard">
                            <div class="card-header">
                                <h3 class="card-title text-center" style="color: white;"><i class="fa-solid fa-chart-simple"></i>&nbsp;Gestión de Actividades</h3>
                            </div>
                            <div class="card-body">
                                <form id="cargo-form">
                                    <div class="dynamic-section" id="section-detalles-editar" style="display: block;">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Selecciona una actividad de la lista para editarla o eliminarla
                                        </div>
                                        <div id="dynamic-fields-editar">
                                            <div id="contenidoTablaEditar">
                                                <label class="form-label text-info" style="font-weight: normal;">Registros encontrados:</label>
                                                <div class="table-responsive mb-3">
                                                    <table class="table table-striped preview-table">
                                                        <thead>
                                                            <tr>
                                                                <th style="text-align: center; width: 5%;">Nombre</th>
                                                                <th style="text-align: center;">Grupo</th>
                                                                <th style="text-align: center; width: 5%;">Beneficio</th>
                                                                <th style="text-align: center;">Beneficiarios</th>
                                                                <th style="text-align: center;">Fecha Inicio</th>
                                                                <th style="text-align: center;">Fecha Fin</th>
                                                                <th style="text-align: center;">Estado</th>
                                                                <th style="text-align: center;">Campos Adicionales</th>
                                                                <th style="text-align: center;">Adjuntos</th>
                                                                <th style="text-align: center;">Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            foreach ($actividades as $actividad):
                                                            ?>
                                                                <tr class="column-center">
                                                                    <td style="width: 5%; vertical-align: middle"><?= htmlspecialchars($actividad['nombre']) ?></td>
                                                                    <td style="vertical-align: middle"><?= htmlspecialchars($actividad['grupo']) ?></td>
                                                                    <td style="vertical-align: middle"><?= htmlspecialchars($actividad['beneficio']) ?></td>
                                                                    <td style="vertical-align: middle"><?= htmlspecialchars($actividad['beneficiarios']) ?></td>
                                                                    <td style="vertical-align: middle"><?= $actividad['fechaInicio'] ?></td>
                                                                    <td style="vertical-align: middle"><?= $actividad['fechaFin'] ?></td>
                                                                    <td style="vertical-align: middle"><?= $actividad['estado'] ?></td>
                                                                    <td style="vertical-align: middle"><?= $actividad['campos_adicionales'] == 1 ? 'Si' : 'No' ?></td>
                                                                    <td style="vertical-align: middle">
                                                                        <?php if ($actividad['adjuntos']): ?>
                                                                            <img src="<?= $actividad['adjuntos'] ?>" width="50em">
                                                                        <?php else: ?>
                                                                            <span class="text-danger">Sin Adjunto</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td style="vertical-align: middle">
                                                                    <button type="button" class="btn btn-sm btn-warning" 
                                                                        onclick="editarActividad(<?= $actividad['id'] ?>)">
                                                                        <i class="fas fa-edit"></i> Editar
                                                                    </button>
                                                                    <button type="button" class="btn btn-sm btn-danger" 
                                                                        onclick="eliminarActividad(<?= $actividad['id'] ?>)">
                                                                        <i class="fas fa-trash"></i> Eliminar
                                                                    </button>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="Views/crearActividad.php" class="btn btn-upload">
                                            <i class="fa-solid fa-plus"></i>&nbsp;Crear Actividad
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function editarActividad(id) {
            window.location.href = 'Views/editarActividad.php?id=' + id;
        }

        function eliminarActividad(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esta acción!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'Controllers/actividadesController.php?action=delete&id=' + id;
                }
            });
        }
        function eliminarActividad(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esta acción!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'Controllers/actividadesController.php?action=delete&id=' + id;
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>