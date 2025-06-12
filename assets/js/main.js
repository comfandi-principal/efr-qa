(function () {
  $("#grupo").on("change", function () {
    $("#grupo option:selected").each(function () {
      idb = $(this).val();
      alert(idb);
      $.post("beneficio.php", { idb: idb }, function (data) {
        $("#beneficio").html(data);
      });
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const dropArea = document.getElementById("dropArea");
  const fileInput = document.getElementById("fileInput");
  const fileInfo = document.getElementById("fileInfo");
  const fileName = document.getElementById("fileName");
  const fileSize = document.getElementById("fileSize");
  const btnPreview = document.getElementById("btnPreview");
  const btnUpload = document.getElementById("btnUpload");
  const previewContainer = document.getElementById("previewContainer");
  const previewTable = document.getElementById("previewTable");
  const closePreview = document.getElementById("closePreview");

  // Prevenir comportamientos por defecto
  ["dragenter", "dragover", "dragleave", "drop"].forEach((eventName) => {
    dropArea.addEventListener(eventName, preventDefaults, false);
    document.body.addEventListener(eventName, preventDefaults, false);
  });

  function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
  }

  ["dragenter", "dragover"].forEach((eventName) => {
    dropArea.addEventListener(eventName, highlight, false);
  });

  ["dragleave", "drop"].forEach((eventName) => {
    dropArea.addEventListener(eventName, unhighlight, false);
  });

  function highlight() {
    dropArea.classList.add("dragover");
  }

  function unhighlight() {
    dropArea.classList.remove("dragover");
  }

  dropArea.addEventListener("drop", handleDrop, false);

  function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    handleFiles(files);
  }

  fileInput.addEventListener("change", function () {
    handleFiles(this.files);
  });

  // Procesar archivos
  function handleFiles(files) {
    if (files.length > 0) {
      const file = files[0];

      // Validar extensión .csv
      if (!file.name.toLowerCase().endsWith(".csv")) {
        showAlert("Error", "Solo se permiten archivos CSV");

        resetFileInput();
        return;
      }

      const validTypes = ["text/csv", "application/vnd.ms-excel", "text/plain"];
      if (!validTypes.includes(file.type)) {
        showAlert(
          "Error",
          "No se admite este tipo de archivo. Solo se permiten CSV"
        );
        resetFileInput();
        return;
      }

      // Validar tamaño (max 10MB)
      if (file.size > 10 * 1024 * 1024) {
        showAlert(
          "Error",
          "El archivo es demasiado grande. Tamaño máximo: 10MB"
        );
        resetFileInput();
        return;
      }

      // Mostrar información del archivo
      fileName.textContent = file.name;
      fileSize.textContent = formatFileSize(file.size);
      fileInfo.style.display = "block";

      // Ocultar vista previa si estaba visible
      previewContainer.style.display = "none";

      // Habilitar botones
      btnPreview.disabled = false;
      btnUpload.disabled = false;

      // Guardar archivo para previsualización
      this.file = file;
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

  // Funcionalidad de previsualización
  btnPreview.addEventListener("click", function () {
    if (fileInput.files.length > 0) {
      const file = fileInput.files[0];

      // Leer archivo CSV
      const reader = new FileReader();
      reader.onload = function (e) {
        const csvData = e.target.result;
        generatePreviewTable(csvData);
      };
      reader.readAsText(file);
    } else {
      showAlert("Error", "Por favor, selecciona un archivo primero.");
    }
  });

  // Generar tabla de vista previa
  function generatePreviewTable(csvData) {
    previewTable.innerHTML = "";

    // Parsear CSV
    const rows = csvData.split("\n");
    const headers = rows[0].split(",");

    // Crear fila de encabezados
    let headerRow = "<tr>";
    headers.forEach((header) => {
      headerRow += `<th>${header.trim()}</th>`;
    });
    headerRow += "</tr>";
    previewTable.innerHTML = headerRow;

    // Añadir filas de datos (máximo 5 filas)
    const maxRows = Math.min(5, rows.length - 1);
    for (let i = 1; i <= maxRows; i++) {
      if (rows[i]) {
        const cells = rows[i].split(",");
        let row = "<tr>";
        cells.forEach((cell) => {
          row += `<td>${cell.trim()}</td>`;
        });
        row += "</tr>";
        previewTable.innerHTML += row;
      }
    }

    // Mostrar contenedor de vista previa
    previewContainer.style.display = "block";

    previewContainer.scrollIntoView({ behavior: "smooth", block: "nearest" });
  }

  // Botón cerrar vista previa
  closePreview.addEventListener("click", function () {
    previewContainer.style.display = "none";
  });

  // Función genérica para mostrar alerta
  function showAlert(title, message) {
    Swal.fire({
      icon: "error",
      title: title,
      html: message,
      confirmButtonColor: "#3498db",
      confirmButtonText: "Entendido",
    });
  }

  // Resetear input de archivo
  function resetFileInput() {
    fileInput.value = "";
    fileInfo.style.display = "none";
    previewContainer.style.display = "none";
    btnPreview.disabled = true;
    btnUpload.disabled = true;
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
