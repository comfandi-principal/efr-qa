<?php
date_default_timezone_set('America/Bogota');
ini_set('display_errors', 1);
error_reporting(E_ALL);
set_time_limit(0);

include("conecta.php");

// Verificar conexión
if (!$conexion || $conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 🔹 Función para normalizar fechas con meses en español
function parseFecha($fechaRaw) {
    if (!isset($fechaRaw)) return null;
    $fecha = trim((string)$fechaRaw);
    if ($fecha === '') return null;

    // Normalizar separadores
    $fecha = str_replace(['/', '\\', '.', ','], '-', $fecha);
    $fecha = preg_replace('/\s+/', ' ', $fecha);
    $fecha = strtolower($fecha);

    // Reemplazo meses en español -> inglés
    $map = [
        'enero'=>'jan','ene'=>'jan',
        'febrero'=>'feb','feb'=>'feb',
        'marzo'=>'mar','mar'=>'mar',
        'abril'=>'apr','abr'=>'apr',
        'mayo'=>'may','may'=>'may',
        'junio'=>'jun','jun'=>'jun',
        'julio'=>'jul','jul'=>'jul',
        'agosto'=>'aug','ago'=>'aug',
        'septiembre'=>'sep','setiembre'=>'sep','sep'=>'sep','set'=>'sep',
        'octubre'=>'oct','oct'=>'oct',
        'noviembre'=>'nov','nov'=>'nov',
        'diciembre'=>'dec','dic'=>'dec'
    ];
    foreach ($map as $es => $en) {
        $fecha = preg_replace('/\b' . preg_quote($es, '/') . '\b/u', $en, $fecha);
    }

    $ts = @strtotime($fecha);
    if ($ts === false || $ts <= 0) return null;

    return date('Y-m-d', $ts);
}

// Limpiar la tabla antes de cargar (opcional)
$conexion->query("TRUNCATE TABLE contratos");

// Validar si se cargó el archivo
if (isset($_FILES['csvFile']) && $_FILES['csvFile']['error'] === 0) {
    $fileTmp = $_FILES['csvFile']['tmp_name'];

    if (($handle = fopen($fileTmp, "r")) !== false) {
        $row = 0;

        while (($data = fgetcsv($handle, 10000, ";")) !== false) {
            $row++;
            if ($row == 1) continue; // Saltar encabezado

            // Mapear columnas
            $codigo                     = trim($data[0] ?? '');
            $cedula                     = trim($data[1] ?? '');
            $nombre                     = trim($data[2] ?? '');
            $cencos                     = trim($data[3] ?? '');
            $fecha_ingreso              = trim($data[4] ?? null);
            $fecha_ini_ultprorroga      = trim($data[5] ?? null);
            $fecha_terminacion_ultprorroga = trim($data[6] ?? null);
            $fechini                    = trim($data[7] ?? null);
            $codcargo                   = trim($data[8] ?? '');
            $nomcargo                   = trim($data[9] ?? '');
            $tipo_contrato              = trim($data[10] ?? '');
            $nombre_tipo_contrato       = trim($data[11] ?? '');
            $motivopro                  = trim($data[12] ?? '');
            $motivoprorroga             = trim($data[13] ?? '');
            $sodcond                    = trim($data[14] ?? '');
            $nomsod                     = trim($data[15] ?? '');
            $codjefe                    = trim($data[16] ?? '');
            $jefenom                    = trim($data[17] ?? '');
            $direccion                  = trim($data[18] ?? '');
            $jefatura                   = trim($data[19] ?? '');
            $gerencia                   = trim($data[20] ?? '');
            $coord                      = trim($data[21] ?? '');
            $punto                      = trim($data[22] ?? '');
            $dependencia                = trim($data[23] ?? '');
            $fechavenplanta             = trim($data[24] ?? null);
            $tipoplaza                  = trim($data[25] ?? '');
            $nomplanta                  = trim($data[26] ?? '');
            $observacion                = trim($data[27] ?? '');

            // Preparar consulta segura
            $stmt = $conexion->prepare("INSERT INTO contratos (
                    codigo, cedula, nombre, cencos, fecha_ingreso, fecha_ini_ultprorroga,
                    fecha_terminacion_ultprorroga, fechini, codcargo, nomcargo, tipo_contrato, nombre_tipo_contrato,
                    motivopro, motivoprorroga, sodcond, nomsod, codjefe, jefenom, direccion, jefatura,
                    gerencia, coord, punto, dependencia, fechavenplanta, tipoplaza, nomplanta, observacion
                ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

            $stmt->bind_param(
                "isssssssssssssssssssssssssss",
                $codigo, $cedula, $nombre, $cencos, $fecha_ingreso, $fecha_ini_ultprorroga,
                $fecha_terminacion_ultprorroga, $fechini, $codcargo, $nomcargo, $tipo_contrato, $nombre_tipo_contrato,
                $motivopro, $motivoprorroga, $sodcond, $nomsod, $codjefe, $jefenom, $direccion, $jefatura,
                $gerencia, $coord, $punto, $dependencia, $fechavenplanta, $tipoplaza, $nomplanta, $observacion
            );

            if (!$stmt->execute()) {
                echo "Error en fila $row: " . $stmt->error . "<br>";
            }
        }

        fclose($handle);
        echo "<div class='alert alert-success'>Carga finalizada correctamente.</div>";
    } else {
        echo "<div class='alert alert-danger'>No se pudo abrir el archivo.</div>";
    }
} else {
    echo "<div class='alert alert-danger'>No se subió ningún archivo válido.</div>";
}
?>
