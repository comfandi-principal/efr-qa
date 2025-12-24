<?php
date_default_timezone_set('America/Bogota');
include("conecta.php");

// Vaciar la tabla antes de cargar
$conexion->query("TRUNCATE TABLE novedadcontrato");

/**
 * Normaliza meses en español y convierte una fecha a 'Y-m-d'.
 * Devuelve NULL si no se puede convertir.
 */
function parseFecha($fechaRaw) {
    if (!isset($fechaRaw)) return NULL;
    $fecha = trim((string)$fechaRaw);
    if ($fecha === '') return NULL;

    $fecha = str_replace(['/', '\\', '.', ','], '-', $fecha);
    $fecha = preg_replace('/\s+/', ' ', $fecha);
    $fecha = strtolower($fecha);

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
    if ($ts === false || $ts <= 0) {
        $formatos = ['j-M-y','d-M-y','j-M-Y','d-M-Y','Y-m-d','d-m-Y','d-m-y'];
        foreach ($formatos as $f) {
            $dt = DateTime::createFromFormat($f, $fecha);
            if ($dt !== false) {
                $errors = DateTime::getLastErrors();
                if ($errors['warning_count'] == 0 && $errors['error_count'] == 0) {
                    return $dt->format('Y-m-d');
                }
            }
        }
        return NULL;
    }
    return date('Y-m-d', $ts);
}

// Procesamiento del CSV
if (isset($_FILES['csvFile']) && $_FILES['csvFile']['error'] == 0) {
    $file = $_FILES['csvFile']['tmp_name'];

    $handle = fopen($file, "r");
    if ($handle === FALSE) {
        echo "<div class='alert alert-danger'>No se pudo abrir el archivo CSV.</div>";
        exit;
    }

    // Detectar delimitador (coma, punto y coma, tabulador)
    $firstLine = fgets($handle);
    rewind($handle);
    $delimiter = ",";
    if (substr_count($firstLine, ";") > substr_count($firstLine, ",")) {
        $delimiter = ";";
    } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ",")) {
        $delimiter = "\t";
    }

    $inserted = 0;
    $errors = [];
    $rowNumber = 0;

    while (($data = fgetcsv($handle, 10000, $delimiter)) !== FALSE) {
        $rowNumber++;

        // Saltar encabezado
        if ($rowNumber == 1 && isset($data[0]) && strtoupper(trim($data[0])) == 'CODIGO') {
            continue;
        }

        // Validar columnas
        if (count($data) < 9) {
            $errors[] = "Fila $rowNumber: Columnas insuficientes (" . count($data) . ").";
            continue;
        }

        // Extraer columnas
        $raw_fechaini = $data[2] ?? '';
        $raw_fechafin = $data[3] ?? '';

        $codigo       = isset($data[0]) && $data[0] !== '' ? intval($data[0]) : NULL;
        $cedula       = isset($data[1]) && $data[1] !== '' ? $conexion->real_escape_string($data[1]) : NULL;
        $fechaini     = parseFecha($raw_fechaini);
        $fechafin     = parseFecha($raw_fechafin);

        if ($fechaini === NULL) {
            $errors[] = "Fila $rowNumber: Fecha inicio inválida ('$raw_fechaini').";
        }
        if ($fechafin === NULL) {
            $errors[] = "Fila $rowNumber: Fecha fin inválida ('$raw_fechafin'). Fila omitida.";
            continue;
        }

        $motivo       = isset($data[4]) && is_numeric($data[4]) ? intval($data[4]) : NULL;
        $tipocontrato = isset($data[5]) && is_numeric($data[5]) ? intval($data[5]) : NULL;
        $sociedad     = isset($data[6]) && $data[6] !== '' ? $conexion->real_escape_string($data[6]) : NULL;
        $estado       = isset($data[8]) && $data[8] !== '' ? $conexion->real_escape_string($data[8]) : NULL;

        // Validación del nombre
        $nombre = NULL;
        if (isset($data[7]) && $data[7] !== '') {
            $tmpNombre = $conexion->real_escape_string($data[7]);
            if (preg_match('/^[A-Za-z0-9\s\.\-]+$/', $tmpNombre)) {
                $nombre = $tmpNombre;
            } else {
                $errors[] = "Fila $rowNumber: Nombre con caracteres especiales omitido ('$tmpNombre').";
            }
        }

        // Insertar
        $sql = "INSERT INTO novedadcontrato 
                   (codigo, cedula, fechainicio, fechafin, motivo, tipocontrato, sociedad, nombre, estado)
                VALUES (
                   " . ($codigo !== NULL ? $codigo : "NULL") . ",
                   " . ($cedula !== NULL ? "'$cedula'" : "NULL") . ",
                   " . ($fechaini !== NULL ? "'$fechaini'" : "NULL") . ",
                   " . ($fechafin !== NULL ? "'$fechafin'" : "NULL") . ",
                   " . ($motivo !== NULL ? $motivo : "NULL") . ",
                   " . ($tipocontrato !== NULL ? $tipocontrato : "NULL") . ",
                   " . ($sociedad !== NULL ? "'$sociedad'" : "NULL") . ",
                   " . ($nombre !== NULL ? "'$nombre'" : "NULL") . ",
                   " . ($estado !== NULL ? "'$estado'" : "NULL") . "
                )";

        if ($conexion->query($sql)) {
            $inserted++;
        } else {
            $errors[] = "Fila $rowNumber: " . $conexion->error;
        }
    }

    fclose($handle);

    // Resumen
    echo "<div class='alert alert-success'>Se insertaron correctamente $inserted registros.</div>";
    if (count($errors) > 0) {
        echo "<div class='alert alert-warning'><strong>Errores / advertencias:</strong><ul>";
        foreach ($errors as $err) {
            echo "<li>" . htmlspecialchars($err) . "</li>";
        }
        echo "</ul></div>";
    }
} else {
    echo "<div class='alert alert-danger'>No se recibió ningún archivo o hubo un error al subirlo.</div>";
}
?>
