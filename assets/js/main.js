document.addEventListener('DOMContentLoaded', function() {
    const dropArea = document.getElementById('dropArea');
    const fileInput = document.getElementById('fileInput');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const btnPreview = document.getElementById('btnPreview');
    const btnUpload = document.getElementById('btnUpload');
    const previewContainer = document.getElementById('previewContainer');
    const previewTable = document.getElementById('previewTable');
    const closePreview = document.getElementById('closePreview');
    const previewTableContainer = document.getElementById('previewTableContainer');
    const progressContainer = document.getElementById('progressContainer');
    const uploadProgress = document.getElementById('uploadProgress');
    const statusText = document.getElementById('statusText');
    const statusCount = document.getElementById('statusCount');
    
    // Manejar archivos soltados
    dropArea.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles(files);
    }
    
    // Manejar archivos seleccionados
    fileInput.addEventListener('change', function() {
        handleFiles(this.files);
    });
    
    // Procesar archivos
    function handleFiles(files) {
        if (files.length > 0) {
            const file = files[0];
            
            // Validar extensión .csv
            if (!file.name.toLowerCase().endsWith('.csv')) {
                showError('Formato no válido', 'Solo se permiten archivos con extensión .csv');
                resetFileInput();
                return;
            }
            
            const validTypes = ['text/csv', 'application/vnd.ms-excel', 'text/plain'];
            if (!validTypes.includes(file.type) && file.type !== '') {
                showError('Tipo de archivo no soportado', 'El formato del archivo no es válido. Solo se permiten CSV.');
                resetFileInput();
                return;
            }
            
            // Validar tamaño (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                showError('Archivo demasiado grande', 'El tamaño máximo permitido es 10MB');
                resetFileInput();
                return;
            }
            
            // Mostrar información del archivo
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            fileInfo.style.display = 'block';
            
            // Ocultar vista previa si estaba visible
            previewContainer.style.display = 'none';
            
            // Habilitar botones
            btnPreview.disabled = false;
            btnUpload.disabled = false;
        }
    }
    
    // Formatear tamaño del archivo
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Funcionalidad de previsualización
    btnPreview.addEventListener('click', function() {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            
            // Mostrar estados
            btnPreview.disabled = true;
            btnUpload.disabled = true;
            previewContainer.style.display = 'block';
            previewTableContainer.style.display = 'none';
            progressContainer.style.display = 'block';
            
            // Crear FormData para enviar el archivo
            const formData = new FormData();
            formData.append('archivo', file);
            
            // Función para verificar progreso
            let progressInterval = null;
            
            // Enviar al backend para procesar
            fetch('controllers/procesar_previsualizacion.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la respuesta del servidor');
                }
                return response.json();
            })
            .then(data => {
                clearInterval(progressInterval);
                
                if (data.status === 'success') {
                    // Mostrar tabla con los datos procesados
                    renderPreviewTable(data);
                    showStatus('success', 'Archivo procesado correctamente');
                    updateProgress(100, 'Completado', data.rowCount, data.rowCount);
                } else {
                    // Mostrar mensaje de error
                    showStatus('error', data.message || 'Error al procesar el archivo');
                    updateProgress(0, 'Error', 0, 0);
                }
            })
            .catch(error => {
                clearInterval(progressInterval);
                showStatus('error', error.message || 'Ocurrió un error al procesar el archivo');
                updateProgress(0, 'Error', 0, 0);
                console.error('Error:', error);
            })
            .finally(() => {
                btnPreview.disabled = false;
                btnUpload.disabled = false;
            });
        } else {
            showError('Archivo no seleccionado', 'Por favor, selecciona un archivo primero');
        }
    });
    
    // Renderizar tabla de vista previa con datos del backend
    function renderPreviewTable(data) {
        // Limpiar tabla anterior
        previewTable.innerHTML = '';
        
        // Crear fila de encabezados
        let headerRow = '<tr>';
        data.headers.forEach(header => {
            headerRow += `<th>${header}</th>`;
        });
        headerRow += '</tr>';
        previewTable.innerHTML = headerRow;
        
        // Añadir filas de datos
        data.rows.forEach(row => {
            const tr = document.createElement('tr');
            
            // Si hay errores en la fila, resaltar
            if (row.errores && row.errores.length > 0) {
                tr.classList.add('table-primary');
                tr.setAttribute('data-toggle', 'tooltip');
            }
            
            // Añadir celdas
            data.normalized_headers.forEach(header => {
                const cellValue = row.data[header] || '';
                const td = document.createElement('td');
                td.textContent = cellValue;
                
                // Marcar celdas con errores
                if (row.errores && row.errores.some(e => e.columna === header)) {
                    td.classList.add('cell-error');
                    td.setAttribute('data-toggle', 'tooltip');
                    const erroresColumna = row.errores.filter(e => e.columna === header).map(e => e.mensaje);
                    td.setAttribute('title', erroresColumna.join('\n'));
                }
                
                tr.appendChild(td);
            });
            
            previewTable.appendChild(tr);
        });
        
        // Mostrar contenedor de tabla
        previewTableContainer.style.display = 'block';
        
        // Inicializar tooltips
        $('[data-toggle="tooltip"]').tooltip({
            trigger: 'hover',
            placement: 'top'
        });
    }
    
    // Cerrar vista previa
    closePreview.addEventListener('click', function() {
        previewContainer.style.display = 'none';
    });
    
    // Error genérico SweetAlert
    function showError(title, message) {
        Swal.fire({
            icon: 'error',
            title: title,
            html: message,
            confirmButtonColor: '#3498db',
            confirmButtonText: 'Entendido'
        });
    }
    
    // Resetear input de archivo
    function resetFileInput() {
        fileInput.value = '';
        fileInfo.style.display = 'none';
        previewContainer.style.display = 'none';
        btnPreview.disabled = true;
        btnUpload.disabled = true;
    }
    
    // Actualizar barra de progreso
    function updateProgress(percentage, message, processed, total) {
        uploadProgress.style.width = `${percentage}%`;
        statusText.textContent = message;
        statusCount.textContent = `${processed}/${total} registros`;
        
        // Cambiar color según el progreso
        uploadProgress.classList.remove('bg-primary', 'bg-warning', 'bg-success', 'bg-danger');
        
        if (percentage > 75) {
            uploadProgress.classList.add('bg-success');
        } else if (percentage > 25) {
            uploadProgress.classList.add('bg-warning');
        } else if (percentage > 0) {
            uploadProgress.classList.add('bg-primary');
        } else {
            uploadProgress.classList.add('bg-danger');
        }
        
        if (percentage > 0) {
            progressContainer.style.display = 'block';
        } else {
            progressContainer.style.display = 'none';
        }
    }
    
    // Mostrar estado
    function showStatus(type, message = '') {
        const statusMap = {
            loading: 'loadingStatus',
            error: 'errorStatus',
            success: 'successStatus'
        };
        
        // Ocultar todos primero
        Object.values(statusMap).forEach(id => {
            document.getElementById(id).style.display = 'none';
        });
        
        // Mostrar el solicitado
        const statusElement = document.getElementById(statusMap[type]);
        if (statusElement) {
            statusElement.style.display = 'flex';
            if (type === 'error') {
                document.getElementById('errorText').textContent = message;
            } else if (type === 'success') {
                document.getElementById('successText').textContent = message;
            }
        }
    }
 
});

// Genera descarga de CSV de ejemplo
function descargaPlantilla() {
  const enlace = document.createElement("a");
  enlace.href = "archivos/plantilla_cargue_masivo.csv";
  enlace.download = "plantilla_cargue_masivo.csv";
  document.body.appendChild(enlace);
  enlace.click();
  document.body.removeChild(enlace);
}