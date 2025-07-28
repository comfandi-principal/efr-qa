// Función para cargar campos dinámicos en modo creación
function loadDynamicFieldsCrear() {
    const tipo = $("#tipo_cargo").val();
    let fieldsHTML = "";

    if (tipo === "direccion") {
        /* fieldsHTML = `
            <div class="mb-3">
                <label class="form-label">Nombre de la Dirección</label>
                <input type="text" class="form-control" name="nombre_direccion" placeholder="Ej: Dirección de Tecnología" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Área de Responsabilidad</label>
                <input type="text" class="form-control" name="area_responsabilidad" placeholder="Ej: Desarrollo de Software" required>
            </div>
        `; */
        fieldsHTML = `
            <div class="mb-3">
                <label class="form-label">Nombre de la Dirección</label>
                <input type="text" class="form-control" name="nombre_direccion" placeholder="Ej: Dirección de Tecnología" required>
            </div>
            <div class="mb-3">
        <label for="responsable" class="form-label">Seleccione un responsable</label>
        <select class="form-select" id="responsable" name="responsable" required>
            <option value="">Seleccione un responsable</option>
            <option value="nahco">Nahco</option>
            <option value="conorganma">Conorganma</option>
            <option value="backlog">Backlog</option>
            <option value="sprints">Sprints</option>
        </select>
    </div>
        `;
    } else if (tipo === "gerencia") {
        /* fieldsHTML = `
            <div class="mb-3">
                <label class="form-label">Nombre de la Gerencia</label>
                <input type="text" class="form-control" name="nombre_gerencia" placeholder="Ej: Gerencia de Proyectos" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Dirección Asociada</label>
                <select class="form-select" name="direccion_asociada" required>
                    <option value="">Seleccione una dirección</option>
                    <option value="1">Dirección de Tecnología</option>
                    <option value="2">Dirección de Operaciones</option>
                    <option value="3">Dirección Financiera</option>
                </select>
            </div>
        `; */
        fieldsHTML = `
            <div class="mb-3">
                <label class="form-label">Nombre de la Gerencia</label>
                <input type="text" class="form-control" name="nombre_gerencia" placeholder="Ej: Gerencia de Proyectos" required>
            </div>
            <div class="mb-3">
        <label for="responsable" class="form-label">Seleccione un responsable</label>
        <select class="form-select" id="responsable" name="responsable" required>
            <option value="">Seleccione un responsable</option>
            <option value="nahco">Nahco</option>
            <option value="conorganma">Conorganma</option>
            <option value="backlog">Backlog</option>
            <option value="sprints">Sprints</option>
        </select>
    </div>`;
    } else if (tipo === "jefatura") {
        /* fieldsHTML = `
            <div class="mb-3">
                <label class="form-label">Nombre de la Jefatura</label>
                <input type="text" class="form-control" name="nombre_jefatura" placeholder="Ej: Jefatura de Desarrollo" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gerencia Asociada</label>
                <select class="form-select" name="gerencia_asociada" required>
                    <option value="">Seleccione una gerencia</option>
                    <option value="1">Gerencia de Proyectos</option>
                    <option value="2">Gerencia de Operaciones</option>
                    <option value="3">Gerencia de Calidad</option>
                </select>
            </div>
        `; */
        fieldsHTML = `
            <div class="mb-3">
                <label class="form-label">Nombre de la Jefatura</label>
                <input type="text" class="form-control" name="nombre_jefatura" placeholder="Ej: Jefatura de Desarrollo" required>
            </div>
            <div class="mb-3">
        <label for="responsable" class="form-label">Seleccione un responsable</label>
        <select class="form-select" id="responsable" name="responsable" required>
            <option value="">Seleccione un responsable</option>
            <option value="nahco">Nahco</option>
            <option value="conorganma">Conorganma</option>
            <option value="backlog">Backlog</option>
            <option value="sprints">Sprints</option>
        </select>
    </div>`;
    } else if (tipo === "coordinacion") {
        /* fieldsHTML = `
            <div class="mb-3">
                <label class="form-label">Nombre de la Coordinación</label>
                <input type="text" class="form-control" name="nombre_coordinacion" placeholder="Ej: Coordinación de QA" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jefatura Asociada</label>
                <select class="form-select" name="jefatura_asociada" required>
                    <option value="">Seleccione una jefatura</option>
                    <option value="1">Jefatura de Desarrollo</option>
                    <option value="2">Jefatura de Infraestructura</option>
                    <option value="3">Jefatura de Soporte</option>
                </select>
            </div>
        `; */
        fieldsHTML = `
            <div class="mb-3">
                <label class="form-label">Nombre de la Coordinación</label>
                <input type="text" class="form-control" name="nombre_coordinacion" placeholder="Ej: Coordinación de QA" required>
            </div>
            <div class="mb-3">
        <label for="responsable" class="form-label">Seleccione un responsable</label>
        <select class="form-select" id="responsable" name="responsable" required>
            <option value="">Seleccione un responsable</option>
            <option value="nahco">Nahco</option>
            <option value="conorganma">Conorganma</option>
            <option value="backlog">Backlog</option>
            <option value="sprints">Sprints</option>
        </select>
    </div>
        `;
    }

    $("#dynamic-fields-crear").html(fieldsHTML);
}

// Avanzar a la sección 3
$("#btn-next-2-crear").click(function() {
    // Validar campos
    let isValid = true;
    $('#dynamic-fields-crear :input[required]').each(function() {
        if ($(this).val() === '') {
            isValid = false;
            return false;
        }
    });
    
    if (!isValid) {
        Swal.fire('Error', 'Por favor complete todos los campos', 'error');
        return;
    }
    
    showSection(3);
});

// Retroceder a la sección 1
$("#btn-prev-2-crear").click(function() {
    showSection(1);
});