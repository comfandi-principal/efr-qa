<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => '',
    'total' => 0,
    'processed' => 0,
    'errors' => []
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
    if (strtolower($ext) !== 'csv') {
        throw new Exception('Solo se permiten archivos CSV');
    }

    // Validar tamaño
    if ($file['size'] > 10 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande (máximo 10MB)');
    }

    // Contar total de filas
    $filePath = $file['tmp_name'];
    $totalRows = count(file($filePath)) - 1; // Excluir encabezados
    $response['total'] = $totalRows;

    // Abrir el archivo CSV
    if (($handle = fopen($filePath, 'r')) === false) {
        throw new Exception('No se pudo abrir el archivo CSV');
    }

    // Leer cabeceras
    if (($headers = fgetcsv($handle)) === false) {
        throw new Exception('El archivo CSV está vacío');
    }

    // Normalizar cabeceras
    $normalizedHeaders = array_map(function($header) {
        return trim(mb_strtolower($header));
    }, $headers);

    // Columnas requeridas
    $requiredColumns = [
        'cedula', 
        'codigo', 
        'nombre completo', 
        'direccion', 
        'gerencia', 
        'jefatura', 
        'coordinacion', 
        'codigo lider'
    ];

    // Verificar columnas faltantes
    $missingColumns = [];
    foreach ($requiredColumns as $col) {
        if (!in_array($col, $normalizedHeaders)) {
            $missingColumns[] = $col;
        }
    }

    if (!empty($missingColumns)) {
        throw new Exception('Faltan las siguientes columnas: ' . implode(', ', $missingColumns));
    }

    // Procesar filas
    $rowCount = 0;
    $batchSize = 100; // Tamaño de lote para mostrar progreso
    $validRows = 0;
    $errors = [];
    $cedulas = [];
    $codigos = [];

    while (($data = fgetcsv($handle)) !== false) {
        $rowCount++;
        $rowData = [];
        $rowErrors = [];

        // Asociar datos con cabeceras normalizadas
        foreach ($normalizedHeaders as $index => $header) {
            $value = isset($data[$index]) ? trim($data[$index]) : '';
            $rowData[$header] = $value;
        }

        // Validar cédula
        if (empty($rowData['cedula'])) {
            $rowErrors[] = 'Cédula es obligatoria (fila ' . $rowCount . ')';
        } elseif (!is_numeric($rowData['cedula'])) {
            $rowErrors[] = 'Cédula debe contener solo números (fila ' . $rowCount . ')';
        } elseif (!preg_match('/^\d{1,12}$/', $rowData['cedula'])) {
            $rowErrors[] = 'Cédula debe tener máximo 12 dígitos (fila ' . $rowCount . ')';
        } elseif (in_array($rowData['cedula'], $cedulas)) {
            $rowErrors[] = 'Cédula duplicada: ' . $rowData['cedula'] . ' (fila ' . $rowCount . ')';
        } else {
            $cedulas[] = $rowData['cedula'];
        }

        // Validar código
        if (empty($rowData['codigo'])) {
            $rowErrors[] = 'Código es obligatorio (fila ' . $rowCount . ')';
        } elseif (!is_numeric($rowData['codigo'])) {
            $rowErrors[] = 'Código debe contener solo números (fila ' . $rowCount . ')';
        } elseif (!preg_match('/^\d{1,10}$/', $rowData['codigo'])) {
            $rowErrors[] = 'Código debe tener máximo 10 dígitos (fila ' . $rowCount . ')';
        } elseif (in_array($rowData['codigo'], $codigos)) {
            $rowErrors[] = 'Código duplicado: ' . $rowData['codigo'] . ' (fila ' . $rowCount . ')';
        } else {
            $codigos[] = $rowData['codigo'];
        }

        if (empty($rowErrors)) {
            $validRows++;
            /* ================= Envío de data hacia Modelo =============
               =========== para crear colaboradores en bdd (Insert) ===== */
        } else {
            $errors = array_merge($errors, $rowErrors);
        }

        // Actualizar progreso cada lote
        if ($rowCount % $batchSize === 0 || $rowCount === $totalRows) {
            $progress = [
                'total' => $totalRows,
                'processed' => $rowCount,
                'status' => 'processing',
                'message' => "Procesados $rowCount/$totalRows registros"
            ];
            
            // Guardar en sesión para seguimiento
            $_SESSION['upload_progress'] = $progress;
        }
    }

    fclose($handle);

    // Éxito final
    $response['processed'] = $validRows;
    
    if ($validRows > 0) {
        $response['status'] = 'success';
        $response['message'] = "Carga completada: $validRows/$totalRows registros procesados";
    } else {
        $response['status'] = 'error';
        $response['message'] = "No se procesó ningún registro debido a errores";
    }
    
    if (!empty($errors)) {
        $response['errors'] = $errors;
    }

    // Limpiar estado de sesión
    unset($_SESSION['upload_progress']);

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    $response['errors'] = [$e->getMessage()];
    // Limpiar progreso en caso de error
    unset($_SESSION['upload_progress']);
}

echo json_encode($response);
?>