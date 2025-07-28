// Función para cargar campos dinámicos en modo creación
function loadDynamicFieldsCrear() {
    const tipo = $("#tipo_cargo").val();
    let fieldsHTML = "";

    if (tipo === "direccion") {
        fieldsHTML = '<div id="contenidoTabla"></div>';
        $("#dynamic-fields-crear").html(fieldsHTML);
        currentTipo = tipo;
        currentPage = 1;
        cargarTabla(tipo, currentPage);
        
        $("#dynamic-fields-crear").append(`
            <div class="mt-5" style="margin-top:10px; margin-botton:10px;">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a crear un cargo correspondiente al área Dirección</span><br>
                <label class="form-label" style="margin-top:10px; margin-botton:10px; font-weight: normal;">Nombre del cargo a crear:</label>
                <input type="text" class="form-control" name="nombre_direccion" required>
            </div>
        `);
        return;
    } else if (tipo === "gerencia") {
        fieldsHTML = '<div id="contenidoTabla"></div>';
        $("#dynamic-fields-crear").html(fieldsHTML);
        currentTipo = tipo;
        currentPage = 1;
        cargarTabla(tipo, currentPage);
        
        $("#dynamic-fields-crear").append(`
            <div class="mt-5" style="margin-top:10px; margin-botton:10px;">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a crear un cargo correspondiente al área Gerencia</span><br>
                <label class="form-label" style="margin-top:10px; margin-botton:10px; font-weight: normal;">Nombre del cargo a crear:</label>
                <input type="text" class="form-control" name="nombre_gerencia" required>
            </div>
        `);
        return;
    } else if (tipo === "jefatura") {
        fieldsHTML = '<div id="contenidoTabla"></div>';
        $("#dynamic-fields-crear").html(fieldsHTML);
        currentTipo = tipo;
        currentPage = 1;
        cargarTabla(tipo, currentPage);
        
        $("#dynamic-fields-crear").append(`
            <div class="mt-5" style="margin-top:10px; margin-botton:10px;">
                <span class="text-info">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a crear un cargo correspondiente al área Jefatura</span><br>
                <label class="form-label" style="margin-top:10px; margin-botton:10px; font-weight: normal;">Nombre del cargo a crear:</label>
                <input type="text" class="form-control" name="nombre_jefatura" required>
            </div>
        `);
        return;
    } else if (tipo === "coordinacion") {
        fieldsHTML = '<div id="contenidoTabla"></div>';
        $("#dynamic-fields-crear").html(fieldsHTML);
        currentTipo = tipo;
        currentPage = 1;
        cargarTabla(tipo, currentPage);
        
        $("#dynamic-fields-crear").append(`
            <div class="mt-5" style="margin-top:10px; margin-botton:10px;">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a crear un cargo correspondiente al área Coordinación</span><br>
                <label class="form-label" style="margin-top:10px; margin-botton:10px; font-weight: normal;">Nombre del cargo a crear:</label>
                <input type="text" class="form-control" name="nombre_coordinacion" required>
            </div>
        `);
        return;
    }

    $("#dynamic-fields-crear").html(fieldsHTML);
}

// Avanzar a la sección 3
$("#btn-next-2-crear").click(function () {
    // Validar campos
    let isValid = true;
    $("#dynamic-fields-crear :input[required]").each(function () {
        if ($(this).val() === "") {
            isValid = false;
            return false;
        }
    });

    if (!isValid) {
        Swal.fire("Error", "Por favor complete todos los campos", "error");
        return;
    }

    // Guardar el nombre del cargo antes de avanzar
    const tipo = $("#tipo_cargo").val();
    const container = "#dynamic-fields-crear";
    
    if (tipo === "direccion") {
        window.nombreCargo = $(`${container} [name="nombre_direccion"]`).val();
    } else if (tipo === "gerencia") {
        window.nombreCargo = $(`${container} [name="nombre_gerencia"]`).val();
    } else if (tipo === "jefatura") {
        window.nombreCargo = $(`${container} [name="nombre_jefatura"]`).val();
    } else if (tipo === "coordinacion") {
        window.nombreCargo = $(`${container} [name="nombre_coordinacion"]`).val();
    }
    
    window.tipoCargo = tipo; // Guardar tipo para verificación
    
    showSection(4);
    loadSummary();
});

