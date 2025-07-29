// Función para cargar campos dinámicos en modo creación
function loadDynamicFieldsCrear() {
    const tipo = $("#tipo_cargo").val();
    let fieldsHTML = "";

    if (tipo === "direccion") {
        fieldsHTML = `
            <div class="mt-3">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a crear un cargo correspondiente al área Dirección</span><br>
                <label class="form-label" style="margin-top:10px; margin-botton:10px; font-weight: normal;">Nombre del cargo a crear:</label>
                <input type="text" class="form-control" name="nombre_direccion" required>
            </div>
        `;
    } else if (tipo === "gerencia") {
        fieldsHTML = `
            <div id="contenidoTabla"></div>
            <div class="mt-3">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a crear un cargo correspondiente al área Gerencia</span><br>
                <label class="form-label">Dirección a la que pertenece:</label>
                <select class="form-control" name="direccion_gerencia" id="direccion_gerencia" required></select>
                <label class="form-label mt-3">Nombre del cargo a crear:</label>
                <input type="text" class="form-control" name="nombre_gerencia" required>
            </div>
        `;
    } else if (tipo === "jefatura") {
        fieldsHTML = `
            <div id="contenidoTabla"></div>
            <div class="mt-3">
                <span class="text-info">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a crear un cargo correspondiente al área Jefatura</span><br>
                <label class="form-label">Dirección a la que pertenece:</label>
                <select class="form-control" name="direccion_jefatura" id="direccion_jefatura" required></select>
                <label class="form-label mt-3">Gerencia a la que pertenece:</label>
                <select class="form-control" name="gerencia_jefatura" id="gerencia_jefatura" required></select>
                <label class="form-label mt-3">Nombre del cargo a crear:</label>
                <input type="text" class="form-control" name="nombre_jefatura" required>
            </div>
        `;
    } else if (tipo === "coordinacion") {
        fieldsHTML = `
            <div id="contenidoTabla"></div>
            <div class="mt-3">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a crear un cargo correspondiente al área Coordinación</span><br>
                <label class="form-label">Dirección a la que pertenece:</label>
                <select class="form-control" name="direccion_coordinacion" id="direccion_coordinacion" required></select>
                <label class="form-label mt-3">Gerencia a la que pertenece:</label>
                <select class="form-control" name="gerencia_coordinacion" id="gerencia_coordinacion" required></select>
                <label class="form-label mt-3">Jefatura a la que pertenece:</label>
                <select class="form-control" name="jefatura_coordinacion" id="jefatura_coordinacion" required></select>
                <label class="form-label mt-3">Nombre del cargo a crear:</label>
                <input type="text" class="form-control" name="nombre_coordinacion" required>
            </div>
        `;
    }

    $("#dynamic-fields-crear").html(fieldsHTML);
}

// Cargar selectores según el tipo
    if (tipo === "gerencia") {
        cargarDirecciones("direccion_gerencia");
    } else if (tipo === "jefatura") {
        cargarDirecciones("direccion_jefatura");
        $("#direccion_jefatura").change(function() {
            const idDireccion = $(this).val();
            cargarGerencias("gerencia_jefatura", idDireccion);
        });
    } else if (tipo === "coordinacion") {
        cargarDirecciones("direccion_coordinacion");
        $("#direccion_coordinacion").change(function() {
            const idDireccion = $(this).val();
            cargarGerencias("gerencia_coordinacion", idDireccion);
        });
        $("#gerencia_coordinacion").change(function() {
            const idGerencia = $(this).val();
            cargarJefaturas("jefatura_coordinacion", idGerencia);
        });
    }


// Funciones para cargar selectores jerárquicos
function cargarDirecciones(selectorId) {
    fetch("Helpers/obtenerJerarquias.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: "tipo=direccion"
    })
    .then(response => response.json())
    .then(data => {
        let options = '<option value="">Seleccione Dirección</option>';
        data.forEach(item => {
            options += `<option value="${item.idj}">${item.descripcion}</option>`;
        });
        $(`#${selectorId}`).html(options);
    });
}

function cargarGerencias(selectorId, idDireccion) {
    fetch("Helpers/obtenerJerarquias.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `tipo=gerencia&referencia=${idDireccion}`
    })
    .then(response => response.json())
    .then(data => {
        let options = '<option value="">Seleccione Gerencia</option>';
        data.forEach(item => {
            options += `<option value="${item.idj}">${item.descripcion}</option>`;
        });
        $(`#${selectorId}`).html(options);
    });
}

function cargarJefaturas(selectorId, idGerencia) {
    fetch("Helpers/obtenerJerarquias.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `tipo=jefatura&referencia=${idGerencia}`
    })
    .then(response => response.json())
    .then(data => {
        let options = '<option value="">Seleccione Jefatura</option>';
        data.forEach(item => {
            options += `<option value="${item.idj}">${item.descripcion}</option>`;
        });
        $(`#${selectorId}`).html(options);
    });
}