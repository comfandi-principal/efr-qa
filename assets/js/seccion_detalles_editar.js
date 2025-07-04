// Variables globales para paginación (modo edición)
let currentPageEditar = 1;
const recordsPerPageEditar = 30;
let currentTipoEditar = "";
let totalPaginasEditar = 0;

// Función para cargar campos dinámicos en modo edición
function loadDynamicFieldsEditar() {
    const tipo = $("#tipo_cargo").val();
    let fieldsHTML = "";

    if (tipo === "direccion" || tipo === "gerencia" || tipo === "jefatura" || tipo === "coordinacion") {
        fieldsHTML = '<div id="contenidoTablaEditar"></div>';
        $("#dynamic-fields-editar").html(fieldsHTML);
        currentTipoEditar = tipo;
        currentPageEditar = 1;
        cargarTablaEditar(tipo, currentPageEditar);
    } else {
        $("#dynamic-fields-editar").html('<div class="alert alert-warning">Seleccione un tipo válido de cargo</div>');
    }
}

// Función para cargar tabla en modo edición
function cargarTablaEditar(tipo, pagina = 1) {
    currentTipoEditar = tipo;
    currentPageEditar = pagina;
    
    const contenedor = document.getElementById("contenidoTablaEditar");
    contenedor.innerHTML = `<div class="text-center mt-3"><div class="spinner-border" role="status"></div></div>`;

    fetch("Helpers/obtenerDatosJerarquiaPadre.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `tipo=${tipo}&pagina=${pagina}&por_pagina=${recordsPerPageEditar}&modo=editar`
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) throw new Error(data.error);

        const registros = data.datos;
        const paginacion = data.paginacion;
        totalPaginasEditar = paginacion.totalPaginas;

        let tablaHTML = `
            <label class="form-label text-info" style="font-weight: normal;">Registros para ${tipo.charAt(0).toUpperCase() + tipo.slice(1)}:</label>
            <div class="table-responsive mb-3">
                <table class="table table-striped preview-table">
                    <thead>
                        <tr>
                            <th style="width:30%"></th>
                            <th>Cargo</th>
                            <th>Jerarquía</th>
                            <th>Acciones</th>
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
                        <td>
                            <button class="btn btn-sm btn-warning me-2" onclick="editarCargo(${row.idc})">
                                <i class="fas fa-edit"></i> Editar
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarCargo(${row.idc})">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </td>
                        <td style="width:20%"></td>
                    </tr>`;
            });
        } else {
            tablaHTML += `<tr><td colspan="3">No se encontraron registros</td></tr>`;
        }

        tablaHTML += `</tbody></table></div>`;
        tablaHTML += generarControlesPaginacionEditar(paginacion);
        contenedor.innerHTML = tablaHTML;

        // Agregar eventos de paginación
        document.querySelectorAll('.page-link-editar').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const pagina = parseInt(this.dataset.pagina);
                if (!isNaN(pagina)) cargarTablaEditar(currentTipoEditar, pagina);
            });
        });
    })
    .catch(error => {
        contenedor.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
    });
}

function generarControlesPaginacionEditar(paginacion) {
    let html = `<nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">`;

    // Botón Anterior
    if (paginacion.paginaActual > 1) {
        html += `<li class="page-item">
            <a class="page-link-editar page-link" href="#" data-pagina="${paginacion.paginaActual - 1}" aria-label="Previous">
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
            html += `<li class="page-item"><a class="page-link-editar page-link" href="#" data-pagina="${i}">${i}</a></li>`;
        }
    }
    // Botón Siguiente
    if (paginacion.paginaActual < paginacion.totalPaginas) {
        html += `<li class="page-item">
            <a class="page-link-editar page-link" href="#" data-pagina="${paginacion.paginaActual + 1}" aria-label="Next">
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

// Retroceder a la sección 1
/* $("#btn-prev-2-editar").click(function () {
    showSection(1);
}); */

// Función para abrir modal de edición
function editarCargo(id) {
    fetch('Helpers/obtenerDatosJerarquiaPadre.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `accion=obtener_por_id&id=${id}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            Swal.fire("Error", data.error, "error");
            return;
        }
        
        Swal.fire({
            title: 'Editar Cargo',
            html: `
                <input 
                    id="swal-input" 
                    class="swal2-input" 
                    value="${data.descripcion}"
                    placeholder="Nombre del cargo"
                    required
                >
            `,
            focusConfirm: false,
            preConfirm: () => {
                return {
                    nombre: document.getElementById('swal-input').value
                }
            },
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            cancelButtonText: 'Cancelar',
            didOpen: () => {
                document.getElementById('swal-input').focus();
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                const nuevoNombre = result.value.nombre.trim();
                if (!nuevoNombre) {
                    Swal.fire("Error", "El nombre no puede estar vacío", "error");
                    return;
                }
                
                // Guardar cambios
                fetch('Helpers/obtenerDatosJerarquiaPadre.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `accion=actualizar&id=${id}&nombre=${encodeURIComponent(nuevoNombre)}`
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        Swal.fire("Éxito", "Cargo actualizado correctamente", "success");
                        cargarTablaEditar(currentTipoEditar, currentPageEditar);
                    } else {
                        Swal.fire("Error", result.error || "Error al actualizar", "error");
                    }
                })
                .catch(error => {
                    Swal.fire("Error", "Error en la conexión: " + error.message, "error");
                });
            }
        });
    })
    .catch(error => {
        Swal.fire("Error", "Error al obtener datos: " + error.message, "error");
    });
}

// Guardar cambios en la edición
/* $("#btn-guardar-edicion").click(function() {
    const id = $("#edit_id").val();
    const nuevoNombre = $("#edit_nombre").val().trim();
    
    if (!nuevoNombre) {
        Swal.fire("Error", "Por favor ingrese un nombre válido", "error");
        return;
    }
    
    fetch('Helpers/obtenerDatosJerarquiaPadre.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `accion=actualizar&id=${id}&nombre=${encodeURIComponent(nuevoNombre)}`
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            Swal.fire("Éxito", "Cargo actualizado correctamente", "success");
            $('#modalEditarCargo').modal('hide');
            // Recargar tabla
            cargarTabla(currentTipo, currentPage, 'editar');
        } else {
            Swal.fire("Error", result.error || "Error al actualizar", "error");
        }
    })
    .catch(error => {
        Swal.fire("Error", "Error en la conexión: " + error.message, "error");
    });
}); */

// Función para eliminar cargo
function eliminarCargo(id) {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "¡Esta acción no se puede deshacer!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('Helpers/obtenerDatosJerarquiaPadre.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `accion=eliminar&id=${id}`
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    Swal.fire("Eliminado", "El cargo ha sido eliminado", "success");
                    cargarTablaEditar(currentTipoEditar, currentPageEditar);
                } else {
                    Swal.fire("Error", result.error || "Error al eliminar", "error");
                }
            })
            .catch(error => {
                Swal.fire("Error", "Error en la conexión: " + error.message, "error");
            });
        }
    });
}

// Retroceder a la sección 1
$("#btn-prev-2-editar").click(function () {
    showSection(1);
});

// Hacer funciones disponibles globalmente
window.editarCargo = editarCargo;
window.eliminarCargo = eliminarCargo;