<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => '',
    'headers' => [],
    'normalized_headers' => [],
    'rows' => [],
    'rowCount' => 0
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

    // Abrir el archivo CSV
    if (($handle = fopen($file['tmp_name'], 'r')) === false) {
        throw new Exception('No se pudo abrir el archivo CSV');
    }

    // Leer cabeceras
    if (($headers = fgetcsv($handle)) === false) {
        throw new Exception('El archivo CSV está vacío');
    }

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

    // columnas faltantes?
    $missingColumns = [];
    foreach ($requiredColumns as $col) {
        if (!in_array($col, $normalizedHeaders)) {
            $missingColumns[] = $col;
        }
    }

    if (!empty($missingColumns)) {
        throw new Exception('Faltan las siguientes columnas: ' . implode(', ', $missingColumns));
    }

    // Configurar respuesta
    $response['headers'] = $headers;
    $response['normalized_headers'] = $normalizedHeaders;

    // Procesar filas
    $rowCount = 0;
    $maxRows = 500; // Límite para previsualización
    while (($data = fgetcsv($handle)) !== false && $rowCount < $maxRows) {
        $rowData = [];
        $errores = [];

        foreach ($normalizedHeaders as $index => $header) {
            $value = isset($data[$index]) ? trim($data[$index]) : '';
            $rowData[$header] = $value;
        }

        // Validaciones
        if (empty($rowData['cedula'])) {
            $errores[] = ['columna' => 'cedula', 'mensaje' => 'cédula es obligatoria'];
        } elseif (!preg_match('/^\d{8}$/', $rowData['cedula'])) {
            $errores[] = ['columna' => 'cedula', 'mensaje' => 'cédula debe tener 8 dígitos'];
        }

        if (empty($rowData['codigo'])) {
            $errores[] = ['columna' => 'codigo', 'mensaje' => 'Código es obligatorio'];
        }
        
        if (empty($rowData['nombre completo'])) {
            $errores[] = ['columna' => 'nombre completo', 'mensaje' => 'Nombre completo es obligatorio'];
        }
        
        if (empty($rowData['direccion'])) {
            $errores[] = ['columna' => 'direccion', 'mensaje' => 'Dirección es obligatoria'];
        }
        
        if (empty($rowData['gerencia'])) {
            $errores[] = ['columna' => 'gerencia', 'mensaje' => 'Gerencia es obligatoria'];
        }
        
        if (empty($rowData['jefatura'])) {
            $errores[] = ['columna' => 'jefatura', 'mensaje' => 'Jefatura es obligatoria'];
        }
        
        if (empty($rowData['coordinacion'])) {
            $errores[] = ['columna' => 'coordinacion', 'mensaje' => 'Coordinación es obligatoria'];
        }
        
        if (empty($rowData['codigo lider'])) {
            $errores[] = ['columna' => 'codigo lider', 'mensaje' => 'Código líder es obligatorio'];
        } elseif (!is_numeric($rowData['codigo lider'])) {
            $errores[] = ['columna' => 'codigo lider', 'mensaje' => 'Código líder debe ser numérico'];
        }

        // Guardar fila
        $response['rows'][] = [
            'data' => $rowData,
            'errores' => $errores
        ];
        $rowCount++;
    }

    fclose($handle);

    // Si se procesaron filas, marcar como éxito
    $response['status'] = 'success';
    $response['message'] = 'Archivo procesado correctamente';
    $response['rowCount'] = $rowCount;

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>