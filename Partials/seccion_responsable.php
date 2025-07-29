<!-- SECCIÓN 3: Responsable -->
<div class="dynamic-section" id="section-responsable">
    <h4 class="mb-4" style="color: #777;"><i class="fas fa-user-check me-2"></i>Asignar Responsable</h4>
    
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción del Cargo</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Detalles de las responsabilidades..." required></textarea>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="prioridad" class="form-label">Prioridad</label>
                <select class="form-select" id="prioridad" name="prioridad" required>
                    <option value="alta">Alta</option>
                    <option value="media" selected>Media</option>
                    <option value="baja">Baja</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="tiempo" class="form-label">Tiempo Estimado</label>
                <select class="form-select" id="tiempo" name="tiempo" required>
                    <option value="1">1 día</option>
                    <option value="2">2 días</option>
                    <option value="3" selected>3 días</option>
                    <option value="5">5 días</option>
                    <option value="7">1 semana</option>
                </select>
            </div>
        </div>
    </div>
    <div class="form-actions">
        <button type="button" class="btn btn-secondary btn-action" id="btn-prev-3">
            <i class="fas fa-arrow-left me-1"></i> Anterior
        </button>
        <button type="button" class="btn btn-primary btn-action" id="btn-next-3">
            Siguiente <i class="fas fa-arrow-right ms-1"></i>
        </button>
    </div>
</div>