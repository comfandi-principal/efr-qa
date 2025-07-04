<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!-- SECCIÓN 4: Confirmación -->
<div class="dynamic-section" id="section-confirmacion">
    <h4 class="mb-4" style="color: #777;"><i class="fas fa-check-circle me-2"></i>&nbsp;Confirmación de Datos</h4>
    
    <!-- Formulario oculto para enviar datos si es necesario -->
    <form id="form-crear-cargo" style="display: none;" action="guardar_cargo.php" method="POST">
        <input type="hidden" name="nombre" id="hidden-nombre">
        <input type="hidden" name="tipo_cargo" id="hidden-tipo-cargo">
    </form>
    
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title text-secondary">Resumen del cargo creado</h5>
            <table class="table summary-table">
                <tbody id="resumen-cargo">
                    <!-- Aquí se mostrará el resumen -->
                </tbody>
            </table>
        </div>
    </div>
    <div class="form-check m-4" style="margin-top: 2em;">
        <input class="form-check-input" type="checkbox" id="confirmacion" required>
        <label class="form-check-label fw-light" for="confirmacion">
            Confirmo que los datos ingresados son correctos
        </label>
    </div>
    <div class="form-actions">
        <button type="button" class="btn btn-secondary btn-action" id="btn-prev-4">
            <i class="fas fa-arrow-left me-1"></i> Anterior
        </button>
        <button type="button" class="btn btn-success btn-action" id="btn-submit">
            <i class="fas fa-save me-1"></i> Guardar Cargo
        </button>
    </div>
</div>