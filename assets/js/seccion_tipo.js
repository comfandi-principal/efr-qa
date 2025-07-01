// Manejar selección de tipo de cargo
$('#section-tipo .card-option').click(function() {
    $('#section-tipo .card-option').removeClass('option-selected');
    $(this).addClass('option-selected');
    const tipo = $(this).data('value');
    $('#tipo_cargo').val(tipo);
    
    // Cargar campos dinámicos inmediatamente
    loadDynamicFields();
});

// Avanzar a la sección 2 (Detalles)
$('#btn-next-1').click(function() {
    if ($('#tipo_cargo').val() === '') {
        Swal.fire('Error', 'Por favor seleccione un tipo de cargo', 'error');
        return;
    }
    showSection(2);
});

// Retroceder desde sección 1 (Tipo de Cargo) a sección 0 (Acción)
$('#btn-prev-1').click(function() {
    showSection(0);
});