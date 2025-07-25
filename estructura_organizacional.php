<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set("America/Lima");
session_start();

$rol = $_SESSION['rol'] ?? null;

if ($rol == 2) {
    include("conecta.php");

    // Consultas para obtener las jerarquías
    $resultdir = $conexion->query("SELECT idj, descripcion as direccion
                                   FROM jeranquia
                                   WHERE tipo = 1 
                                   ORDER BY descripcion asc");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Somos EFR | Gestión de Jerarquías</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />
    <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>
    <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="assets/js/alertasswee.js"></script>
    <link href="assets/css/main.css" rel="stylesheet" />
    <link rel="stylesheet" href="./assets/css/estructura_organizacional.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-default navbar-fixed-top">
        <?php include('nav_sin_bootstrap.php'); ?>
    </nav>
    <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg')" width="94%" height="100%">
        <div class="container" style="margin-top: 90px; margin-bottom: 50px;">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="wizard-container">
                        <div class="card wizard-card" data-color="blue" id="wizard">
                            <div class="card-header">
                                <h3 class="text-center"><i class="fas fa-sitemap me-2"></i>&nbsp;Gestión de Jerarquías</h3>
                                <p></p>
                            </div>
                            <div class="card-body">
                                <div class="step-indicator">
                                    <div class="step active" id="step0">
                                        <div class="step-number">1</div>
                                        <span class="step-label">Acción</span>
                                    </div>
                                    <div class="step" id="step1">
                                        <div class="step-number">2</div>
                                        <span class="step-label">Tipo</span>
                                    </div>
                                    <div class="step" id="step2">
                                        <div class="step-number">3</div>
                                        <span class="step-label">Detalles</span>
                                    </div>
                                    <div class="step" id="step3">
                                        <div class="step-number">4</div>
                                        <span class="step-label">Confirmación</span>
                                    </div>
                                </div>

                                <form id="jerarquia-form">
                                    <!-- Sección Acción -->
                                    <div id="section-accion" class="dynamic-section active">
                                        <h5 class="section-title">Seleccione una Acción</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card-option" data-option="crear">
                                                    <i class="fas fa-plus-circle"></i>&nbsp;
                                                    <h5 class="option-title">Crear Nueva Jerarquía</h5>
                                                    <p class="option-description">Registrar un nuevo elemento en la estructura organizacional</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card-option" data-option="editar">
                                                    <i class="fas fa-edit"></i>&nbsp;
                                                    <h5 class="option-title">Editar Jerarquía Existente</h5>
                                                    <p class="option-description">Modificar o eliminar un elemento existente en la estructura organizacional</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="navigation-buttons">
                                            <div></div>
                                            <button type="button" class="btn btn-next" onclick="showSection(1)">Siguiente</button>
                                        </div>
                                    </div>

                                    <!-- Sección Tipo -->
                                    <div id="section-tipo" class="dynamic-section">
                                        <h5 class="section-title">Seleccione el Tipo de Elemento</h5>
                                        <div class="type-selection">
                                            <div class="type-option" data-type="direccion">
                                                <i class="fas fa-building"></i>&nbsp;
                                                <div class="type-name">Dirección</div>
                                                <p class="option-description">Nivel superior de la organización</p>
                                            </div>
                                            <div class="type-option" data-type="gerencia">
                                                <i class="fas fa-chart-line"></i>&nbsp;
                                                <div class="type-name">Gerencia</div>
                                                <p class="option-description">Depende de una dirección</p>
                                            </div>
                                            <div class="type-option" data-type="jefatura">
                                                <i class="fas fa-users"></i>&nbsp;
                                                <div class="type-name">Jefatura</div>
                                                <p class="option-description">Depende de una gerencia</p>
                                            </div>
                                            <div class="type-option" data-type="coordinacion">
                                                <i class="fas fa-tasks"></i>&nbsp;
                                                <div class="type-name">Coordinación</div>
                                                <p class="option-description">Depende de una jefatura</p>
                                            </div>
                                        </div>
                                        <div class="navigation-buttons">
                                            <button type="button" class="btn btn-previous" onclick="showSection(0)">Anterior</button>
                                            <button type="button" class="btn btn-next" onclick="showSection(2)">Siguiente</button>
                                        </div>
                                    </div>

                                    <!-- Sección Detalles -->
                                    <div id="section-detalles" class="dynamic-section">
                                        <h5 class="section-title" id="detalles-title">Detalles del Elemento</h5>

                                        <!-- Campos para Creación -->
                                        <div id="campos-creacion">
                                            <!-- Campos para Dirección -->
                                            <div id="campos-direccion" class="campos-tipo">
                                                <div class="form-group">
                                                    <label for="nombre_direccion">Nombre de la Dirección <span class="required-star">*</span></label>
                                                    <input type="text" class="form-control" id="nombre_direccion" name="nombre_direccion" placeholder="Ingrese el nombre de la dirección" required>
                                                </div>
                                            </div>

                                            <!-- Campos para Gerencia -->
                                            <div id="campos-gerencia" class="campos-tipo" style="display:none;">
                                                <div class="form-group">
                                                    <label for="direccion_gerencia">Dirección <span class="required-star">*</span></label>
                                                    <select class="form-control" id="direccion_gerencia" name="direccion_gerencia" required>
                                                        <option value="">Seleccione una dirección</option>
                                                        <?php while ($row = $resultdir->fetch_assoc()): ?>
                                                            <option value="<?= $row['idj'] ?>"><?= $row['direccion'] ?></option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="nombre_gerencia">Nombre de la Gerencia <span class="required-star">*</span></label>
                                                    <input type="text" class="form-control" id="nombre_gerencia" name="nombre_gerencia" placeholder="Ingrese el nombre de la gerencia" required>
                                                </div>
                                            </div>

                                            <!-- Campos para Jefatura -->
                                            <div id="campos-jefatura" class="campos-tipo" style="display:none;">
                                                <div class="hierarchy-container">
                                                    <div class="hierarchy-item">
                                                        <div class="form-group">
                                                            <label for="direccion_jefatura">Dirección <span class="required-star">*</span></label>
                                                            <select class="form-control" id="direccion_jefatura" name="direccion_jefatura" required>
                                                                <option value="">Seleccione una dirección</option>
                                                                <?php
                                                                $resultdir->data_seek(0);
                                                                while ($row = $resultdir->fetch_assoc()):
                                                                ?>
                                                                    <option value="<?= $row['idj'] ?>"><?= $row['direccion'] ?></option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="hierarchy-item">
                                                        <div class="form-group">
                                                            <label for="gerencia_jefatura">Gerencia <span class="required-star">*</span></label>
                                                            <select class="form-control" id="gerencia_jefatura" name="gerencia_jefatura" required>
                                                                <option value="">Seleccione una gerencia</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="nombre_jefatura">Nombre de la Jefatura <span class="required-star">*</span></label>
                                                    <input type="text" class="form-control" id="nombre_jefatura" name="nombre_jefatura" placeholder="Ingrese el nombre de la jefatura" required>
                                                </div>
                                            </div>

                                            <!-- Campos para Coordinación -->
                                            <div id="campos-coordinacion" class="campos-tipo" style="display:none;">
                                                <div class="hierarchy-container">
                                                    <div class="hierarchy-item">
                                                        <div class="form-group">
                                                            <label for="direccion_coordinacion">Dirección <span class="required-star">*</span></label>
                                                            <select class="form-control" id="direccion_coordinacion" name="direccion_coordinacion" required>
                                                                <option value="">Seleccione una dirección</option>
                                                                <?php
                                                                $resultdir->data_seek(0);
                                                                while ($row = $resultdir->fetch_assoc()):
                                                                ?>
                                                                    <option value="<?= $row['idj'] ?>"><?= $row['direccion'] ?></option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="hierarchy-item">
                                                        <div class="form-group">
                                                            <label for="gerencia_coordinacion">Gerencia</label>
                                                            <select class="form-control" id="gerencia_coordinacion" name="gerencia_coordinacion">
                                                                <option value="">Seleccione una gerencia</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="hierarchy-item">
                                                        <div class="form-group">
                                                            <label for="jefatura_coordinacion">Jefatura</label>
                                                            <select class="form-control" id="jefatura_coordinacion" name="jefatura_coordinacion">
                                                                <option value="">Seleccione una jefatura</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="nombre_coordinacion">Nombre de la Coordinación <span class="required-star">*</span></label>
                                                    <input type="text" class="form-control" id="nombre_coordinacion" name="nombre_coordinacion" placeholder="Ingrese el nombre de la coordinación" required>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Sección para Edición -->
                                        <div id="campos-edicion" style="display:none;">
                                            <div class="registros-container" id="lista-registros">
                                                <!-- Aquí se cargarán los registros existentes para editar -->
                                            </div>
                                            
                                            <div id="formulario-edicion" style="display:none;">
                                                <h5 class="edit-section-title">Editar Registro</h5>
                                                <div id="form-edicion-contenido">
                                                    <!-- Formulario de edición se cargará aquí -->
                                                </div>
                                                <div class="navigation-buttons">
                                                    <button type="button" class="btn btn-cancelar-edicion" id="btn-cancelar-edicion">Cancelar Edición</button>
                                                    <button type="button" class="btn btn-submit" id="btn-guardar-edicion"> Guardar Cambios</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="navigation-buttons">
                                            <button type="button" class="btn btn-previous" onclick="showSection(1)">Anterior</button>
                                            <div id="contenedor-btn-next-detalles">
                                                <button type="button" class="btn btn-next" onclick="showSection(3)" id="btn-next-detalles">Siguiente</button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Sección Confirmación (solo para creación) -->
                                    <div id="section-confirmacion" class="dynamic-section">
                                        <h5 class="section-title">Confirmación de Datos</h5>

                                        <div class="confirmation-box">
                                            <div class="confirmation-item">
                                                <span class="confirmation-label">Acción:</span>
                                                <span class="confirmation-value" id="conf-accion">Crear Nueva Jerarquía</span>
                                            </div>
                                            <div class="confirmation-item">
                                                <span class="confirmation-label">Tipo:</span>
                                                <span class="confirmation-value" id="conf-tipo">-</span>
                                            </div>
                                            <div class="confirmation-item">
                                                <span class="confirmation-label">Ubicación:</span>
                                                <span class="confirmation-value" id="conf-ubicacion">-</span>
                                            </div>
                                            <div class="confirmation-item">
                                                <span class="confirmation-label">Nombre:</span>
                                                <span class="confirmation-value" id="conf-nombre">-</span>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="confirmacion" required>
                                                <label class="form-check-label" for="confirmacion">
                                                    Confirmo que los datos ingresados son correctos
                                                </label>
                                            </div>
                                        </div>

                                        <div class="navigation-buttons">
                                            <button type="button" class="btn btn-previous" onclick="showSection(2)">Anterior</button>
                                            <button type="submit" class="btn btn-submit" id="btn-submit">
                                                <i class="fas fa-save me-2"></i>&nbsp;Guardar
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
    </div>

    <script src="./assets/js/estructura_organizacional.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
} else {
    header('location: login.php');
}