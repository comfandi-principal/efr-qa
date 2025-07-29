document.addEventListener("DOMContentLoaded", function() {
    const fileInput = document.getElementById("fileInput");
    const fileInfo = document.getElementById("fileInfo");
    const fileName = document.getElementById("fileName");
    const fileSize = document.getElementById("fileSize");
    const dropArea = document.getElementById("dropArea");
    const fileTypeIcon = document.getElementById("fileTypeIcon");
    const btnSubmit = document.querySelector(".btn-submit");
    const form = document.getElementById("formActividades");

    // Solo deshabilitar el botón en creación, no en edición
    const isEditPage = document.querySelector('input[name="action"]')?.value === 'update';
    
    /* if (btnSubmit && !isEditPage) {
        // Deshabilitar el botón de envío inicialmente solo en creación
        btnSubmit.disabled = true;
        btnSubmit.style.opacity = "0.7";
        btnSubmit.style.cursor = "not-allowed";
    } */

    // Evento para el input de archivo
    if (fileInput) {
        fileInput.addEventListener("change", function() {
            handleFiles(this.files);
        });
    }

    // Eventos para el área de arrastre si existe
    if (dropArea) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            dropArea.classList.add('dragover');
        }

        function unhighlight() {
            dropArea.classList.remove('dragover');
        }

        dropArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }
    }

    // Procesar archivos
    function handleFiles(files) {
        if (files && files.length > 0) {
            const file = files[0];

            // Obtener extensión del archivo
            const extension = file.name.split('.').pop().toLowerCase();

            // Validar extensiones permitidas
            const validExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!validExtensions.includes(extension)) {
                showError(
                    "Formato no válido",
                    "Solo se permiten archivos con extensión PDF, JPG o PNG"
                );
                resetFileInput();
                return;
            }

            // Validar tamaño (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                showError(
                    "Archivo demasiado grande",
                    "El tamaño máximo permitido es 10MB"
                );
                resetFileInput();
                return;
            }

            // Cambiar icono según tipo de archivo
            if (extension === 'pdf') {
                fileTypeIcon.className = 'fas fa-file-pdf';
                fileTypeIcon.style.color = '#e74c3c';
            } else if (['jpg', 'jpeg', 'png'].includes(extension)) {
                fileTypeIcon.className = 'fas fa-file-image';
                fileTypeIcon.style.color = '#3498db';
            }

            // Mostrar información del archivo
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            fileInfo.style.display = "block";

            // Habilitar botón de envío si está en modo creación
            /* if (btnSubmit && !isEditPage) {
                btnSubmit.disabled = false;
                btnSubmit.style.opacity = "1";
                btnSubmit.style.cursor = "pointer";
            } */
        }
    }

    // Formatear tamaño del archivo
    function formatFileSize(bytes) {
        if (bytes === 0) return "0 Bytes";
        const k = 1024;
        const sizes = ["Bytes", "KB", "MB", "GB"];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
    }

    // Mostrar error
    function showError(title, text) {
        Swal.fire({
            icon: 'error',
            title: title,
            text: text,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#3498db'
        });
    }

    // Resetear input de archivo
    function resetFileInput() {
        if (fileInput) {
            fileInput.value = "";
            fileInfo.style.display = "none";
            
            // Solo deshabilitar en creación
            if (btnSubmit && !isEditPage) {
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = "0.7";
                btnSubmit.style.cursor = "not-allowed";
            }
        }
    }

    // Manejar envío del formulario
    if (form) {
        form.addEventListener("submit", function(e) {
            // Validar fechas
            const fechaInicio = document.getElementById("fechaInicio")?.value;
            const fechaFin = document.getElementById("fechaFin")?.value;

            if (fechaInicio && fechaFin && fechaInicio > fechaFin) {
                e.preventDefault();
                showError("Error en fechas", "La fecha de inicio no puede ser posterior a la fecha de fin");
                return;
            }

            // Validar que se haya seleccionado un archivo solo en creación
            /* if (!isEditPage) {
                if (!fileInput.files || fileInput.files.length === 0) {
                    e.preventDefault();
                    showError("Archivo requerido", "Por favor seleccione un archivo para subir");
                    return;
                }
            } */
            
            // Mostrar loader durante el envío
            if (btnSubmit) {
                btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
                btnSubmit.disabled = true;
            }
        });
    }
});