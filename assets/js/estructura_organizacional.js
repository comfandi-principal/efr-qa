// Variables globales
        window.currentSection = 0;
        window.totalSections = 4;
        window.modoEdicion = false;
        window.selectedOption = null;
        window.selectedType = null;
        window.selectedLevel = null;
        window.registroEditando = null;

        // Función para actualizar atributos required
        function actualizarRequeridos() {
            $('.campos-tipo input, .campos-tipo select').prop('required', false);
            if (window.selectedType) {
                $(`#campos-${window.selectedType} input, #campos-${window.selectedType} select`)
                    .prop('required', true);
            }
        }

        // Inicializar todas las secciones como ocultas
        $('.dynamic-section').removeClass('active');
        $('#section-accion').addClass('active');

        // Función para mostrar secciones
        window.showSection = function(sectionNumber) {
            // Validar que se haya seleccionado una opción en la sección de acción
            if (sectionNumber >= 1 && !window.selectedOption) {
                Swal.fire('Seleccione una acción', 'Por favor seleccione si desea crear o editar una jerarquía', 'warning');
                return;
            }

            // Validar que se haya seleccionado un tipo en la sección de tipo
            if (sectionNumber >= 2 && !window.selectedType) {
                Swal.fire('Seleccione un tipo', 'Por favor seleccione el tipo de elemento que desea crear', 'warning');
                return;
            }

            // En modo edición, no permitir ir a la sección de confirmación
            if (window.modoEdicion && sectionNumber === 3) {
                sectionNumber = 2; // quedarse en la sección de detalles
            }

            window.currentSection = sectionNumber;

            // Ocultar todas las secciones
            $('.dynamic-section').removeClass('active');

            // Mostrar la sección actual
            if (sectionNumber === 0) $('#section-accion').addClass('active');
            else if (sectionNumber === 1) $('#section-tipo').addClass('active');
            else if (sectionNumber === 2) $('#section-detalles').addClass('active');
            else if (sectionNumber === 3) $('#section-confirmacion').addClass('active');

            // Actualizar indicadores de paso
            $('.step').removeClass('active');
            $(`#step${sectionNumber}`).addClass('active');

            // Actualizar confirmación si estamos en la última sección
            if (sectionNumber === 3) {
                actualizarConfirmacion();
            }

            // Si estamos en modo edición y en la sección de detalles
            if (sectionNumber === 2 && window.modoEdicion) {
                cargarRegistrosEdicion();
            }
        }

        // Selección de opción (Crear/Editar)
        $('.card-option').click(function() {
            $('.card-option').removeClass('option-selected');
            $(this).addClass('option-selected');
            window.selectedOption = $(this).data('option');
            window.modoEdicion = (window.selectedOption === 'editar');
            
            // Agregar/quitar clase para modo edición
            if (window.modoEdicion) {
                $('body').addClass('modo-edicion');
            } else {
                $('body').removeClass('modo-edicion');
            }
            
            // Actualizar texto de confirmación según selección
            if (window.modoEdicion) {
                $('#conf-accion').text('Editar Jerarquía Existente');
                $('.btn-submit').html('<i class="fas fa-sync-alt me-2"></i> &nbsp;Actualizar');
                
                // Mostrar sección de edición y ocultar creación
                $('#campos-creacion').hide();
                $('#campos-edicion').show();
                $('#contenedor-btn-next-detalles').hide();
            } else {
                $('#conf-accion').text('Crear Nueva Jerarquía');
                $('.btn-submit').html('<i class="fas fa-save me-2"></i> &nbsp;Guardar');
                
                // Mostrar sección de creación y ocultar edición
                $('#campos-creacion').show();
                $('#campos-edicion').hide();
                $('#formulario-edicion').hide();
                $('#contenedor-btn-next-detalles').show();
            }
        });

        // Selección de tipo de elemento
        $('.type-option').click(function() {
            $('.type-option').removeClass('selected');
            $(this).addClass('selected');
            window.selectedType = $(this).data('type');

            // Determinar el nivel según el tipo
            const levelMap = {
                'direccion': 1,
                'gerencia': 2,
                'jefatura': 3,
                'coordinacion': 4
            };
            window.selectedLevel = levelMap[window.selectedType];

            // Actualizar título de detalles
            const typeNames = {
                'direccion': 'Dirección',
                'gerencia': 'Gerencia',
                'jefatura': 'Jefatura',
                'coordinacion': 'Coordinación'
            };
            
            if (window.modoEdicion) {
                $('#detalles-title').text(`Editar ${typeNames[window.selectedType]}`);
            } else {
                $('#detalles-title').text(`Detalles de la Nueva ${typeNames[window.selectedType]}`);
            }

            // Mostrar campos correspondientes
            $('.campos-tipo').hide();
            $(`#campos-${window.selectedType}`).show();

            // Actualizar confirmación
            $('#conf-tipo').text(typeNames[window.selectedType]);
            actualizarRequeridos();
        });

        // Carga jerárquica de selects para Jefatura (Creación)
        $('#direccion_jefatura').change(function() {
            const direccionId = $(this).val();
            const $gerencia = $('#gerencia_jefatura');

            // Resetear selects dependientes
            $gerencia.html('<option value="">Seleccione una gerencia</option>');

            if (!direccionId) return;

            // Cargar gerencias según dirección seleccionada
            $.post("./gerenciadd.php", {
                idj: direccionId
            }, function(data) {
                $("#gerencia_jefatura").html(data);
            });
        });

        // Carga jerárquica de selects para Coordinación (Creación)
        $('#direccion_coordinacion').change(function() {
            const direccionId = $(this).val();
            const $gerencia = $('#gerencia_coordinacion');
            const $jefatura = $('#jefatura_coordinacion');

            // Resetear selects dependientes
            $gerencia.html('<option value="">Seleccione una gerencia</option>');
            $jefatura.html('<option value="">Seleccione una jefatura</option>');

            if (!direccionId) return;

            // Cargar gerencias según dirección seleccionada
            $.post("./gerenciadd.php", {
                idj: direccionId
            }, function(data) {
                $("#gerencia_coordinacion").html(data);
            });
        });

        $('#gerencia_coordinacion').change(function() {
            const gerenciaId = $(this).val();
            const $jefatura = $('#jefatura_coordinacion');

            // Resetear selects dependientes
            $jefatura.html('<option value="">Seleccione una jefatura</option>');

            if (!gerenciaId) return;

            // Cargar jefaturas según gerencia seleccionada
            $.post("./jefaturadd.php", {
                idj: gerenciaId
            }, function(data) {
                $("#jefatura_coordinacion").html(data);
            });
        });

        // Actualizar datos en la sección de confirmación
        function actualizarConfirmacion() {
            let ubicacion = '';
            let nombre = '';

            switch (window.selectedType) {
                case 'direccion':
                    nombre = $('#nombre_direccion').val();
                    ubicacion = 'Nivel superior';
                    break;

                case 'gerencia':
                    const dirGerencia = $('#direccion_gerencia option:selected').text();
                    nombre = $('#nombre_gerencia').val();
                    ubicacion = dirGerencia;
                    break;

                case 'jefatura':
                    const dirJefatura = $('#direccion_jefatura option:selected').text();
                    const gerJefatura = $('#gerencia_jefatura option:selected').text();
                    nombre = $('#nombre_jefatura').val();
                    ubicacion = `${dirJefatura} → ${gerJefatura}`;
                    break;

                case 'coordinacion':
                    const dirCoord = $('#direccion_coordinacion option:selected').text();
                    const gerCoord = $('#gerencia_coordinacion option:selected').text() || '';
                    const jefCoord = $('#jefatura_coordinacion option:selected').text() || '';

                    // Construir ubicación jerárquica
                    ubicacion = dirCoord;
                    if (gerCoord) ubicacion += ` → ${gerCoord}`;
                    if (jefCoord) ubicacion += ` → ${jefCoord}`;

                    nombre = $('#nombre_coordinacion').val();
                    break;
            }

            $('#conf-ubicacion').text(ubicacion);
            $('#conf-nombre').text(nombre);
        }

        // Evento para actualizar confirmación al cambiar datos
        $('select, input').change(function() {
            actualizarConfirmacion();
        });

        $('input').keyup(function() {
            actualizarConfirmacion();
        });

        // ================================================
        // FUNCIONALIDAD PARA EDICIÓN DE REGISTROS
        // ================================================
        
        // Cargar registros para edición
        function cargarRegistrosEdicion() {
            if (!window.selectedType) return;
            
            // Mostrar spinner mientras se cargan los datos
            $('#lista-registros').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando registros...</p>
                </div>
            `);
            
            // Obtener datos del servidor
            $.post("./obtener_registros.php", { 
                tipo: window.selectedType 
            }, function(data) {
                $('#lista-registros').html(data);
            });
        }
        
        // Manejar clic en botón editar
        $(document).on('click', '.btn-editar', function() {
            const id = $(this).data('id');
            const tipo = window.selectedType;
            
            // Mostrar spinner mientras se carga el formulario
            $('#form-edicion-contenido').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando formulario de edición...</p>
                </div>
            `);
            
            $('#formulario-edicion').show();
            $('#lista-registros').hide();
            
            // Obtener datos del registro para editar
            $.post("./cargar_formulario_edicion.php", { 
                id: id,
                tipo: tipo 
            }, function(data) {
                $('#form-edicion-contenido').html(data);
                window.registroEditando = id;
                
                // Inicializar eventos para selects dinámicos en edición
                inicializarEventosEdicion();
            });
        });
        
        // Manejar clic en botón eliminar
        $(document).on('click', '.btn-eliminar', function() {
            const id = $(this).data('id');
            const tipo = window.selectedType;
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Esta acción no se puede deshacer!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Enviar solicitud de eliminación
                    $.post("./eliminar_registro.php", {
                        id: id,
                        tipo: tipo
                    }, function(response) {
                        if (response.success) {
                            Swal.fire('¡Eliminado!', response.message, 'success');
                            cargarRegistrosEdicion(); // Recargar la lista
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    }, 'json');
                }
            });
        });
        
        // Cancelar edición
        $('#btn-cancelar-edicion').click(function() {
            $('#formulario-edicion').hide();
            $('#lista-registros').show();
            window.registroEditando = null;
        });
        
        // Guardar cambios en edición
        $('#btn-guardar-edicion').click(function() {
            if (!window.registroEditando) return;
            
            // Recoger datos del formulario
            const formData = {
                id: window.registroEditando,
                tipo: window.selectedType,
                accion: 'editar'
            };
            
            // Agregar datos según el tipo
            switch (window.selectedType) {
                case 'direccion':
                    formData.nombre = $('#edit_nombre_direccion').val();
                    break;
                case 'gerencia':
                    formData.nombre = $('#edit_nombre_gerencia').val();
                    formData.direccion = $('#edit_direccion_gerencia').val();
                    break;
                case 'jefatura':
                    formData.nombre = $('#edit_nombre_jefatura').val();
                    formData.direccion = $('#edit_direccion_jefatura').val();
                    formData.gerencia = $('#edit_gerencia_jefatura').val();
                    break;
                case 'coordinacion':
                    formData.nombre = $('#edit_nombre_coordinacion').val();
                    formData.direccion = $('#edit_direccion_coordinacion').val();
                    formData.gerencia = $('#edit_gerencia_coordinacion').val() || null;
                    formData.jefatura = $('#edit_jefatura_coordinacion').val() || null;
                    break;
            }
            
            // Cambiar texto del botón durante el envío
            const submitBtn = $('#btn-guardar-edicion');
            submitBtn.prop('disabled', true);
            submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Guardando...');
            
            // Enviar datos por AJAX
            $.ajax({
                type: "POST",
                url: "./Controllers/estructuraOrganizacionalController.php",
                data: formData,
                dataType: "json",
                success: function(response) {
                    submitBtn.prop('disabled', false);
                    submitBtn.html('Guardar Cambios');
                    
                    if (response.success) {
                        Swal.fire({
                            title: "¡Actualizado!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(() => {
                            // Volver a la lista
                            $('#formulario-edicion').hide();
                            $('#lista-registros').show();
                            cargarRegistrosEdicion();
                        });
                    } else {
                        Swal.fire("Error", response.message, "error");
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire("Error", "Error al enviar los datos: " + error, "error");
                    submitBtn.prop('disabled', false);
                    submitBtn.html('Guardar Cambios');
                }
            });
        });
        
        // Inicializar eventos para selects dinámicos en edición
        function inicializarEventosEdicion() {
            // Carga jerárquica de selects para Jefatura (Edición)
            $('#edit_direccion_jefatura').change(function() {
                const direccionId = $(this).val();
                const $gerencia = $('#edit_gerencia_jefatura');

                // Resetear selects dependientes
                $gerencia.html('<option value="">Seleccione una gerencia</option>');

                if (!direccionId) return;

                // Cargar gerencias según dirección seleccionada
                $.post("./gerenciadd.php", {
                    idj: direccionId
                }, function(data) {
                    $("#edit_gerencia_jefatura").html(data);
                });
            });

            // Carga jerárquica de selects para Coordinación (Edición)
            $('#edit_direccion_coordinacion').change(function() {
                const direccionId = $(this).val();
                const $gerencia = $('#edit_gerencia_coordinacion');
                const $jefatura = $('#edit_jefatura_coordinacion');

                // Resetear selects dependientes
                $gerencia.html('<option value="">Seleccione una gerencia</option>');
                $jefatura.html('<option value="">Seleccione una jefatura</option>');

                if (!direccionId) return;

                // Cargar gerencias según dirección seleccionada
                $.post("./gerenciadd.php", {
                    idj: direccionId
                }, function(data) {
                    $("#edit_gerencia_coordinacion").html(data);
                });
            });

            $('#edit_gerencia_coordinacion').change(function() {
                const gerenciaId = $(this).val();
                const $jefatura = $('#edit_jefatura_coordinacion');

                // Resetear selects dependientes
                $jefatura.html('<option value="">Seleccione una jefatura</option>');

                if (!gerenciaId) return;

                // Cargar jefaturas según gerencia seleccionada
                $.post("./jefaturadd.php", {
                    idj: gerenciaId
                }, function(data) {
                    $("#edit_jefatura_coordinacion").html(data);
                });
            });
        }
        // ================================================
        // FIN FUNCIONALIDAD PARA EDICIÓN DE REGISTROS
        // ================================================

        // Envío del formulario principal (solo para creación)
        $("#jerarquia-form").submit(function(e) {
            e.preventDefault();
            
            // Si estamos en modo edición, no procesar este formulario
            if (window.modoEdicion) return;
            
            actualizarRequeridos();

            if (!$("#confirmacion").prop("checked")) {
                Swal.fire("Error", "Debe confirmar que los datos son correctos", "error");
                return;
            }

            // Recoger datos del formulario según el tipo seleccionado
            const formData = {
                accion: window.selectedOption,
                tipo: window.selectedType,
                nivel: window.selectedLevel
            };

            // Agregar datos específicos según el tipo
            switch (window.selectedType) {
                case 'direccion':
                    formData.nombre = $('#nombre_direccion').val();
                    break;

                case 'gerencia':
                    formData.direccion = $("#direccion_gerencia").val();
                    formData.nombre = $("#nombre_gerencia").val();
                    break;

                case 'jefatura':
                    formData.direccion = $("#direccion_jefatura").val();
                    formData.gerencia = $("#gerencia_jefatura").val();
                    formData.nombre = $("#nombre_jefatura").val();
                    break;

                case 'coordinacion':
                    formData.direccion = $("#direccion_coordinacion").val();
                    formData.gerencia = $("#gerencia_coordinacion").val() || null;
                    formData.jefatura = $("#jefatura_coordinacion").val() || null;
                    formData.nombre = $("#nombre_coordinacion").val();
                    break;
            }

            // Cambiar texto del botón durante el envío
            const submitBtn = $('#btn-submit');
            submitBtn.prop('disabled', true);
            submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Guardando...');

            // Enviar datos por AJAX
            $.ajax({
                type: "POST",
                url: "./Controllers/estructuraOrganizacionalController.php",
                data: formData,
                dataType: "json",
                success: function(response) {
                    submitBtn.prop('disabled', false);
                    submitBtn.html('<i class="fas fa-save me-2"></i>&nbsp;Guardar');

                    if (response.success) {
                        Swal.fire({
                            title: "¡Éxito!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(() => {
                            // Resetear formulario
                            $("#jerarquia-form")[0].reset();
                            $(".card-option").removeClass("option-selected");
                            $(".type-option").removeClass("selected");
                            window.selectedOption = null;
                            window.selectedType = null;
                            showSection(0);
                        });
                    } else {
                        Swal.fire("Error", response.message, "error");
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire("Error", "Error al enviar los datos: " + error, "error");
                    submitBtn.prop('disabled', false);
                    submitBtn.html('<i class="fas fa-save me-2"></i>&nbsp;Guardar');
                }
            });
        });

        // Inicializar
        actualizarConfirmacion();