<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga de CSV con Progreso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Cargar archivo novedad contratos</h2>
    <form id="uploadForm" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="csvFile" class="form-label">Seleccione archivo CSV</label>
            <input class="form-control" type="file" id="csvFile" name="csvFile" accept=".csv" required>
        </div>
        <button type="submit" class="btn btn-primary">Cargar</button>
    </form>

    <!-- Spinner + Barra de progreso -->
    <div id="progressContainer" class="mt-3" style="display:none;">
        <div class="progress">
            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" 
                 role="progressbar" style="width: 0%">0%</div>
        </div>
        <p id="progressText" class="mt-2">Procesando...</p>
    </div>
</div>

<!-- Modal para resultados -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Resultado del cargue</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalContent"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$('#uploadForm').on('submit', function(e){
    e.preventDefault();

    let fileInput = $('#csvFile')[0];
    if(fileInput.files.length === 0){
        alert("Seleccione un archivo CSV.");
        return;
    }

    let formData = new FormData(this);
    $('#progressContainer').show();
    $('#progressBar').css('width','0%').text('0%');
    $('#progressText').text('Procesando...');

    $.ajax({
        xhr: function(){
            let xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt){
                if(evt.lengthComputable){
                    let percent = Math.round((evt.loaded / evt.total) * 100);
                    $('#progressBar').css('width', percent + '%').text(percent + '%');
                }
            }, false);
            return xhr;
        },
        url: 'carganovedad.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
            $('#progressBar').css('width','100%').text('100%');
            $('#progressText').text('Carga completada');
            $('#modalContent').html(response);
            let modal = new bootstrap.Modal(document.getElementById('resultModal'));
            modal.show();
        },
        error: function(){
            $('#progressText').text('Ocurrió un error');
            $('#modalContent').html('<div class="alert alert-danger">Error al procesar el archivo.</div>');
            let modal = new bootstrap.Modal(document.getElementById('resultModal'));
            modal.show();
        }
    });
});
</script>
</body>
</html>
