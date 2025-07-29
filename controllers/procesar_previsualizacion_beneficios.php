<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

// Aumentar límites para archivos grandes
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300); // 5 minutos

// Incluir SimpleXLSX
require_once '../Helpers/SimpleXLSX.php';

// Usar el namespace correcto
use Shuchkin\SimpleXLSX;

$response = [
    'status' => 'error',
    'message' => '',
    'headers' => [],
    'normalized_headers' => [],
    'rows' => [],
    'rowCount' => 0,
    'duplicates' => [
        'codigo' => [] // Solo necesitamos duplicados en código
    ],
    'validation_errors' => []
];

try {
    // Validar si se envió un archivo
    if (!isset($_FILES['archivo'])) {
        throw new Exception('No se recibió ningún archivo');
    }
    $file = $_FILES['archivo'];

    // Validar errores de subida
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al subir el archivo: ' . $file['error']);
    }

    // Validar extensión
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $validExtensions = ['xlsx'];
    if (!in_array(strtolower($ext), $validExtensions)) {
        throw new Exception('Solo se permiten archivos Excel (.xlsx)');
    }

    // Validar tamaño
    if ($file['size'] > 10 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande (máximo 10MB)');
    }

    // Cargar archivo Excel con SimpleXLSX
    $xlsx = SimpleXLSX::parse($file['tmp_name']);

    if (!$xlsx) {
        throw new Exception('Error al leer el archivo: ' . SimpleXLSX::parseError());
    }

    // Obtener la primera hoja
    $sheetIndex = 0;
    $rows = $xlsx->rows($sheetIndex);

    // Verificar si está vacío
    if (count($rows) === 0) {
        throw new Exception('El archivo Excel está vacío');
    }

    // Obtener encabezados (primera fila)
    $headers = array_shift($rows);
    $normalizedHeaders = array_map(function ($header) {
        return trim(mb_strtolower($header));
    }, $headers);

    // Nuevos campos requeridos
    $requiredColumns = [
        'codigo',
        'grupo',
        'beneficio',
        'fecha',
        'inversion',
        'facilitador',
        'tiempo',
        'duracion'
    ];

    // Verificar columnas faltantes
    $missingColumns = [];
    foreach ($requiredColumns as $col) {
        if (!in_array($col, $normalizedHeaders)) {
            $missingColumns[] = $col;
        }
    }

    if (!empty($missingColumns)) {
        throw new Exception('Faltan las siguientes columnas requeridas: ' . implode(', ', $missingColumns));
    }

    // Configurar respuesta
    $response['headers'] = $headers;
    $response['normalized_headers'] = $normalizedHeaders;

    // Array para detectar duplicados solo en 'codigo'
    $codigos = [];

    // Procesar filas
    $rowCount = 0;
    $maxRows = 300; // Límite de filas para previsualización
    $erroresGenerales = [];

    foreach ($rows as $rowIndex => $row) {
        if ($rowCount >= $maxRows) break;

        // Saltar filas vacías
        if (empty(array_filter($row))) continue;

        // Asociar datos con cabeceras
        $rowData = [];
        foreach ($normalizedHeaders as $index => $header) {
            $value = isset($row[$index]) ? trim($row[$index]) : '';
            $rowData[$header] = $value;
            if ($header === 'fecha') {
                error_log("Fila $rowIndex - Fecha: " . $value . " - Longitud: " . strlen($value));
            }
        }

        $erroresFila = [];

        // Validar cada campo requerido
        foreach ($requiredColumns as $col) {
            if (!isset($rowData[$col]) || trim($rowData[$col]) === '') {
                $erroresFila[] = ['columna' => $col, 'mensaje' => 'Campo obligatorio'];
                $erroresGenerales[] = "Fila " . ($rowIndex + 2) . ": $col es obligatorio";
            }
        }

        // Validación numérica para inversión
        if (isset($rowData['inversion']) && !is_numeric($rowData['inversion'])) {
            $erroresFila[] = ['columna' => 'inversion', 'mensaje' => 'Debe ser numérico'];
            $erroresGenerales[] = "Fila " . ($rowIndex + 2) . ": Inversión debe ser numérica";
        }

        // Validación de tiempo
        $tiemposValidos = ['horas', 'dias', 'semanas', 'meses'];
        if (isset($rowData['tiempo']) && !in_array(strtolower($rowData['tiempo']), $tiemposValidos)) {
            $erroresFila[] = ['columna' => 'tiempo', 'mensaje' => 'Valor inválido (horas/dias/semanas/meses)'];
            $erroresGenerales[] = "Fila " . ($rowIndex + 2) . ": Tiempo inválido";
        }

        // Validación de duración (debe ser entero)
        if (isset($rowData['duracion']) && !ctype_digit($rowData['duracion'])) {
            $erroresFila[] = ['columna' => 'duracion', 'mensaje' => 'Debe ser entero positivo'];
            $erroresGenerales[] = "Fila " . ($rowIndex + 2) . ": Duración debe ser entero";
        }

        // Validaciones básicas
        // 1. Código: debe ser numérico
        if (isset($rowData['codigo']) && !is_numeric($rowData['codigo'])) {
            $erroresFila[] = ['columna' => 'codigo', 'mensaje' => 'Debe ser numérico'];
            $erroresGenerales[] = "Fila " . ($rowIndex + 2) . ": Código debe ser numérico";
        }

        // 2. Fecha: debe tener formato válido (d/m/Y)
        if (isset($rowData['fecha']) && $rowData['fecha'] !== '') {
            $fechaStr = trim($rowData['fecha']);
            $formatos = [
                'd/m/Y',
                'd/m/Y H:i:s',
                'd/m/Y H:i',
                'd-m-Y',
                'd-m-Y H:i:s',
                'd-m-Y H:i',
                'Y-m-d',
                'Y-m-d H:i:s',
                'Y-m-d H:i',
                'm/d/Y',
                'm/d/Y H:i:s',
                'm/d/Y H:i'
            ];
            $fechaValida = false;
            $date = null;

            foreach ($formatos as $formato) {
                $date = DateTime::createFromFormat($formato, $fechaStr);
                if ($date && $date->format($formato) === $fechaStr) {
                    $fechaValida = true;
                    break;
                }
            }

            // Si no coincide, intentar formato ISO con hora
            if (!$fechaValida) {
                if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $fechaStr)) {
                    $date = DateTime::createFromFormat('Y-m-d H:i:s', $fechaStr);
                    $fechaValida = ($date !== false);
                }
            }

            // Si aún no es válida, intentar interpretar como fecha libre
            if (!$fechaValida) {
                $timestamp = strtotime($fechaStr);
                if ($timestamp !== false) {
                    $date = new DateTime("@$timestamp");
                    $fechaValida = true;
                }
            }

            if (!$fechaValida) {
                $erroresFila[] = ['columna' => 'fecha', 'mensaje' => 'Formato inválido (ej: DD/MM/YYYY)'];
                $erroresGenerales[] = "Fila " . ($rowIndex + 2) . ": Formato de fecha inválido: " . $fechaStr;
            } else {
                // Normalizar a formato de fecha simple para visualización
                $rowData['fecha'] = $date->format('d/m/Y');
            }
        }

        // Detectar duplicados solo para 'codigo'
        if (!empty($rowData['codigo'])) {
            $codigo = $rowData['codigo'];
            if (!isset($codigos[$codigo])) {
                $codigos[$codigo] = [];
            }
            $codigos[$codigo][] = $rowIndex + 2;
        }

        // Guardar fila
        $response['rows'][] = [
            'data' => $rowData,
            'errores' => $erroresFila
        ];

        $rowCount++;
    }

    $response['rowCount'] = $rowCount;

    // Agregar duplicados a la respuesta (solo para código)
    foreach ($codigos as $codigo => $filas) {
        if (count($filas) > 1) {
            $response['duplicates']['codigo'][] = [
                'valor' => $codigo,
                'filas' => $filas
            ];
        }
    }

    // Agregar errores generales a la respuesta
    $response['validation_errors'] = $erroresGenerales;

    // Si no hay errores, marcar como éxito
    if (empty($erroresGenerales)) {
        $response['status'] = 'success';
        $response['message'] = 'Archivo procesado correctamente';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Se encontraron errores en el archivo';
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    $response['validation_errors'] = [$e->getMessage()];
}

echo json_encode($response);
