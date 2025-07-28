<!-- SECCIÓN 0: Selección de acción -->
<div class="dynamic-section active-section" id="section-accion">
    <h4 class="mb-4" style="color: #777;"><i class="fas fa-tasks me-2"></i>&nbsp;Seleccione una acción</h4>
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card card-option text-center p-3" data-value="crear">
                <i class="fas fa-plus-circle text-primary"></i>
                <h5>Crear Nuevo Cargo</h5>
                <p class="small text-muted">Defina un nuevo cargo en la estructura organizacional</p>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card card-option text-center p-3" data-value="editar">
                <i class="fas fa-edit text-success"></i>
                <h5>Editar Cargo Existente</h5>
                <p class="small text-muted">Modifique un cargo existente en la estructura</p>
            </div>
        </div>
    </div>
    <input type="hidden" name="tipo_accion" id="tipo_accion" value="">
    <div class="form-actions">
        <button type="button" class="btn btn-primary btn-action" id="btn-next-0">
            Siguiente <i class="fas fa-arrow-right ms-1"></i>
        </button>
    </div>
</div>