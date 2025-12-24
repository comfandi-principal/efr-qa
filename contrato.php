<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargar Contratos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">Carga de Contratos</h3>

    <form id="uploadForm" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="csvFile" class="form-label">Seleccione archivo CSV</label>
            <input class="form-control" type="file" id="csvFile" name="csvFile" required>
        </div>
        <button type="submit" class="btn btn-primary">Cargar</button>
    </form>

    <!-- Spinner -->
    <div id="spinner" class="text-center mt-4 d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Procesando...</span>
        </div>
        <p class="mt-2">Procesando, por favor espere...</p>
    </div>

    <!-- Resultado -->
    <div id="resultado" class="mt-4"></div>
</div>

<script>
document.getElementById("uploadForm").addEventListener("submit", async function(e){
    e.preventDefault();

    const formData = new FormData(this);
    const spinner = document.getElementById("spinner");
    const resultado = document.getElementById("resultado");

    resultado.innerHTML = "";
    spinner.classList.remove("d-none");

    try {
        const response = await fetch("cargar_contratos.php", {
            method: "POST",
            body: formData
        });

        const text = await response.text();
        resultado.innerHTML = `<div class="alert alert-info">${text}</div>`;
    } catch (err) {
        resultado.innerHTML = `<div class="alert alert-danger">Error: ${err.message}</div>`;
    } finally {
        spinner.classList.add("d-none");
    }
});
</script>
</body>
</html>
