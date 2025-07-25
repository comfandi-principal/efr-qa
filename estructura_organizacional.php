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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos optimizados */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #21a6f3;
            --light-color: #ecf0f1;
            --dark-color: #34495e;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            padding-bottom: 30px;
        }

        .wizard-card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background: white;
            margin-top: 20px;
        }

        .card-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            padding: 20px 30px;
            border-bottom: none;
            color: white;
        }

        .card-title {
            font-weight: 700;
            font-size: 1.8rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
            margin-bottom: 0;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin: 20px 0 30px;
            position: relative;
        }

        .step-indicator:before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #e0e0e0;
            z-index: 1;
        }

        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 24%;
        }

        .step.active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }

        .step.active .step-number {
            background: var(--accent-color);
            color: white;
            transform: scale(1.1);
            border-color: var(--accent-color);
        }

        .step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 50%;
            margin: 0 auto 8px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .step-label {
            font-size: 0.85rem;
            color: #95a5a6;
            transition: color 0.3s ease;
        }

        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-color);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: border-color 0.3s;
            font-size: 1.3rem;
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .btn {
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            font-size: 1rem;
        }

        .btn-previous {
            background-color: #95a5a6;
            color: white;
        }

        .btn-previous:hover {
            background-color: #7f8c8d;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-next {
            background-color: var(--secondary-color);
            color: white;
        }

        .btn-next:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-submit {
            background-color: var(--success-color);
            color: white;
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
        }

        .btn-submit:hover {
            background-color: #219653;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-option {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            background: white;
            height: 100%;
        }

        .card-option:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card-option.option-selected {
            border-color: var(--accent-color);
            background-color: rgba(33, 166, 243, 0.05);
        }

        .card-option i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--secondary-color);
        }

        .card-option.option-selected i {
            color: var(--accent-color);
        }

        .option-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 10px;
            font-size: 1.2rem;
        }

        .option-description {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .confirmation-box {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .confirmation-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            display: flex;
        }

        .confirmation-item:last-child {
            border-bottom: none;
        }

        .confirmation-label {
            font-weight: 600;
            color: var(--dark-color);
            width: 180px;
            min-width: 180px;
        }

        .confirmation-value {
            color: var(--primary-color);
            flex-grow: 1;
        }

        .form-check-input:checked {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .form-check-label {
            margin-left: 10px;
            color: var(--dark-color);
        }

        .required-star {
            color: var(--danger-color);
            margin-left: 3px;
        }

        .hierarchy-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .hierarchy-item {
            flex: 1;
            min-width: 200px;
        }

        .type-selection {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .type-option {
            flex: 1;
            text-align: center;
            padding: 20px 15px;
            margin: 0 5px 15px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 200px;
        }

        .type-option:hover {
            background-color: #f5f9ff;
        }

        .type-option.selected {
            border-color: var(--accent-color);
            background-color: rgba(33, 166, 243, 0.05);
        }

        .type-option i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }

        .type-option.selected i {
            color: var(--accent-color);
        }

        .type-name {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .dynamic-section {
            display: none;
            padding: 20px 0;
        }

        .dynamic-section.active {
            display: block;
        }

        .campos-tipo {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #edf2f7;
            margin-bottom: 20px;
        }
        
        /* Nuevos estilos para la edición */
        .registros-container {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            background: white;
        }
        
        .registro-item {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .registro-item:last-child {
            border-bottom: none;
        }
        
        .registro-nombre {
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .registro-ubicacion {
            font-size: 0.9rem;
            color: #7f8c8d;
            margin-top: 3px;
        }
        
        .registro-acciones {
            display: flex;
            gap: 10px;
        }
        
        .btn-editar, .btn-eliminar {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 6px;
        }
        
        .btn-editar {
            background-color: var(--warning-color);
            color: white;
        }
        
        .btn-eliminar {
            background-color: var(--danger-color);
            color: white;
        }
        
        .btn-cancelar-edicion {
            background-color: #95a5a6;
            color: white;
        }
        
        .btn-editar:hover, .btn-eliminar:hover, .btn-cancelar-edicion:hover {
            opacity: 0.9;
        }
        
        .edit-section-title {
            margin-bottom: 20px;
            color: var(--primary-color);
            border-bottom: 2px solid var(--warning-color);
            padding-bottom: 10px;
        }
        
        #formulario-edicion {
            background: #fff9e6;
            border: 1px solid var(--warning-color);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
        }
        
        /* Ocultar paso de confirmación en modo edición */
        body.modo-edicion #section-confirmacion {
            display: none;
        }
        
        body.modo-edicion #step3 {
            display: none;
        }
        
        /* Ajustar línea del indicador de pasos en modo edición */
        body.modo-edicion .step-indicator:before {
            width: 66%;
        }
        
        #debug-panel, #debug-toggle {
            display: none;
            visibility: hidden;
        }
    </style>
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
                                <h3 class="card-title text-center"><i class="fas fa-sitemap me-2"></i>Gestión de Jerarquías</h3>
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
                                                    <i class="fas fa-plus-circle"></i>
                                                    <h5 class="option-title">Crear Nueva Jerarquía</h5>
                                                    <p class="option-description">Registrar un nuevo elemento en la estructura organizacional</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card-option" data-option="editar">
                                                    <i class="fas fa-edit"></i>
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
                                                <i class="fas fa-building"></i>
                                                <div class="type-name">Dirección</div>
                                                <p class="option-description">Nivel superior de la organización</p>
                                            </div>
                                            <div class="type-option" data-type="gerencia">
                                                <i class="fas fa-chart-line"></i>
                                                <div class="type-name">Gerencia</div>
                                                <p class="option-description">Depende de una dirección</p>
                                            </div>
                                            <div class="type-option" data-type="jefatura">
                                                <i class="fas fa-users"></i>
                                                <div class="type-name">Jefatura</div>
                                                <p class="option-description">Depende de una gerencia</p>
                                            </div>
                                            <div class="type-option" data-type="coordinacion">
                                                <i class="fas fa-tasks"></i>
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
                                                    <button type="button" class="btn btn-submit" id="btn-guardar-edicion">Guardar Cambios</button>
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
                                                <i class="fas fa-save me-2"></i>Guardar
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

    <script>
        // Variables globales
        window.currentSection = 0;
        window.totalSections = 4;
        window.modoEdicion = false;
        window.selectedOption = null;
        window.selectedType = null;
        window.selectedLevel = null;
        window.registroEditando = null;

        // Función para actualizar atributos required
        function actualizarRequeridos() {
            $('.campos-tipo input, .campos-tipo select').prop('required', false);
            if (window.selectedType) {
                $(`#campos-${window.selectedType} input, #campos-${window.selectedType} select`)
                    .prop('required', true);
            }
        }

        // Inicializar todas las secciones como ocultas
        $('.dynamic-section').removeClass('active');
        $('#section-accion').addClass('active');

        // Función para mostrar secciones
        window.showSection = function(sectionNumber) {
            // Validar que se haya seleccionado una opción en la sección de acción
            if (sectionNumber >= 1 && !window.selectedOption) {
                Swal.fire('Seleccione una acción', 'Por favor seleccione si desea crear o editar una jerarquía', 'warning');
                return;
            }

            // Validar que se haya seleccionado un tipo en la sección de tipo
            if (sectionNumber >= 2 && !window.selectedType) {
                Swal.fire('Seleccione un tipo', 'Por favor seleccione el tipo de elemento que desea crear', 'warning');
                return;
            }

            // En modo edición, no permitir ir a la sección de confirmación
            if (window.modoEdicion && sectionNumber === 3) {
                sectionNumber = 2; // quedarse en la sección de detalles
            }

            window.currentSection = sectionNumber;

            // Ocultar todas las secciones
            $('.dynamic-section').removeClass('active');

            // Mostrar la sección actual
            if (sectionNumber === 0) $('#section-accion').addClass('active');
            else if (sectionNumber === 1) $('#section-tipo').addClass('active');
            else if (sectionNumber === 2) $('#section-detalles').addClass('active');
            else if (sectionNumber === 3) $('#section-confirmacion').addClass('active');

            // Actualizar indicadores de paso
            $('.step').removeClass('active');
            $(`#step${sectionNumber}`).addClass('active');

            // Actualizar confirmación si estamos en la última sección
            if (sectionNumber === 3) {
                actualizarConfirmacion();
            }

            // Si estamos en modo edición y en la sección de detalles
            if (sectionNumber === 2 && window.modoEdicion) {
                cargarRegistrosEdicion();
            }
        }

        // Selección de opción (Crear/Editar)
        $('.card-option').click(function() {
            $('.card-option').removeClass('option-selected');
            $(this).addClass('option-selected');
            window.selectedOption = $(this).data('option');
            window.modoEdicion = (window.selectedOption === 'editar');
            
            // Agregar/quitar clase para modo edición
            if (window.modoEdicion) {
                $('body').addClass('modo-edicion');
            } else {
                $('body').removeClass('modo-edicion');
            }
            
            // Actualizar texto de confirmación según selección
            if (window.modoEdicion) {
                $('#conf-accion').text('Editar Jerarquía Existente');
                $('.btn-submit').html('<i class="fas fa-sync-alt me-2"></i>Actualizar');
                
                // Mostrar sección de edición y ocultar creación
                $('#campos-creacion').hide();
                $('#campos-edicion').show();
                $('#contenedor-btn-next-detalles').hide();
            } else {
                $('#conf-accion').text('Crear Nueva Jerarquía');
                $('.btn-submit').html('<i class="fas fa-save me-2"></i>Guardar');
                
                // Mostrar sección de creación y ocultar edición
                $('#campos-creacion').show();
                $('#campos-edicion').hide();
                $('#formulario-edicion').hide();
                $('#contenedor-btn-next-detalles').show();
            }
        });

        // Selección de tipo de elemento
        $('.type-option').click(function() {
            $('.type-option').removeClass('selected');
            $(this).addClass('selected');
            window.selectedType = $(this).data('type');

            // Determinar el nivel según el tipo
            const levelMap = {
                'direccion': 1,
                'gerencia': 2,
                'jefatura': 3,
                'coordinacion': 4
            };
            window.selectedLevel = levelMap[window.selectedType];

            // Actualizar título de detalles
            const typeNames = {
                'direccion': 'Dirección',
                'gerencia': 'Gerencia',
                'jefatura': 'Jefatura',
                'coordinacion': 'Coordinación'
            };
            
            if (window.modoEdicion) {
                $('#detalles-title').text(`Editar ${typeNames[window.selectedType]}`);
            } else {
                $('#detalles-title').text(`Detalles de la Nueva ${typeNames[window.selectedType]}`);
            }

            // Mostrar campos correspondientes
            $('.campos-tipo').hide();
            $(`#campos-${window.selectedType}`).show();

            // Actualizar confirmación
            $('#conf-tipo').text(typeNames[window.selectedType]);
            actualizarRequeridos();
        });

        // Carga jerárquica de selects para Jefatura (Creación)
        $('#direccion_jefatura').change(function() {
            const direccionId = $(this).val();
            const $gerencia = $('#gerencia_jefatura');

            // Resetear selects dependientes
            $gerencia.html('<option value="">Seleccione una gerencia</option>');

            if (!direccionId) return;

            // Cargar gerencias según dirección seleccionada
            $.post("gerenciadd.php", {
                idj: direccionId
            }, function(data) {
                $("#gerencia_jefatura").html(data);
            });
        });

        // Carga jerárquica de selects para Coordinación (Creación)
        $('#direccion_coordinacion').change(function() {
            const direccionId = $(this).val();
            const $gerencia = $('#gerencia_coordinacion');
            const $jefatura = $('#jefatura_coordinacion');

            // Resetear selects dependientes
            $gerencia.html('<option value="">Seleccione una gerencia</option>');
            $jefatura.html('<option value="">Seleccione una jefatura</option>');

            if (!direccionId) return;

            // Cargar gerencias según dirección seleccionada
            $.post("gerenciadd.php", {
                idj: direccionId
            }, function(data) {
                $("#gerencia_coordinacion").html(data);
            });
        });

        $('#gerencia_coordinacion').change(function() {
            const gerenciaId = $(this).val();
            const $jefatura = $('#jefatura_coordinacion');

            // Resetear selects dependientes
            $jefatura.html('<option value="">Seleccione una jefatura</option>');

            if (!gerenciaId) return;

            // Cargar jefaturas según gerencia seleccionada
            $.post("jefaturadd.php", {
                idj: gerenciaId
            }, function(data) {
                $("#jefatura_coordinacion").html(data);
            });
        });

        // Actualizar datos en la sección de confirmación
        function actualizarConfirmacion() {
            let ubicacion = '';
            let nombre = '';

            switch (window.selectedType) {
                case 'direccion':
                    nombre = $('#nombre_direccion').val();
                    ubicacion = 'Nivel superior';
                    break;

                case 'gerencia':
                    const dirGerencia = $('#direccion_gerencia option:selected').text();
                    nombre = $('#nombre_gerencia').val();
                    ubicacion = dirGerencia;
                    break;

                case 'jefatura':
                    const dirJefatura = $('#direccion_jefatura option:selected').text();
                    const gerJefatura = $('#gerencia_jefatura option:selected').text();
                    nombre = $('#nombre_jefatura').val();
                    ubicacion = `${dirJefatura} → ${gerJefatura}`;
                    break;

                case 'coordinacion':
                    const dirCoord = $('#direccion_coordinacion option:selected').text();
                    const gerCoord = $('#gerencia_coordinacion option:selected').text() || '';
                    const jefCoord = $('#jefatura_coordinacion option:selected').text() || '';

                    // Construir ubicación jerárquica
                    ubicacion = dirCoord;
                    if (gerCoord) ubicacion += ` → ${gerCoord}`;
                    if (jefCoord) ubicacion += ` → ${jefCoord}`;

                    nombre = $('#nombre_coordinacion').val();
                    break;
            }

            $('#conf-ubicacion').text(ubicacion);
            $('#conf-nombre').text(nombre);
        }

        // Evento para actualizar confirmación al cambiar datos
        $('select, input').change(function() {
            actualizarConfirmacion();
        });

        $('input').keyup(function() {
            actualizarConfirmacion();
        });

        // ================================================
        // FUNCIONALIDAD PARA EDICIÓN DE REGISTROS
        // ================================================
        
        // Cargar registros para edición
        function cargarRegistrosEdicion() {
            if (!window.selectedType) return;
            
            // Mostrar spinner mientras se cargan los datos
            $('#lista-registros').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando registros...</p>
                </div>
            `);
            
            // Obtener datos del servidor
            $.post("obtener_registros.php", { 
                tipo: window.selectedType 
            }, function(data) {
                $('#lista-registros').html(data);
            });
        }
        
        // Manejar clic en botón editar
        $(document).on('click', '.btn-editar', function() {
            const id = $(this).data('id');
            const tipo = window.selectedType;
            
            // Mostrar spinner mientras se carga el formulario
            $('#form-edicion-contenido').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando formulario de edición...</p>
                </div>
            `);
            
            $('#formulario-edicion').show();
            $('#lista-registros').hide();
            
            // Obtener datos del registro para editar
            $.post("cargar_formulario_edicion.php", { 
                id: id,
                tipo: tipo 
            }, function(data) {
                $('#form-edicion-contenido').html(data);
                window.registroEditando = id;
                
                // Inicializar eventos para selects dinámicos en edición
                inicializarEventosEdicion();
            });
        });
        
        // Manejar clic en botón eliminar
        $(document).on('click', '.btn-eliminar', function() {
            const id = $(this).data('id');
            const tipo = window.selectedType;
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Esta acción no se puede deshacer!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Enviar solicitud de eliminación
                    $.post("eliminar_registro.php", {
                        id: id,
                        tipo: tipo
                    }, function(response) {
                        if (response.success) {
                            Swal.fire('¡Eliminado!', response.message, 'success');
                            cargarRegistrosEdicion(); // Recargar la lista
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    }, 'json');
                }
            });
        });
        
        // Cancelar edición
        $('#btn-cancelar-edicion').click(function() {
            $('#formulario-edicion').hide();
            $('#lista-registros').show();
            window.registroEditando = null;
        });
        
        // Guardar cambios en edición
        $('#btn-guardar-edicion').click(function() {
            if (!window.registroEditando) return;
            
            // Recoger datos del formulario
            const formData = {
                id: window.registroEditando,
                tipo: window.selectedType,
                accion: 'editar'
            };
            
            // Agregar datos según el tipo
            switch (window.selectedType) {
                case 'direccion':
                    formData.nombre = $('#edit_nombre_direccion').val();
                    break;
                case 'gerencia':
                    formData.nombre = $('#edit_nombre_gerencia').val();
                    formData.direccion = $('#edit_direccion_gerencia').val();
                    break;
                case 'jefatura':
                    formData.nombre = $('#edit_nombre_jefatura').val();
                    formData.direccion = $('#edit_direccion_jefatura').val();
                    formData.gerencia = $('#edit_gerencia_jefatura').val();
                    break;
                case 'coordinacion':
                    formData.nombre = $('#edit_nombre_coordinacion').val();
                    formData.direccion = $('#edit_direccion_coordinacion').val();
                    formData.gerencia = $('#edit_gerencia_coordinacion').val() || null;
                    formData.jefatura = $('#edit_jefatura_coordinacion').val() || null;
                    break;
            }
            
            // Cambiar texto del botón durante el envío
            const submitBtn = $('#btn-guardar-edicion');
            submitBtn.prop('disabled', true);
            submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Guardando...');
            
            // Enviar datos por AJAX
            $.ajax({
                type: "POST",
                url: "testForm.php",
                data: formData,
                dataType: "json",
                success: function(response) {
                    submitBtn.prop('disabled', false);
                    submitBtn.html('Guardar Cambios');
                    
                    if (response.success) {
                        Swal.fire({
                            title: "¡Actualizado!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(() => {
                            // Volver a la lista
                            $('#formulario-edicion').hide();
                            $('#lista-registros').show();
                            cargarRegistrosEdicion();
                        });
                    } else {
                        Swal.fire("Error", response.message, "error");
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire("Error", "Error al enviar los datos: " + error, "error");
                    submitBtn.prop('disabled', false);
                    submitBtn.html('Guardar Cambios');
                }
            });
        });
        
        // Inicializar eventos para selects dinámicos en edición
        function inicializarEventosEdicion() {
            // Carga jerárquica de selects para Jefatura (Edición)
            $('#edit_direccion_jefatura').change(function() {
                const direccionId = $(this).val();
                const $gerencia = $('#edit_gerencia_jefatura');

                // Resetear selects dependientes
                $gerencia.html('<option value="">Seleccione una gerencia</option>');

                if (!direccionId) return;

                // Cargar gerencias según dirección seleccionada
                $.post("gerenciadd.php", {
                    idj: direccionId
                }, function(data) {
                    $("#edit_gerencia_jefatura").html(data);
                });
            });

            // Carga jerárquica de selects para Coordinación (Edición)
            $('#edit_direccion_coordinacion').change(function() {
                const direccionId = $(this).val();
                const $gerencia = $('#edit_gerencia_coordinacion');
                const $jefatura = $('#edit_jefatura_coordinacion');

                // Resetear selects dependientes
                $gerencia.html('<option value="">Seleccione una gerencia</option>');
                $jefatura.html('<option value="">Seleccione una jefatura</option>');

                if (!direccionId) return;

                // Cargar gerencias según dirección seleccionada
                $.post("gerenciadd.php", {
                    idj: direccionId
                }, function(data) {
                    $("#edit_gerencia_coordinacion").html(data);
                });
            });

            $('#edit_gerencia_coordinacion').change(function() {
                const gerenciaId = $(this).val();
                const $jefatura = $('#edit_jefatura_coordinacion');

                // Resetear selects dependientes
                $jefatura.html('<option value="">Seleccione una jefatura</option>');

                if (!gerenciaId) return;

                // Cargar jefaturas según gerencia seleccionada
                $.post("jefaturadd.php", {
                    idj: gerenciaId
                }, function(data) {
                    $("#edit_jefatura_coordinacion").html(data);
                });
            });
        }
        // ================================================
        // FIN FUNCIONALIDAD PARA EDICIÓN DE REGISTROS
        // ================================================

        // Envío del formulario principal (solo para creación)
        $("#jerarquia-form").submit(function(e) {
            e.preventDefault();
            
            // Si estamos en modo edición, no procesar este formulario
            if (window.modoEdicion) return;
            
            actualizarRequeridos();

            if (!$("#confirmacion").prop("checked")) {
                Swal.fire("Error", "Debe confirmar que los datos son correctos", "error");
                return;
            }

            // Recoger datos del formulario según el tipo seleccionado
            const formData = {
                accion: window.selectedOption,
                tipo: window.selectedType,
                nivel: window.selectedLevel
            };

            // Agregar datos específicos según el tipo
            switch (window.selectedType) {
                case 'direccion':
                    formData.nombre = $('#nombre_direccion').val();
                    break;

                case 'gerencia':
                    formData.direccion = $("#direccion_gerencia").val();
                    formData.nombre = $("#nombre_gerencia").val();
                    break;

                case 'jefatura':
                    formData.direccion = $("#direccion_jefatura").val();
                    formData.gerencia = $("#gerencia_jefatura").val();
                    formData.nombre = $("#nombre_jefatura").val();
                    break;

                case 'coordinacion':
                    formData.direccion = $("#direccion_coordinacion").val();
                    formData.gerencia = $("#gerencia_coordinacion").val() || null;
                    formData.jefatura = $("#jefatura_coordinacion").val() || null;
                    formData.nombre = $("#nombre_coordinacion").val();
                    break;
            }

            // Cambiar texto del botón durante el envío
            const submitBtn = $('#btn-submit');
            submitBtn.prop('disabled', true);
            submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Guardando...');

            // Enviar datos por AJAX
            $.ajax({
                type: "POST",
                url: "testForm.php",
                data: formData,
                dataType: "json",
                success: function(response) {
                    submitBtn.prop('disabled', false);
                    submitBtn.html('<i class="fas fa-save me-2"></i>Guardar');

                    if (response.success) {
                        Swal.fire({
                            title: "¡Éxito!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(() => {
                            // Resetear formulario
                            $("#jerarquia-form")[0].reset();
                            $(".card-option").removeClass("option-selected");
                            $(".type-option").removeClass("selected");
                            window.selectedOption = null;
                            window.selectedType = null;
                            showSection(0);
                        });
                    } else {
                        Swal.fire("Error", response.message, "error");
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire("Error", "Error al enviar los datos: " + error, "error");
                    submitBtn.prop('disabled', false);
                    submitBtn.html('<i class="fas fa-save me-2"></i>Guardar');
                }
            });
        });

        // Inicializar
        actualizarConfirmacion();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
} else {
    header('location: login.php');
}