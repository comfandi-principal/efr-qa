// Función para cargar campos dinámicos en modo edición
function loadDynamicFieldsEditar() {
    const tipo = $("#tipo_cargo").val();
    let fieldsHTML = "";

    if (tipo === "direccion") {
        fieldsHTML = '<div id="contenidoTabla"></div>';
        $("#dynamic-fields-editar").html(fieldsHTML);
        currentTipo = tipo;
        currentPage = 1;
        cargarTabla(tipo, currentPage);
        
        $("#dynamic-fields-editar").append(`
            <div class="mt-5" style="margin-top:10px; margin-botton:10px;">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a editar un cargo correspondiente al área Dirección</span><br>
            </div>
        `);
        return;
    } else if (tipo === "gerencia") {
        fieldsHTML = '<div id="contenidoTabla"></div>';
        $("#dynamic-fields-editar").html(fieldsHTML);
        currentTipo = tipo;
        currentPage = 1;
        cargarTabla(tipo, currentPage);
        
        $("#dynamic-fields-editar").append(`
            <div class="mt-5" style="margin-top:10px; margin-botton:10px;">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a editar un cargo correspondiente al área Gerencia</span><br>
            </div>
        `);
        return;
    } else if (tipo === "jefatura") {
        fieldsHTML = '<div id="contenidoTabla"></div>';
        $("#dynamic-fields-editar").html(fieldsHTML);
        currentTipo = tipo;
        currentPage = 1;
        cargarTabla(tipo, currentPage);
        
        $("#dynamic-fields-editar").append(`
            <div class="mt-5" style="margin-top:10px; margin-botton:10px;">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a editar un cargo correspondiente al área Jefatura</span><br>
            </div>
        `);
        return;
    } else if (tipo === "coordinacion") {
        fieldsHTML = '<div id="contenidoTabla"></div>';
        $("#dynamic-fields-editar").html(fieldsHTML);
        currentTipo = tipo;
        currentPage = 1;
        cargarTabla(tipo, currentPage);
        
        $("#dynamic-fields-editar").append(`
            <div class="mt-5" style="margin-top:10px; margin-botton:10px;">
                <span class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>&nbsp;
                    Recuerda que vas a editar un cargo correspondiente al área Coordinación</span><br>
            </div>
        `);
        return;
    }

    $("#dynamic-fields-editar").html(fieldsHTML);
    
    // Si estamos en modo edición, cargar datos existentes
    if (window.modoEdicion) {
        cargarDatosEdicion();
    }
}

// Avanzar a la sección 3
$("#btn-next-2-editar").click(function() {
    // Validar campos
    let isValid = true;
    $('#dynamic-fields-editar :input[required]').each(function() {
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
$("#btn-prev-2-editar").click(function() {
    showSection(1);
});