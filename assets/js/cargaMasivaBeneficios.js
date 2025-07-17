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
  const previewTableContainer = document.getElementById(
    "previewTableContainer"
  );
  const progressContainer = document.getElementById("progressContainer");
  const uploadProgress = document.getElementById("uploadProgress");
  const statusText = document.getElementById("statusText");
  const globalAlertContainer = document.getElementById("globalAlertContainer");
  const globalAlertText = document.getElementById("globalAlertText");
  const validationAlertContainer = document.getElementById(
    "validationAlertContainer"
  );
  const validationAlertText = document.getElementById("validationAlertText");

  // Eventos de arrastrar y soltar
  ["dragenter", "dragover", "dragleave", "drop"].forEach((eventName) => {
    dropArea.addEventListener(eventName, preventDefaults, false);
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
    dropArea.classList.add("excel-active");
  }

  function unhighlight() {
    dropArea.classList.remove("excel-active");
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

      // Validar extensión .xlsx o .xls
      const validExtensions = [".xlsx", ".xls"];
      const fileExtension = file.name
        .substring(file.name.lastIndexOf("."))
        .toLowerCase();

      if (!validExtensions.includes(fileExtension)) {
        showError(
          "Formato no válido",
          "Solo se permiten archivos Excel (.xlsx, .xls)"
        );
        resetFileInput();
        return;
      }

      const validTypes = [
        "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        "application/vnd.ms-excel",
      ];

      if (!validTypes.includes(file.type) && file.type !== "") {
        showError(
          "Tipo de archivo no soportado",
          "El formato del archivo no es válido. Solo se permiten archivos Excel."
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

      // Mostrar información del archivo
      fileName.textContent = file.name;
      fileSize.textContent = formatFileSize(file.size);
      fileInfo.style.display = "flex";
      fileInfo.style.marginBottom = "10px";
      previewContainer.style.display = "none";
      globalAlertContainer.style.display = "none";
      validationAlertContainer.style.display = "none";

      // Habilitar botones
      btnPreview.disabled = false;
      btnUpload.disabled = false;
    }
  }

  // Formatear tamaño del archivo (para mostrar en vista previa)
  function formatFileSize(bytes) {
    if (bytes === 0) return "0 Bytes";
    const k = 1024;
    const sizes = ["Bytes", "KB", "MB", "GB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
  }

  /* =========== Previsualización de archivo Excel ============== */
  btnPreview.addEventListener("click", function () {
    if (fileInput.files.length > 0) {
      const file = fileInput.files[0];

      // Mostrar estados
      btnPreview.disabled = true;
      btnUpload.disabled = true;
      previewContainer.style.display = "block";
      previewTableContainer.style.display = "none";
      progressContainer.style.display = "block";
      showStatus("loading");
      updateProgress(0, "Iniciando validación...", 0, 0);

      globalAlertContainer.style.display = "none";
      validationAlertContainer.style.display = "none";

      // Crear FormData para enviar el archivo
      const formData = new FormData();
      formData.append("archivo", file);

      // Iniciar progreso
      let progressValue = 0;
      const progressMessages = [
        "Validando estructura del archivo...",
        "Verificando encabezados...",
        "Comprobando formato Excel...",
        "Analizando filas iniciales...",
        "Buscando posibles errores...",
        "Preparando vista previa...",
      ];

      let messageIndex = 0;
      const progressInterval = setInterval(() => {
        progressValue = Math.min(progressValue + 1, 99);

        // Cambiar mensaje cada 20% de progreso
        if (
          progressValue % 20 === 0 &&
          messageIndex < progressMessages.length - 1
        ) {
          messageIndex++;
        }

        updateProgress(
          progressValue,
          `${progressMessages[messageIndex]} ${progressValue}%`,
          0,
          0
        );

        if (progressValue > 70) {
          clearInterval(progressInterval);
        }
      }, 400);

      // Enviar al backend para procesar
      fetch("Controllers/procesar_previsualizacion_beneficios.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => {
          clearInterval(progressInterval);

          if (!response.ok) {
            throw new Error("Error en la respuesta del servidor");
          }
          return response.json();
        })
        .then((data) => {
          updateProgress(10, "Procesando resultados...", 0, 0);

          // Pequeña pausa para mostrar el progreso
          setTimeout(() => {
            // Completar la barra hasta 100% con animación
            let finalProgress = 10;
            const finalInterval = setInterval(() => {
              finalProgress = Math.min(finalProgress + 2, 100);

              let message = "";

              if (finalProgress > 85 && finalProgress < 96) {
                message = `Finalizando... ${finalProgress}%`;
              } else if (finalProgress > 94 && finalProgress > 99) {
                message = "¡Proceso completado!";
              } else {
                message = "Procesando archivo...";
              }

              updateProgress(finalProgress, message, 0, 0);

              if (finalProgress >= 100) {
                clearInterval(finalInterval);

                // Manejar respuesta
                if (data.status === "success") {
                  renderPreviewTable(data);
                  showStatus("success", "Archivo procesado correctamente");

                  // Mostrar alerta global si hay duplicados
                  if (
                    data.duplicates &&
                    (data.duplicates.cedula.length > 0 ||
                      data.duplicates.codigo.length > 0)
                  ) {
                    let alertMessage =
                      "<strong>Se encontraron datos duplicados:</strong><br>";

                    if (data.duplicates.cedula.length > 0) {
                      alertMessage += `- <strong>Cédulas duplicadas:</strong> `;
                      alertMessage += data.duplicates.cedula
                        .map(
                          (dup) =>
                            `${dup.valor} (filas: ${dup.filas.join(", ")})`
                        )
                        .join(", ");
                      alertMessage += "<br>";
                    }

                    if (data.duplicates.codigo.length > 0) {
                      alertMessage += `- <strong>Códigos duplicados:</strong> `;
                      alertMessage += data.duplicates.codigo
                        .map(
                          (dup) =>
                            `${dup.valor} (filas: ${dup.filas.join(", ")})`
                        )
                        .join(", ");
                      alertMessage += "<br>";
                    }

                    alertMessage +=
                      "Por favor corrija los datos duplicados antes de continuar.";
                    globalAlertText.innerHTML = alertMessage;
                    globalAlertContainer.style.display = "block";
                  }

                  // Mostrar errores de validación si existen
                  if (
                    data.validation_errors &&
                    data.validation_errors.length > 0
                  ) {
                    showValidationErrors(data.validation_errors);
                  }

                  // Si hay errores, deshabilitar botones
                  if (
                    (data.validation_errors &&
                      data.validation_errors.length > 0) ||
                    (data.duplicates &&
                      (data.duplicates.cedula.length > 0 ||
                        data.duplicates.codigo.length > 0))
                  ) {
                    btnPreview.disabled = true;
                    btnUpload.disabled = true;
                  } else {
                    btnPreview.disabled = false;
                    btnUpload.disabled = false;
                  }
                } else {
                  // Mostrar mensaje de error
                  showStatus(
                    "error",
                    data.message || "Error al procesar el archivo"
                  );

                  if (
                    data.validation_errors &&
                    data.validation_errors.length > 0
                  ) {
                    showValidationErrors(data.validation_errors);
                  } else {
                    showValidationErrors([data.message]);
                  }
                  btnPreview.disabled = true;
                  btnUpload.disabled = true;
                }
              }
            }, 400); // Actualizar cada 1/4 de segundo para animación final
          }, 600); // Pequeña pausa antes de comenzar la animación final
        })
        .catch((error) => {
          clearInterval(progressInterval);
          showStatus(
            "error",
            error.message || "Ocurrió un error al procesar el archivo"
          );
          updateProgress(0, "Error", 0, 0);
          console.error("Error:", error);

          showValidationErrors([error.message || "Error desconocido"]);
          btnPreview.disabled = true;
          btnUpload.disabled = true;
        });
    } else {
      showError(
        "Archivo no seleccionado",
        "Por favor, selecciona un archivo primero"
      );
    }
  });

  // Función genérica para mostrar errores de validación
  function showValidationErrors(errors) {
    if (errors.length > 0) {
      let errorMessage =
        "<strong>Se encontraron errores en el archivo:</strong><br><ul>";

      // Limitar a 10 errores para no saturar
      const maxErrors = 10;
      const displayedErrors = errors.slice(0, maxErrors);

      displayedErrors.forEach((error) => {
        errorMessage += `<li>${error}</li>`;
      });

      if (errors.length > maxErrors) {
        errorMessage += `<li>... y ${errors.length - maxErrors} más</li>`;
      }

      errorMessage += "</ul>";
      validationAlertText.innerHTML = errorMessage;
      validationAlertContainer.style.display = "block";
    } else {
      validationAlertContainer.style.display = "none";
    }
  }

  // Renderizar tabla de vista previa con datos (del backend)
  function renderPreviewTable(data) {
    // Limpiar tabla anterior
    previewTable.innerHTML = "";

    // Crear fila de encabezados
    let headerRow = "<tr>";
    data.headers.forEach((header) => {
      headerRow += `<th>${header}</th>`;
    });
    headerRow += "</tr>";
    previewTable.innerHTML = headerRow;

    // Variables para detectar duplicados
    const codigos = {};

    // Añadir filas de datos
    data.rows.forEach((row, rowIndex) => {
      const tr = document.createElement("tr");

      // Verificar errores en la fila (del backend)
      if (row.errores && row.errores.length > 0) {
        tr.classList.add("table-danger");
        tr.setAttribute("data-toggle", "tooltip");
        tr.setAttribute("title", "Esta fila contiene errores");
        btnPreview.disabled = true;
        btnUpload.disabled = true;
      }

      // Verificar duplicados para código
      if (row.data.codigo) {
        if (codigos[row.data.codigo]) {
          if (!tr.classList.contains("table-danger")) {
            tr.classList.add("table-danger");
            tr.setAttribute("data-toggle", "tooltip");
            tr.setAttribute("title", "Código duplicado");
          }
          codigos[row.data.codigo].push(rowIndex + 1);
        } else {
          codigos[row.data.codigo] = [rowIndex + 1];
        }
        btnPreview.disabled = true;
        btnUpload.disabled = true;
      }

      // Añadir celdas

      const camposBeneficios = [
        "codigo",
        "grupo",
        "beneficio",
        "fecha",
        "inversion",
        "facilitador",
        "tiempo",
        "duracion",
      ];

      camposBeneficios.forEach((header) => {
        const cellValue = row.data[header] || "";
        const td = document.createElement("td");
        td.textContent = cellValue;

        // Marcar celdas con errores
        if (row.errores && row.errores.some((e) => e.columna === header)) {
          td.classList.add("cell-error");
          td.setAttribute("data-toggle", "tooltip");
          const erroresColumna = row.errores
            .filter((e) => e.columna === header)
            .map((e) => e.mensaje);
          td.setAttribute("title", erroresColumna.join("\n"));
        }
        tr.appendChild(td);
      });

      previewTable.appendChild(tr);

      btnPreview.disabled = false;
      btnUpload.disabled = false;
    });

    // Mostrar contenedor de tabla
    previewTableContainer.style.display = "block";

    // Inicializar tooltips
    $('[data-toggle="tooltip"]').tooltip({
      trigger: "hover",
      placement: "top",
    });
  }

  // Botón cerrar vista previa
  closePreview.addEventListener("click", function () {
    previewContainer.style.display = "none";
  });

  // Mostrar error genérico con SweetAlert
  function showError(title, message) {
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
    globalAlertContainer.style.display = "none";
    validationAlertContainer.style.display = "none";
    btnPreview.disabled = true;
    btnUpload.disabled = true;
  }

  // Barra de progreso
  function updateProgress(percentage, message, processed, total) {
    uploadProgress.style.width = `${percentage}%`;
    statusText.textContent = message;

    // Cambiar color según el progreso
    uploadProgress.classList.remove(
      "bg-primary",
      "bg-warning",
      "bg-success",
      "bg-danger"
    );

    if (percentage > 75) {
      uploadProgress.classList.add("bg-success");
    } else if (percentage > 25) {
      uploadProgress.classList.add("bg-warning");
    } else if (percentage > 0) {
      uploadProgress.classList.add("bg-primary");
    } else {
      uploadProgress.classList.add("bg-danger");
    }

    if (percentage > 0) {
      progressContainer.style.display = "block";
    } else {
      progressContainer.style.display = "none";
    }
  }

  // Mostrar estado
  function showStatus(type, message = "") {
    const statusMap = {
      loading: "loadingStatus",
      error: "errorStatus",
      success: "successStatus",
    };

    // Ocultar todo
    Object.values(statusMap).forEach((id) => {
      document.getElementById(id).style.display = "none";
    });

    // Mostrar
    const statusElement = document.getElementById(statusMap[type]);
    if (statusElement) {
      statusElement.style.display = "flex";
      if (type === "error") {
        document.getElementById("errorText").textContent = message;
        btnPreview.disabled = true;
        btnUpload.disabled = true;
      } else if (type === "success") {
        document.getElementById("successText").textContent = message;
      }
    }
  }

  /* ================ Envío del formulario ===================
           ======== (carga real por POST hacia el backend) ========= */

  const form = document.getElementById("formCargaMasiva");
  form.addEventListener("submit", function (e) {
    e.preventDefault();

    if (fileInput.files.length > 0) {
      // Mostrar estados
      btnPreview.disabled = true;
      btnUpload.disabled = true;
      previewContainer.style.display = "block";
      previewTableContainer.style.display = "none";
      progressContainer.style.display = "block";
      showStatus("loading");
      updateProgress(0, "Preparando carga...", 0, 0);

      // Ocultar alertas previas
      globalAlertContainer.style.display = "none";
      validationAlertContainer.style.display = "none";

      const formData = new FormData(this);

      // Iniciar progreso
      let progressValue = 0;
      const progressMessages = [
        "Preparando datos...",
        "Validando estructura...",
        "Comprobando requisitos...",
        "Inicializando sistema...",
        "Listo para comenzar carga...",
      ];

      let messageIndex = 0;
      const progressInterval = setInterval(() => {
        progressValue = Math.min(progressValue + 1, 99);

        // Cambiar mensaje cada 20% de progreso
        if (
          progressValue % 20 === 0 &&
          messageIndex < progressMessages.length - 1
        ) {
          messageIndex++;
        }

        updateProgress(
          progressValue,
          `${progressMessages[messageIndex]} ${progressValue}%`,
          0,
          0
        );

        if (progressValue >= 70) {
          clearInterval(progressInterval);
        }
      }, 1000);

      const xhr = new XMLHttpRequest();

      // Evento de progreso (para archivos grandes)
      xhr.upload.addEventListener("progress", function (e) {
        if (e.lengthComputable) {
          // Calcular porcentaje real para que empiece desde 10%
          const realPercent = Math.round((e.loaded / e.total) * 60);
          const totalPercent = 10 + realPercent;

          let message = "Subiendo archivo...";
          if (totalPercent < 70) message = "Subiendo archivo...";
          else if (totalPercent < 90) message = "Procesando datos...";
          else message = "Finalizando...";

          updateProgress(totalPercent, `${message} ${totalPercent}%`, 0, 0);
        }
      });

      // Respuesta del servidor
      xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
          clearInterval(progressInterval);

          if (xhr.status === 200) {
            try {
              const response = JSON.parse(xhr.responseText);

              // Animación final más lenta
              let finalProgress = 90;
              const finalInterval = setInterval(() => {
                finalProgress = Math.min(finalProgress + 1, 100);

                const message =
                  finalProgress < 100
                    ? `Finalizando... ${finalProgress}%`
                    : "¡Carga completada!";

                updateProgress(finalProgress, message, 0, 0);

                if (finalProgress >= 100) {
                  clearInterval(finalInterval);

                  // Manejar respuesta
                  if (
                    response.status === "success" ||
                    response.status === "error"
                  ) {
                    // Construir tabla de resumen
                    let summaryHtml = `
                                            <div class="table-responsive mt-3">
                                                <table class="preview-table">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Operación</th>
                                                            <th class="text-center">Cantidad</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Nuevos registros creados</td>
                                                            <td class="text-center">${
                                                              response.summary
                                                                .new || 0
                                                            }
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Registros actualizados</td>
                                                            <td class="text-center">${
                                                              response.summary
                                                                .updated || 0
                                                            }
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Registros duplicados (sin cambios)</td>
                                                            <td class="text-center">${
                                                              response.summary
                                                                .duplicates || 0
                                                            }
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Errores durante la carga</td>
                                                            ${
                                                              response.summary
                                                                .errors > 0
                                                                ? `<td class="text-center text-danger">${response.summary.errors}</td>`
                                                                : `<td class="text-center">${response.summary.errors}</td>`
                                                            }
                                                        </tr>
                                                        <tr class="table-info">
                                                            <td><strong>Total procesados</strong></td>
                                                            <td class="text-center"><strong>${
                                                              response.summary
                                                                .total || 0
                                                            }</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        `;

                    // Detalles adicionales
                    let detailsHtml = "";

                    // Mensaje principal
                    let mainMessage =
                      response.message ||
                      (response.status === "success"
                        ? "Carga completada con éxito"
                        : "Se encontraron observaciones durante la carga");

                    // Detalles de errores
                    if (
                      response.validation_errors &&
                      response.validation_errors.length > 0
                    ) {
                      detailsHtml += `<div class="mt-3">
                                                <h6>Errores de validación:</h6>
                                                <ul class="text-danger small pl-3">`;

                      response.validation_errors
                        .slice(0, 5)
                        .forEach((error) => {
                          detailsHtml += `<li>${error}</li>`;
                        });

                      if (response.validation_errors.length > 5) {
                        detailsHtml += `<li>... y ${
                          response.validation_errors.length - 5
                        } más</li>`;
                      }

                      detailsHtml += `</ul></div>`;
                    }

                    // Detalles de duplicados
                    if (response.duplicates) {
                      let duplicatesHtml = "";

                      if (
                        response.duplicates.cedula &&
                        response.duplicates.cedula.length > 0
                      ) {
                        duplicatesHtml += `<div class="mt-2">
                                                    <strong>Cédulas duplicadas:</strong>
                                                    <ul class="small pl-3">`;

                        response.duplicates.cedula.forEach((dup) => {
                          duplicatesHtml += `<li>${
                            dup.valor
                          } (filas: ${dup.filas.join(", ")})</li>`;
                        });

                        duplicatesHtml += `</ul></div>`;
                      }

                      if (
                        response.duplicates.codigo &&
                        response.duplicates.codigo.length > 0
                      ) {
                        duplicatesHtml += `<div class="mt-2">
                                                    <strong>Códigos duplicados:</strong>
                                                    <ul class="small pl-3">`;

                        response.duplicates.codigo.forEach((dup) => {
                          duplicatesHtml += `<li>${
                            dup.valor
                          } (filas: ${dup.filas.join(", ")})</li>`;
                        });

                        duplicatesHtml += `</ul></div>`;
                      }

                      if (
                        response.duplicates.correo &&
                        response.duplicates.correo.length > 0
                      ) {
                        duplicatesHtml += `<div class="mt-2">
                                                    <strong>Correos duplicados:</strong>
                                                    <ul class="small pl-3">`;

                        response.duplicates.correo.forEach((dup) => {
                          duplicatesHtml += `<li>${
                            dup.valor
                          } (filas: ${dup.filas.join(", ")})</li>`;
                        });

                        duplicatesHtml += `</ul></div>`;
                      }

                      if (duplicatesHtml) {
                        detailsHtml += `<div class="mt-3">
                                                    <h6>Datos duplicados encontrados:</h6>
                                                    ${duplicatesHtml}
                                                </div>`;
                      }
                    }

                    // Detalles de errores de inserción
                    if (
                      response.insert_errors &&
                      response.insert_errors.length > 0
                    ) {
                      detailsHtml += `<div class="mt-3">
                                                <h6>Errores en base de datos:</h6>
                                                <ul class="text-danger small pl-3">`;

                      response.insert_errors.slice(0, 5).forEach((error) => {
                        detailsHtml += `<li>${error}</li>`;
                      });

                      if (response.insert_errors.length > 5) {
                        detailsHtml += `<li>... y ${
                          response.insert_errors.length - 5
                        } más</li>`;
                      }

                      detailsHtml += `</ul></div>`;
                    }

                    // Determinar ícono y título
                    let title, icon;
                    if (response.status === "success") {
                      title = "¡Carga completada!";
                      icon = "success";
                      showStatus("success", "Archivo procesado correctamente");
                    } else {
                      title = "Observaciones en la carga";
                      icon = response.summary.errors > 0 ? "error" : "warning";
                      showStatus(
                        "error",
                        response.message || "Error al procesar el archivo"
                      );
                    }

                    // Mostrar SweetAlert unificado
                    Swal.fire({
                      icon: icon,
                      title: title,
                      html: `<div class="text-left">
                                    <p>${mainMessage}</p>
                                    ${summaryHtml}
                                    ${detailsHtml}
                                </div>`,
                      showCancelButton:
                        response.detailed_data &&
                        response.detailed_data.length > 0,
                      focusConfirm: false,
                      confirmButton: "Aceptar",
                      cancelButtonText: `<i class="fa-solid fa-download"></i> Descargar Detalles`,
                      cancelButtonAriaLabel: "Thumbs up, great!",
                      width: "400px",
                      customClass: {
                        popup: "text-left",
                        htmlContainer: "text-left",
                      },
                    }).then((result) => {
                      if (result.isConfirmed) {
                        if (response.status === "success") {
                          resetFileInput();
                          previewContainer.style.display = "none";
                        }
                      } else if (result.dismiss === Swal.DismissReason.cancel) {
                        generateAndDownloadErrorCSV(response);
                      }
                    });
                  }
                }
              }, 600);
            } catch (e) {
              showStatus("error", "Error procesando respuesta");
              console.error("Error parsing response:", e);
              showValidationErrors([
                "Error al procesar la respuesta del servidor",
              ]);
            }
          } else {
            showStatus("error", `Error de servidor: ${xhr.status}`);
            updateProgress(0, "Error de conexión", 0, 0);
            showValidationErrors([`Error de servidor: ${xhr.status}`]);
          }

          // Rehabilitar botones solo si hay un error (para permitir reintentar)
          btnPreview.disabled = false;
          btnUpload.disabled = false;
        }
      };

      // Manejar errores de red
      xhr.onerror = function () {
        clearInterval(progressInterval);
        showStatus("error", "Error de red");
        updateProgress(0, "Error de conexión", 0, 0);
        showValidationErrors([
          "Error de red al intentar conectar con el servidor",
        ]);
        btnPreview.disabled = false;
        btnUpload.disabled = false;
      };

      // Enviar la petición
      xhr.open("POST", "Controllers/procesar_carga_beneficios.php", true);
      xhr.send(formData);
    } else {
      showStatus("error", "No se seleccionó ningún archivo");
      btnPreview.disabled = false;
      btnUpload.disabled = false;
    }
  });
  function generateAndDownloadErrorCSV(response) {
    if (!response.detailed_data || response.detailed_data.length === 0) {
      Swal.fire({
        icon: "warning",
        title: "Datos no disponibles",
        text: "No se encontraron datos detallados para descargar",
        confirmButtonColor: "#3498db",
      });
      return;
    }

    // Crear contenido CSV
    const headers = Object.keys(response.detailed_data[0].datos || {});
    headers.push("Estado", "Errores");

    let csvContent = headers.join(",") + "\r\n";

    response.detailed_data.forEach((item) => {
      const row = [];

      // Añadir datos originales
      headers.slice(0, -2).forEach((header) => {
        let value = item.datos[header] || "";

        // Escapar comillas y saltos de línea
        if (typeof value === "string") {
          value = value.replace(/"/g, '""');
          if (
            value.includes(",") ||
            value.includes("\n") ||
            value.includes("\r")
          ) {
            value = `"${value}"`;
          }
        }
        row.push(value);
      });

      // Añadir estado y errores
      row.push(item.estado);
      row.push(`"${(item.errores || "").replace(/"/g, '""')}"`);

      csvContent += row.join(",") + "\r\n";
    });

    // Crear y descargar archivo
    const blob = new Blob(["\uFEFF" + csvContent], {
      type: "text/csv;charset=utf-8;",
    });
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);

    link.href = url;
    link.download = `detalle_carga_${new Date()
      .toISOString()
      .slice(0, 10)}.csv`;
    document.body.appendChild(link);
    link.click();

    // Limpiar
    setTimeout(() => {
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    }, 100);
  }
});

// Genera descarga de Excel de ejemplo
function descargaPlantilla() {
  const enlace = document.createElement("a");
  enlace.href = "archivos/plantilla_cargue_masivo_beneficios.xlsx";
  enlace.download = "plantilla_cargue_masivo_beneficios.xlsx";
  document.body.appendChild(enlace);
  enlace.click();
  document.body.removeChild(enlace);
}
