<?php
error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");

$cli = $_SESSION['cli'];
if (!isset($cli)) {
    header("Location: login.php");
    exit();
}

$fecha1 = $_POST["fecha1"] ?? null;
$fecha2 = $_POST["fecha2"] ?? null;

// ---------------------------------------------------
// SI SE ENVÍA EL FORMULARIO → GENERAR CSV
// ---------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $f1 = mysqli_real_escape_string($conexion, $fecha1);
    $f2 = mysqli_real_escape_string($conexion, $fecha2);

   $sqlper = "CALL GUINFORPERMISOS('$f1','$f2','A')";

if (!$conexion->query($sqlper)) {
    echo "Error en la consulta: " . $conexion->error;
} 

$conexion->next_result();


    $sql = "SELECT codigo,cedula,nombres,ausentismo,unidades,fechainicio,fechafin
         FROM reportepermisos
        WHERE ausentismo IS NOT NULL
        ORDER BY ausentismo,nombres ASC";

    $result = $conexion->query($sql);

    $arreglo = [];
    while ($row = $result->fetch_assoc()) {
        $arreglo[] = $row;
    }

    $fechaExport = date('d-m-Y_H-i-s');
    $filename = "reportes/ausentismo.csv";

    $cab = "CODIGO;CEDULA;NOMBRE;CODIGO_AUSENTISMO;UNIDADES;FECHAINICIO;FECHAFIN" . PHP_EOL;

    file_put_contents($filename, $cab);

    foreach ($arreglo as $fila) {
        file_put_contents($filename, implode(";", $fila) . PHP_EOL, FILE_APPEND);
    }

    if (file_exists($filename)) {
        header('Content-Description: File Transfer');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="ausentismo-$fechaExport.csv"');
        header('Content-Length: ' . filesize($filename));
        flush();
        readfile($filename);
        exit();
    }
}



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">
    <title>Somos EFR</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        #spinner {
            display: none;
        }
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            height: 70px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <?php include('nav.php'); ?>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="text-center mb-4">Gestión de beneficios efr</h2>

    <form method="POST" id="formExport">

        <div class="row g-3 justify-content-center">

            <div class="col-md-3">
                <label class="form-label">Fecha inicial</label>
                <input name="fecha1" type="date" class="form-control" value="<?= $fecha1 ?>" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Fecha final</label>
                <input name="fecha2" type="date" class="form-control" value="<?= $fecha2 ?>" required>
            </div>


            <div class="col-md-4 mt-3 text-center">
                <button id="btnDescargar" type="button" class="btn btn-primary w-100">
                    <span id="btnText">📥 Descargar reporte</span>
                </button>
            </div>

        </div>
    </form>

    <!-- SPINNER -->
    <div id="spinner" class="text-center mt-3">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;"></div>
        <p class="fw-bold mt-2">Generando archivo...</p>
    </div>

</div>

<footer class="bg-light text-center p-3">
    <p>gocs © Santiago de Cali - Valle del Cauca - <?= date("d M Y") ?></p>
</footer>

<script>
document.getElementById("btnDescargar").addEventListener("click", async () => {

    const spinner = document.getElementById("spinner");
    const btn = document.getElementById("btnDescargar");

    spinner.style.display = "block";
    btn.disabled = true;

    let formData = new FormData(document.getElementById("formExport"));

    try {
        const response = await fetch("", {
            method: "POST",
            body: formData
        });

        if (!response.ok) {
            alert("Error generando archivo.");
            spinner.style.display = "none";
            btn.disabled = false;
            return;
        }

        // Convertir a blob
        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);

        // Crear enlace de descarga
        const a = document.createElement("a");
        a.href = url;
        a.download = "reporte.csv";
        document.body.appendChild(a);
        a.click();
        a.remove();

        window.URL.revokeObjectURL(url);

    } catch (error) {
        console.error(error);
        alert("Error inesperado en la descarga.");
    }

    spinner.style.display = "none";
    btn.disabled = false;
});
</script>


</body>
</html>
