// Manejar selección de tipo de cargo
$('#section-tipo .card-option').click(function() {
    $('#section-tipo .card-option').removeClass('option-selected');
    $(this).addClass('option-selected');
    const tipo = $(this).data('value');
    $('#tipo_cargo').val(tipo);
});

// Avanzar a la sección 2 (Detalles)
$("#btn-next-1").click(function () {
    const tipo = $("#tipo_cargo").val();
    if (!tipo) {
        Swal.fire("Error", "Por favor seleccione un tipo de cargo", "error");
        return;
    }

    // Guardar el tipo seleccionado en variable global
    window.tipoCargoSeleccionado = tipo;
    
    if (window.modoEdicion) {
        // Cargar campos para edición
        loadDynamicFieldsEditar();
        showSection(2); // Mostrar sección de edición
    } else {
        // Cargar campos para creación
        loadDynamicFieldsCrear();
        showSection(2); // Mostrar sección de creación
    }
});

// Retroceder desde sección 1 (Tipo de Cargo) a sección 0 (Acción)
$('#btn-prev-1').click(function() {
    showSection(0);
});