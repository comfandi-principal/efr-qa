// Retroceder a la sección 2
$("#btn-prev-4").click(function() {
    showSection(2);
});

// Función para cargar resumen
function loadSummary() {
    const accion = window.modoEdicion ? 'Edición de cargo' : 'Creación de nuevo cargo';
    
    let summaryHTML = `<tr>
            <th>Acción:</th>
            <td>${accion}</td>
        </tr>
    `;

    const tipo = $("#tipo_cargo").val();
    window.tipoCargo = tipo;

    // Obtener campos según modo
    const container = window.modoEdicion ? "#dynamic-fields-editar" : "#dynamic-fields-crear";
    
    if (tipo === "direccion") {
        const tipoTexto = "Dirección";
        window.nombreCargo = $(`${container} [name="nombre_direccion"]`).val();

        summaryHTML += `<tr>
                        <th>Tipo de Cargo:</th>
                        <td>${tipoTexto}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>${window.nombreCargo}</td>
                    </tr>
                `;
    } else if (tipo === "gerencia") {
        const tipoTexto = "Gerencia";
        window.nombreCargo = $(`${container} [name="nombre_gerencia"]`).val();

        summaryHTML += `
                    <tr>
                        <th>Tipo de Cargo:</th>
                        <td>${tipoTexto}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>${window.nombreCargo}</td>
                    </tr>
                `;
    } else if (tipo === "jefatura") {
        const tipoTexto = "Jefatura";
        window.nombreCargo = $(`${container} [name="nombre_jefatura"]`).val();
        summaryHTML += `
                    <tr>
                        <th>Tipo de Cargo:</th>
                        <td>${tipoTexto}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>${window.nombreCargo}</td>
                    </tr>
                `;
    } else if (tipo === "coordinacion") {
        const tipoTexto = "Coordinación";
        window.nombreCargo = $(`${container} [name="nombre_coordinacion"]`).val();
        summaryHTML += `
                    <tr>
                        <th>Tipo de Cargo:</th>
                        <td>${tipoTexto}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>${window.nombreCargo}</td>
                    </tr>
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
    // Mostrar carga mientras se guarda
    Swal.fire({
        title: 'Guardando cargo...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch("Helpers/guardarCargo.php", {
        method: "POST",
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `nombre=${encodeURIComponent(window.nombreCargo)}&tipo_cargo=${window.tipoCargo}`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: data.message,
                willClose: () => {
                    // Redirigir después de guardar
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