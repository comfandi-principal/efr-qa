// Avanzar a la sección 4
$("#btn-next-3").click(function() {
    if ($("#responsable").val() === "" || $("#descripcion").val() === "") {
        Swal.fire("Error", "Por favor complete todos los campos", "error");
        return;
    }
    showSection(4);
    loadSummary();
});

// Retroceder a la sección 2
$("#btn-prev-3").click(function() {
    showSection(2);
});