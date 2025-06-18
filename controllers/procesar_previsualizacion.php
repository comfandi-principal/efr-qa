<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

// Aumentar límites para archivos grandes
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300); // 5 minutos

$response = [
    'status' => 'error',
    'message' => '',
    'headers' => [],
    'normalized_headers' => [],
    'rows' => [],
    'rowCount' => 0,
    'duplicates' => [
        'cedula' => [],
        'codigo' => [],
        'correo' => []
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
    if (strtolower($ext) !== 'csv') {
        throw new Exception('Solo se permiten archivos CSV');
    }
    // Validar tamaño
    if ($file['size'] > 10 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande (máximo 10Mb)');
    }
    // Abrir el archivo CSV
    if (($handle = fopen($file['tmp_name'], 'r')) === false) {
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
        'codigo', 
        'cedula', 
        'nombre completo', 
        'cargo',
        'direccion', 
        'gerencia', 
        'jefatura', 
        'coordinacion', 
        'codigo lider',
        'contrasena',
        'correo'
    ];

    // Verificar columnas faltantes
    $missingColumns = [];
    foreach ($requiredColumns as $col) {
        if (!in_array($col, $normalizedHeaders)) {
            $missingColumns[] = $col;
        }
    }

    if (!empty($missingColumns)) {
        throw new Exception('Faltan las siguientes columnas en alguno de los colaboradores a cargar: ' . implode(', ', $missingColumns));
    }

    // Configurar respuesta
    $response['headers'] = $headers;
    $response['normalized_headers'] = $normalizedHeaders;

    // Arrays para detectar duplicados
    $cedulas = [];
    $codigos = [];
    $correos = [];

    // Procesar filas
    $rowCount = 0;
    $maxRows = 300; // Límite de filas para previsualización
    $erroresGenerales = [];
    
    while (($data = fgetcsv($handle)) !== false && $rowCount < $maxRows) {
        $rowData = [];
        $erroresFila = [];

        // Asociar datos con cabeceras
        foreach ($normalizedHeaders as $index => $header) {
            $value = isset($data[$index]) ? trim($data[$index]) : '';
            $rowData[$header] = $value;
        }

        // ============= Validaciones ====================

        // Validaciones para código
        if (empty($rowData['codigo'])) {
            $erroresFila[] = ['columna' => 'codigo', 'mensaje' => 'Código es obligatorio'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Código es obligatorio";
        } elseif (!is_numeric($rowData['codigo'])) {
            $erroresFila[] = ['columna' => 'codigo', 'mensaje' => 'Código debe contener solo números'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Código debe contener solo números";
        } elseif (!preg_match('/^\d{1,10}$/', $rowData['codigo'])) {
            $erroresFila[] = ['columna' => 'codigo', 'mensaje' => 'Código debe tener máximo 10 dígitos'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Código debe tener máximo 10 dígitos";
        }
        // Validaciones para cédula
        if (empty($rowData['cedula'])) {
            $erroresFila[] = ['columna' => 'cedula', 'mensaje' => 'cédula es obligatoria'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Cédula es obligatoria";
        } elseif (!is_numeric($rowData['cedula'])) {
            $erroresFila[] = ['columna' => 'cedula', 'mensaje' => 'Cédula debe contener solo números'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Cédula debe contener solo números";
        } elseif (!preg_match('/^\d{1,12}$/', $rowData['cedula'])) {
            $erroresFila[] = ['columna' => 'cedula', 'mensaje' => 'Cédula debe tener máximo 12 dígitos'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Cédula debe tener máximo 12 dígitos";
        }
        // Validaciones para nombre
        if (empty($rowData['nombre completo'])) {
            $erroresFila[] = ['columna' => 'nombre completo', 'mensaje' => 'Nombre completo es obligatorio'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Nombre completo es obligatorio";
        }
        // Validaciones para cargo
        if (empty($rowData['cargo'])) {
            $erroresFila[] = ['columna' => 'cargo', 'mensaje' => 'Cargo es obligatorio'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Cargo es obligatorio";
        }
        // Validaciones para direccion   
        if (empty($rowData['direccion'])) {
            $erroresFila[] = ['columna' => 'direccion', 'mensaje' => 'Dirección es obligatoria'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Dirección es obligatoria";
        }
        // Validaciones para gerencia
        if (empty($rowData['gerencia'])) {
            $erroresFila[] = ['columna' => 'gerencia', 'mensaje' => 'Gerencia es obligatoria'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Gerencia es obligatoria";
        }
        // Validaciones para jefatura
        if (empty($rowData['jefatura'])) {
            $erroresFila[] = ['columna' => 'jefatura', 'mensaje' => 'Jefatura es obligatoria'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Jefatura es obligatoria";
        }
        // Validaciones para coordinacion
        if (empty($rowData['coordinacion'])) {
            $erroresFila[] = ['columna' => 'coordinacion', 'mensaje' => 'Coordinación es obligatoria'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Coordinación es obligatoria";
        }
        // Validaciones para codigo lider
        if (empty($rowData['codigo lider'])) {
            $erroresFila[] = ['columna' => 'codigo lider', 'mensaje' => 'Código líder es obligatorio'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Código líder es obligatorio";
        } elseif (!is_numeric($rowData['codigo lider'])) {
            $erroresFila[] = ['columna' => 'codigo lider', 'mensaje' => 'Código líder debe ser numérico'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Código líder debe ser numérico";
        }
        // Validaciones para contrasena
        if (empty($rowData['contrasena'])) {
            $erroresFila[] = ['columna' => 'contrasena', 'mensaje' => 'Contraseña es obligatoria'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Contraseña es obligatoria";
        }
        // Validaciones para correo
        if (empty($rowData['correo'])) {
            $erroresFila[] = ['columna' => 'correo', 'mensaje' => 'Correo es obligatorio'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Correo es obligatorio";
        } elseif (strlen($rowData['correo']) > 40) {
            $erroresFila[] = ['columna' => 'correo', 'mensaje' => 'Correo debe tener máximo 40 caracteres'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Correo debe tener máximo 40 caracteres";
        } elseif (!filter_var($rowData['correo'], FILTER_VALIDATE_EMAIL)) {
            $erroresFila[] = ['columna' => 'correo', 'mensaje' => 'Correo inválido'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Correo inválido";
        } elseif (in_array($rowData['correo'], array_keys($correos))) {
            $erroresFila[] = ['columna' => 'correo', 'mensaje' => 'Correo duplicado'];
            $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Correo duplicado: " . $rowData['correo'];
        }
        // Guardar valores para verificar duplicados
        if (!empty($rowData['cedula'])) {
            if (!isset($cedulas[$rowData['cedula']])) {
                $cedulas[$rowData['cedula']] = [];
            }
            $cedulas[$rowData['cedula']][] = $rowCount + 1;
        }
        if (!empty($rowData['codigo'])) {
            if (!isset($codigos[$rowData['codigo']])) {
                $codigos[$rowData['codigo']] = [];
            }
            $codigos[$rowData['codigo']][] = $rowCount + 1;
        }
        if (!empty($rowData['correo'])) {
            if (!isset($correos[$rowData['correo']])) {
                $correos[$rowData['correo']] = [];
            }
            $correos[$rowData['correo']][] = $rowCount + 1;
        }

        /* =============== IMPORTANTE ===================
           ====== enviar contraseña "encriptada" ========
           ============ (Sólo en el Front) ============== */

        $rowData['contrasena'] = '*********';

        // Guardar fila
        $response['rows'][] = [
            'data' => $rowData,
            'errores' => $erroresFila
        ];
        $rowCount++;
    }

    fclose($handle);

    $response['rowCount'] = $rowCount;

    // Agregar duplicados a la respuesta
    foreach ($cedulas as $cedula => $filas) {
        if (count($filas) > 1) {
            $response['duplicates']['cedula'][] = [
                'valor' => $cedula,
                'filas' => $filas
            ];
        }
    }

    foreach ($codigos as $codigo => $filas) {
        if (count($filas) > 1) {
            $response['duplicates']['codigo'][] = [
                'valor' => $codigo,
                'filas' => $filas
            ];
        }
    }
    foreach ($correos as $correo => $filas) {
        if (count($filas) > 1) {
            $response['duplicates']['correo'][] = [
                'valor' => $correo,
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
?>