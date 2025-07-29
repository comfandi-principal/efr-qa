<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!-- SECCIÓN 2: Detalles del Cargo (Editar) -->
<div class="dynamic-section" id="section-detalles-editar">
    <h4 class="mb-4" style="color: #777;">
        <i class="fas fa-edit me-2"></i>&nbsp;Editar Cargos Existente
    </h4>
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Selecciona un cargo de la lista para editarlo o eliminarlo
    </div>
    <div id="dynamic-fields-editar">
        <div id="contenidoTablaEditar" class="mt-3"></div>
    </div>
    <div class="form-actions mt-4">
        <button type="button" class="btn btn-secondary btn-action" id="btn-prev-2-editar">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </button>
    </div>
</div>