<!-- SECCIÓN 1: Tipo de Cargo -->
<div class="dynamic-section" id="section-tipo">
    <h4 class="mb-4" style="color: #777;"><i class="fas fa-user-tie me-2" ></i>&nbsp;Seleccione Jerarquía</h4>
    <div class="row">
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card card-option text-center p-3" data-value="direccion">
                <i class="fas fa-building text-primary"></i>
                <h5>Dirección</h5>
                <p class="small text-muted">Nivel estratégico superior</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card card-option text-center p-3" data-value="gerencia">
                <i class="fas fa-chart-line text-success"></i>
                <h5>Gerencia</h5>
                <p class="small text-muted">Nivel táctico directivo</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card card-option text-center p-3" data-value="jefatura">
                <i class="fas fa-user-friends text-info"></i>
                <h5>Jefatura</h5>
                <p class="small text-muted">Nivel operativo superior</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card card-option text-center p-3" data-value="coordinacion">
                <i class="fas fa-tasks text-warning"></i>
                <h5>Coordinación</h5>
                <p class="small text-muted">Nivel operativo de supervisión</p>
            </div>
        </div>
    </div>
    <input type="hidden" name="tipo_cargo" id="tipo_cargo" value="">
    <div class="form-actions">
        <button type="button" class="btn btn-secondary btn-action" id="btn-prev-1">
            <i class="fas fa-arrow-left me-1"></i> Anterior
        </button>
        <button type="button" class="btn btn-primary btn-action" id="btn-next-1">
            Siguiente <i class="fas fa-arrow-right ms-1"></i>
        </button>
    </div>
</div>