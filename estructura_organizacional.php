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

    <!doctype html>
    <html lang="es">

    <head>
        <meta charset="utf-8" />
        <link rel="icon" type="image/png" href="assets/img/logoefr.png">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <title>Somos EFR | Gestión de Cargos</title>
        <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
        <meta name="viewport" content="width=device-width" />
        <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>
        <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
        <!-- CSS Files -->
        <script src="assets/js/alertasswee.js"></script>
        <link href="assets/css/main.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --primary-color: #2c3e50;
                --secondary-color: #3498db;
                --accent-color: #21a6f3ff;
                --light-color: #ecf0f1;
                --dark-color: #34495e;
            }

            body {
                font-family: 'Outfit', sans-serif;
                background-color: #f8f9fa;
                color: #333;
            }

            .wizard-card {
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                overflow: hidden;
            }

            .card-header {
                background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
                padding: 20px 30px;
                border-bottom: none;
            }

            .card-title {
                font-weight: 700;
                font-size: 1.8rem;
                text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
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
            }

            .btn-previous {
                background-color: #95a5a6;
                color: white;
            }

            .btn-next {
                background-color: var(--secondary-color);
                color: white;
            }

            .btn-previous:hover {
                background-color: #7f8c8d;
                transform: translateY(-2px);
            }

            .btn-next:hover {
                background-color: #2980b9;
                transform: translateY(-2px);
            }

            .btn-submit {
                background-color: var(--accent-color);
                color: white;
                width: 100%;
                padding: 12px;
                font-size: 1.1rem;
            }

            .btn-submit:hover {
                background-color: #16a085;
                transform: translateY(-2px);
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
            }

            .card-option:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            }

            .card-option.option-selected {
                border-color: var(--accent-color);
                background-color: rgba(26, 188, 156, 0.05);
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
            }

            .confirmation-item {
                padding: 15px 0;
                border-bottom: 1px solid #eee;
            }

            .confirmation-item:last-child {
                border-bottom: none;
            }

            .confirmation-label {
                font-weight: 600;
                color: var(--dark-color);
                width: 180px;
                display: inline-block;
            }

            .confirmation-value {
                color: var(--primary-color);
            }

            .form-check-input:checked {
                background-color: var(--accent-color);
                border-color: var(--accent-color);
            }

            .form-check-label {
                margin-left: 10px;
                color: var(--dark-color);
            }

            .jera-container {
                display: flex;
                flex-wrap: wrap;
                gap: 15px;
                margin-bottom: 20px;
            }

            .jera-item {
                flex: 1;
                min-width: 200px;
            }

            .required-star {
                color: #e74c3c;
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
                                    <h3 class="card-title text-center" style="color: white;"><i class="fas fa-users-cog me-2"></i>&nbsp;Gestión de Jerarquías</h3>
                                </div>
                                <div class="card-body">
                                    <div class="step-indicator">
                                        <div class="step active" id="step0">
                                            <div class="step-number">1</div>
                                            <span class="step-label">Acción</span>
                                        </div>
                                        <div class="step" id="step1">
                                            <div class="step-number">2</div>
                                            <span class="step-label">Detalles</span>
                                        </div>
                                        <div class="step" id="step2">
                                            <div class="step-number">3</div>
                                            <span class="step-label">Confirmación</span>
                                        </div>
                                    </div>

                                    <form id="cargo-form">
                                        <!-- Sección Acción -->
                                        <div id="section-accion" class="dynamic-section">
                                            <h5 class="section-title">Seleccione una Acción</h5>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="card-option" data-option="crear">
                                                        <i class="fas fa-plus-circle"></i>
                                                        <h5 class="option-title">Crear Nueva Coordinación</h5>
                                                        <p class="option-description">Registrar una nueva coordinación en la estructura organizacional</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="card-option" data-option="editar">
                                                        <i class="fas fa-edit"></i>
                                                        <h5 class="option-title">Editar Coordinación Existente</h5>
                                                        <p class="option-description">Modificar una coordinación existente en la estructura organizacional</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="navigation-buttons">
                                                <div></div> <!-- Espacio vacío para alinear el botón a la derecha -->
                                                <button type="button" class="btn btn-next" onclick="showSection(1)">Siguiente</button>
                                            </div>
                                        </div>

                                        <!-- Sección Detalles (Crear) -->
                                        <div id="section-detalles-crear" class="dynamic-section" style="display: none;">
                                            <h5 class="section-title">Detalles de la Nueva Coordinación</h5>

                                            <div class="hierarchy-container">
                                                <div class="hierarchy-item">
                                                    <div class="form-group">
                                                        <label for="direccion_crear">Dirección <span class="required-star">*</span></label>
                                                        <select class="form-control" id="direccion_crear" name="direccion_crear" required>
                                                            <option value="">Seleccione una dirección</option>
                                                            <?php while ($row = $resultdir->fetch_assoc()): ?>
                                                                <option value="<?= $row['idj'] ?>"><?= $row['direccion'] ?></option>
                                                            <?php endwhile; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="hierarchy-item">
                                                    <div class="form-group">
                                                        <label for="gerencia_crear">Gerencia</label>
                                                        <select class="form-control" id="gerencia_crear" name="gerencia_crear">
                                                            <option value="">Seleccione una gerencia</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="hierarchy-item">
                                                    <div class="form-group">
                                                        <label for="jefatura_crear">Jefatura</label>
                                                        <select class="form-control" id="jefatura_crear" name="jefatura_crear">
                                                            <option value="">Seleccione una jefatura</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="coordinacion_crear">Nombre de la Coordinación <span class="required-star">*</span></label>
                                                <input type="text" class="form-control" id="coordinacion_crear" name="coordinacion_crear" placeholder="Ingrese el nombre de la coordinación" required>
                                            </div>

                                            <div class="navigation-buttons">
                                                <button type="button" class="btn btn-previous" onclick="showSection(0)">Anterior</button>
                                                <button type="button" class="btn btn-next" onclick="showSection(2)">Siguiente</button>
                                            </div>
                                        </div>

                                        <!-- Sección Confirmación -->
                                        <div id="section-confirmacion" class="dynamic-section" style="display: none;">
                                            <h5 class="section-title">Confirmación de Datos</h5>

                                            <div class="confirmation-box">
                                                <div class="confirmation-item">
                                                    <span class="confirmation-label">Acción:</span>
                                                    <span class="confirmation-value" id="conf-accion">Crear Nueva Coordinación</span>
                                                </div>
                                                <div class="confirmation-item">
                                                    <span class="confirmation-label">Ubicación:</span>
                                                    <span class="confirmation-value" id="conf-ubicacion">Dirección Ejecutiva → Gerencia de Proyectos → Jefatura de Desarrollo</span>
                                                </div>
                                                <div class="confirmation-item">
                                                    <span class="confirmation-label">Coordinación:</span>
                                                    <span class="confirmation-value" id="conf-coordinacion">Coordinación de Desarrollo Web</span>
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
                                                <button type="button" class="btn btn-previous" onclick="showSection(1)">Anterior</button>
                                                <button type="submit" class="btn btn-submit">Guardar Coordinación</button>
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
            window.totalSections = 3;
            window.modoEdicion = false;
            window.selectedOption = null;

            // Inicializar todas las secciones como ocultas
            $('.dynamic-section').hide();

            // Mostrar sección inicial
            $('#section-accion').show();

            // Función para mostrar secciones
            window.showSection = function(sectionNumber) {
                // Validar que se haya seleccionado una opción en la sección de acción
                if (sectionNumber > 0 && !window.selectedOption) {
                    Swal.fire('Seleccione una acción', 'Por favor seleccione si desea crear o editar una coordinación', 'warning');
                    return;
                }

                window.currentSection = sectionNumber;

                // Ocultar todas las secciones
                $('.dynamic-section').hide();

                // Mostrar la sección actual según el modo
                if (sectionNumber === 1) {
                    if (window.modoEdicion) {
                        // Implementar lógica de edición si es necesario
                        $('#section-detalles-crear').show();
                    } else {
                        $('#section-detalles-crear').show();
                    }
                } else {
                    $(`#section-${getSectionName(sectionNumber)}`).show();
                }

                // Actualizar indicadores de paso
                $('.step').removeClass('active');
                $(`#step${sectionNumber}`).addClass('active');

                // Actualizar confirmación si estamos en la última sección
                if (sectionNumber === 2) {
                    actualizarConfirmacion();
                }
            }

            function getSectionName(sectionNumber) {
                const names = {
                    0: 'accion',
                    1: 'detalles-crear',
                    2: 'confirmacion'
                };
                return names[sectionNumber];
            }

            // Selección de opción (Crear/Editar)
            $('.card-option').click(function() {
                $('.card-option').removeClass('option-selected');
                $(this).addClass('option-selected');
                window.selectedOption = $(this).data('option');
                window.modoEdicion = (window.selectedOption === 'editar');

                // Actualizar texto de confirmación según selección
                if (window.modoEdicion) {
                    $('#conf-accion').text('Editar Coordinación Existente');
                    $('.btn-submit').text('Actualizar Coordinación');
                } else {
                    $('#conf-accion').text('Crear Nueva Coordinación');
                    $('.btn-submit').text('Guardar Coordinación');
                }
            });

            // Carga jerárquica de selects
            // Carga jerárquica de selects
            $('#direccion_crear').change(function() {
                const direccionId = $(this).val();
                const $gerencia = $('#gerencia_crear');
                const $jefatura = $('#jefatura_crear');

                // Resetear selects dependientes
                $gerencia.html('<option value="">Seleccione una gerencia</option>');
                $jefatura.html('<option value="">Seleccione una jefatura</option>');

                if (!direccionId) return;

                // Cargar gerencias según dirección seleccionada
                $.post("gerenciadd.php", {
                    idj: direccionId
                }, function(data) {
                    $("#gerencia_crear").html(data);
                });
            });

            $('#gerencia_crear').change(function() {
                const gerenciaId = $(this).val();
                const $jefatura = $('#jefatura_crear');

                // Resetear selects dependientes
                $jefatura.html('<option value="">Seleccione una jefatura</option>');

                if (!gerenciaId) return;

                // Cargar jefaturas según gerencia seleccionada
                $.post("jefaturadd.php", {
                    idj: gerenciaId
                }, function(data) {
                    $("#jefatura_crear").html(data);
                });
            });

            // Actualizar datos en la sección de confirmación
            function actualizarConfirmacion() {
                const direccion = $('#direccion_crear option:selected').text();
                const gerencia = $('#gerencia_crear option:selected').text();
                const jefatura = $('#jefatura_crear option:selected').text();
                const coordinacion = $('#coordinacion_crear').val();

                let ubicacion = direccion;
                if (gerencia) ubicacion += ' → ' + gerencia;
                if (jefatura) ubicacion += ' → ' + jefatura;

                $('#conf-ubicacion').text(ubicacion || 'Sin ubicación definida');
                $('#conf-coordinacion').text(coordinacion || 'Sin nombre de coordinación');
            }

            // Evento para actualizar confirmación al cambiar datos
            $('select, input').change(function() {
                actualizarConfirmacion();
            });

            $('input').keyup(function() {
                actualizarConfirmacion();
            });

            // Envío del formulario
            $("#cargo-form").submit(function(e) {
                e.preventDefault();

                if (!$("#confirmacion").prop("checked")) {
                    Swal.fire("Error", "Debe confirmar que los datos son correctos", "error");
                    return;
                }

                // Recoger datos del formulario
                const formData = {
                    accion: window.selectedOption,
                    direccion: $("#direccion_crear").val(),
                    gerencia: $("#gerencia_crear").val(),
                    jefatura: $("#jefatura_crear").val(),
                    coordinacion: $("#coordinacion_crear").val()
                };

                // Mostrar loader mientras se procesa
                Swal.fire({
        title: 'Procesando',
        text: 'Guardando coordinación...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

                // Enviar datos por AJAX
                $.ajax({
        type: "POST",
        url: "testForm.php", // Archivo que procesará los datos
        data: formData,
        dataType: "json",
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire({
                    title: "¡Éxito!",
                    text: response.message,
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then(() => {
                    // Resetear formulario
                    $("#cargo-form")[0].reset();
                    $(".card-option").removeClass("option-selected");
                    window.selectedOption = null;
                    showSection(0);
                });
            } else {
                Swal.fire("Error", response.message, "error");
            }
        },
        error: function(xhr, status, error) {
            Swal.fire("Error", "Error al enviar los datos: " + error, "error");
            console.error("Error en AJAX:", status, error);
        }
    });

                // Mostrar mensaje de éxito
                Swal.fire({
                    title: "¡Éxito!",
                    text: window.modoEdicion ?
                        "La coordinación ha sido actualizada correctamente." : "La coordinación ha sido creada correctamente.",
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then(() => {
                    // Resetear formulario y volver al inicio
                    $("#cargo-form")[0].reset();
                    $(".card-option").removeClass("option-selected");
                    window.selectedOption = null;
                    showSection(0);
                });
            });



            // Inicializar datos de confirmación
            actualizarConfirmacion();
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
<?php
} else {
    header('location: login.php');
}
?>