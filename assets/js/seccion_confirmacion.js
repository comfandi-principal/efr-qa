// Retroceder a la sección 2
$("#btn-prev-4").click(function() {
    showSection(2);
});

// Función para cargar resumen
function loadSummary() {
    const accion = window.modoEdicion ? 'Edición de cargo' : 'Creación de nuevo cargo';
    const tipo = $("#tipo_cargo").val();
    window.tipoCargo = tipo;

    let summaryHTML = `<tr><th>Acción:</th><td>${accion}</td></tr>`;
    const container = window.modoEdicion ? "#dynamic-fields-editar" : "#dynamic-fields-crear";
    
    if (tipo === "direccion") {
        window.nombreCargo = $(`${container} [name="nombre_direccion"]`).val();
        summaryHTML += `
            <tr><th>Tipo de Cargo:</th><td>Dirección</td></tr>
            <tr><th>Nombre:</th><td>${window.nombreCargo}</td></tr>
        `;
    } else if (tipo === "gerencia") {
        window.nombreCargo = $(`${container} [name="nombre_gerencia"]`).val();
        const direccion = $(`${container} [name="direccion_gerencia"] option:selected`).text();
        summaryHTML += `
            <tr><th>Tipo de Cargo:</th><td>Gerencia</td></tr>
            <tr><th>Nombre:</th><td>${window.nombreCargo}</td></tr>
            <tr><th>Pertenece a:</th><td>${direccion}</td></tr>
        `;
    } else if (tipo === "jefatura") {
        window.nombreCargo = $(`${container} [name="nombre_jefatura"]`).val();
        const direccion = $(`${container} [name="direccion_jefatura"] option:selected`).text();
        const gerencia = $(`${container} [name="gerencia_jefatura"] option:selected`).text();
        summaryHTML += `
            <tr><th>Tipo de Cargo:</th><td>Jefatura</td></tr>
            <tr><th>Nombre:</th><td>${window.nombreCargo}</td></tr>
            <tr><th>Pertenece a:</th><td>${gerencia} (${direccion})</td></tr>
        `;
    } else if (tipo === "coordinacion") {
        window.nombreCargo = $(`${container} [name="nombre_coordinacion"]`).val();
        const direccion = $(`${container} [name="direccion_coordinacion"] option:selected`).text();
        const gerencia = $(`${container} [name="gerencia_coordinacion"] option:selected`).text();
        const jefatura = $(`${container} [name="jefatura_coordinacion"] option:selected`).text();
        summaryHTML += `
            <tr><th>Tipo de Cargo:</th><td>Coordinación</td></tr>
            <tr><th>Nombre:</th><td>${window.nombreCargo}</td></tr>
            <tr><th>Pertenece a:</th><td>${jefatura} > ${gerencia} > ${direccion}</td></tr>
        `;
    }
    
    $("#resumen-cargo").html(summaryHTML);
}

// Verificar nombre antes de guardar
$("#btn-submit").click(function(e) {
    e.preventDefault(); // Prevenir envío automático
    
    // Verificar si el checkbox de confirmación está marcado
    if (!$("#confirmacion").prop("checked")) {
        Swal.fire("Error", "Debe confirmar que los datos son correctos", "error");
        return;
    }
    
    // Verificar si el nombre del cargo ya existe
    verificarNombreCargo();
});

// Función para verificar el nombre del cargo
function verificarNombreCargo() {
    if (!window.nombreCargo || !window.tipoCargo) {
        Swal.fire("Error", "El nombre o tipo de cargo no puede estar vacío", "error");
        return;
    }
    
    // Mostrar carga mientras se verifica
    Swal.fire({
        title: 'Verificando nombre...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch("Helpers/obtenerDatosJerarquiaPadre.php", {
        method: "POST",
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `accion=verificar_nombre&nombre=${encodeURIComponent(window.nombreCargo)}&tipo_cargo=${window.tipoCargo}`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        Swal.close();
        if (data.error) {
            Swal.fire("Error", data.error, "error");
        } else if (data.existe) {
            Swal.fire({
                icon: 'error',
                title: 'Nombre duplicado',
                text: 'Este nombre de cargo ya existe. Por favor, elija otro nombre.'
            });
        } else {
            // Si no existe, proceder a guardar
            guardarCargo();
        }
    })
    .catch(error => {
        Swal.close();
        Swal.fire("Error", "Error al verificar el nombre: " + error.message, "error");
    });
}
// Función para guardar el cargo
function guardarCargo() {
    const tipo = window.tipoCargo;
    let body = `nombre=${encodeURIComponent(window.nombreCargo)}&tipo_cargo=${tipo}`;
    
    // Agregar referencia según el tipo de cargo
    if (tipo === "gerencia") {
        const idDireccion = $("#direccion_gerencia").val();
        body += `&referencia=${idDireccion}`;
    } else if (tipo === "jefatura") {
        const idGerencia = $("#gerencia_jefatura").val();
        body += `&referencia=${idGerencia}`;
    } else if (tipo === "coordinacion") {
        const idJefatura = $("#jefatura_coordinacion").val();
        body += `&referencia=${idJefatura}`;
    }
    
    Swal.fire({
        title: 'Guardando cargo...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
    
    fetch("Helpers/guardarCargo.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: body
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: data.message,
                willClose: () => {
                    window.location.href = "estructura_organizacional.php";
                }
            });
        } else {
            throw new Error(data.error || "Error desconocido al guardar el cargo");
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al guardar el cargo: ' + error.message
        });
    });
}