// Retroceder a la sección 1
$("#btn-prev-2-crear").click(function () {
    showSection(1);
});

// Variables globales para paginación
let currentPage = 1;
const recordsPerPage = 30; // Registros por página
let currentTipo = "";
let totalPaginas = 0;

function cargarTabla(tipo, pagina = 1, modo = 'crear') {
    currentTipo = tipo;
    currentPage = pagina;
    
    const contenedor = document.getElementById("contenidoTabla");
    contenedor.innerHTML = `<div class="text-center mt-3"><div class="spinner-border" role="status"></div></div>`;

    fetch("Helpers/obtenerDatosJerarquiaPadre.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `tipo=${tipo}&pagina=${pagina}&por_pagina=${recordsPerPage}&modo=${modo}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) throw new Error(data.error);

        const registros = data.datos;
        const paginacion = data.paginacion;
        totalPaginas = paginacion.totalPaginas;

        let tablaHTML = `
            <label class="form-label text-info" style="font-weight: normal;">Registros para ${tipo.charAt(0).toUpperCase() + tipo.slice(1)}:</label>
            <div class="table-responsive mb-3">
                <table class="table table-striped preview-table">
                    <thead>
                        <tr>
                            <th style="width:30%"></th>
                            <th>Cargo</th>
                            <th>Jerarquía</th>
                            ${modo === 'editar' ? '<th>Acciones</th>' : ''}
                            <th style="width:20%"></th>
                        </tr>
                    </thead>
                    <tbody>`;

        if (registros.length > 0) {
            registros.forEach(row => {
            tablaHTML += `
                <tr>
                    <td style="width:30%"></td>
                    <td>${row.descripcion || ''}</td>
                    <td>${row.detalle || ''}</td>
                    ${modo === 'editar' ? `
                    <td>
                        <button class="btn btn-sm btn-warning me-2" onclick="editarCargo(${row.idc})">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="eliminarCargo(${row.idc})">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </td>` : ''}
                    <td style="width:20%"></td>
                </tr>`;
        });
        } else {
            const colspan = modo === 'editar' ? 3 : 2;
            tablaHTML += `<tr><td colspan="${colspan}">No se encontraron registros</td></tr>`;
        }

        tablaHTML += `</tbody></table></div>`;
        tablaHTML += generarControlesPaginacion(paginacion);
        contenedor.innerHTML = tablaHTML;

        // Agregar eventos de paginación
        document.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const pagina = parseInt(this.dataset.pagina);
                if (!isNaN(pagina)) cargarTabla(currentTipo, pagina, modo);
            });
        });
    })
    .catch(error => {
        contenedor.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
    });
}

function generarControlesPaginacion(paginacion) {
    let html = `<nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">`;

    // Botón Anterior
    if (paginacion.paginaActual > 1) {
        html += `<li class="page-item">
            <a class="page-link" href="#" data-pagina="${paginacion.paginaActual - 1}" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>`;
    } else {
        html += `<li class="page-item disabled">
            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">&laquo;</a>
        </li>`;
    }

    // Números de página
    const inicio = Math.max(1, paginacion.paginaActual - 2);
    const fin = Math.min(paginacion.totalPaginas, paginacion.paginaActual + 2);

    for (let i = inicio; i <= fin; i++) {
        if (i === paginacion.paginaActual) {
            html += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
        } else {
            html += `<li class="page-item"><a class="page-link" href="#" data-pagina="${i}">${i}</a></li>`;
        }
    }

    // Botón Siguiente
    if (paginacion.paginaActual < paginacion.totalPaginas) {
        html += `<li class="page-item">
            <a class="page-link" href="#" data-pagina="${paginacion.paginaActual + 1}" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>`;
    } else {
        html += `<li class="page-item disabled">
            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">&raquo;</a>
        </li>`;
    }

    html += `</ul></nav>`;
    
    // Información de paginación
    const inicioRegistro = ((paginacion.paginaActual - 1) * paginacion.porPagina) + 1;
    const finRegistro = Math.min(paginacion.paginaActual * paginacion.porPagina, paginacion.totalRegistros);
    
    html += `<div class="text-center mt-2 text-muted mb-3">
        Mostrando ${inicioRegistro} a ${finRegistro} de ${paginacion.totalRegistros} registros
    </div>`;
    
    return html;
}