$(document).ready(function() {
    // Variables globales
    window.currentSection = 0;
    window.totalSections = 5;
    window.modoEdicion = false;

    // Inicializar todas las secciones como ocultas
    $('.dynamic-section').hide();
    
    // Mostrar sección inicial
    $('#section-accion').show();

    // Función para mostrar secciones
    window.showSection = function(sectionNumber) {
        window.currentSection = sectionNumber;
        
        // Ocultar todas las secciones
        $('.dynamic-section').hide();
        
        // Mostrar la sección actual según el modo
        if (sectionNumber === 2) {
            if (window.modoEdicion) {
                $('#section-detalles-editar').show();
                loadDynamicFieldsEditar();
            } else {
                $('#section-detalles-crear').show();
                loadDynamicFieldsCrear();
            }
        } else {
            $(`#section-${getSectionName(sectionNumber)}`).show();
        }
        
        // Actualizar indicadores de paso
        $('.step').removeClass('active');
        $(`#step${sectionNumber}`).addClass('active');
    }
    
    function getSectionName(sectionNumber) {
        const names = {
            0: 'accion',
            1: 'tipo',
            3: 'responsable',
            4: 'confirmacion'
        };
        return names[sectionNumber];
    }
    
    // Función para cargar datos en modo edición
    window.cargarDatosEdicion = function() {
        console.log("Modo edición activado");
        // Aquí se implementará la carga de datos reales
    }
    
    // Envío del formulario
    $("#cargo-form").submit(function(e) {
        e.preventDefault();

        if (!$("#confirmacion").prop("checked")) {
            Swal.fire("Error", "Debe confirmar que los datos son correctos", "error");
            return;
        }

        // Simular envío AJAX
        Swal.fire({
            title: "Guardando cargo",
            text: "Por favor espere...",
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();

                setTimeout(() => {
                    Swal.fire(
                        "¡Éxito!",
                        "El cargo ha sido guardado correctamente.",
                        "success"
                    ).then(() => {
                        // Resetear formulario y volver al inicio
                        $("#cargo-form")[0].reset();
                        $(".card-option").removeClass("option-selected");
                        $("#tipo_cargo").val("");
                        showSection(0);
                    });
                }, 1500);
            },
        });
    });
});