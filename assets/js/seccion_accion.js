// Manejar selección de tipo de acción (Crear/Editar)
$('#section-accion .card-option').click(function() {
    $('#section-accion .card-option').removeClass('option-selected');
    $(this).addClass('option-selected');
    const accion = $(this).data('value');
    $('#tipo_accion').val(accion);
    window.modoEdicion = (accion === 'editar');
});

// Avanzar desde sección Acción
$('#btn-next-0').click(function() {
    if ($('#tipo_accion').val() === '') {
        Swal.fire('Error', 'Por favor seleccione una acción', 'error');
        return;
    }
    showSection(1);
});