<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300);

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
    'validation_errors' => [],
    'debug_info' => []
];

try {
    // Validar si se envió un archivo
    if (!isset($_FILES['archivo'])) {
        throw new Exception('No se recibió ningún archivo');
    }
    
    $file = $_FILES['archivo'];
    $response['debug_info']['file_info'] = [
        'name' => $file['name'],
        'size' => $file['size'],
        'type' => $file['type'],
        'error' => $file['error']
    ];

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
    
    // Leer contenido y eliminar BOM
    $fileContent = file_get_contents($file['tmp_name']);
    $response['debug_info']['file_size'] = strlen($fileContent);
    $fileContent = preg_replace('/^\xEF\xBB\xBF/', '', $fileContent);
    
    // Crear archivo temporal
    $tempFile = tempnam(sys_get_temp_dir(), 'csv');
    file_put_contents($tempFile, $fileContent);
    
    if (($handle = fopen($tempFile, 'r')) === false) {
        throw new Exception('No se pudo abrir el archivo CSV');
    }
    
    // Leer cabeceras con separador punto y coma
    if (($headers = fgetcsv($handle, 0, ';')) === false) {
        throw new Exception('El archivo CSV está vacío');
    }
    
    $response['headers'] = $headers;
    $response['debug_info']['original_headers'] = $headers;
    
    // Normalizar cabeceras: minúsculas, sin espacios extra, sin caracteres especiales
    $normalizedHeaders = array();
    foreach ($headers as $header) {
        $clean = trim(mb_strtolower(preg_replace('/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]/', '', $header)));
        $normalizedHeaders[] = $clean;
    }
    
    $response['debug_info']['normalized_headers'] = $normalizedHeaders;
    $response['debug_info']['header_count'] = count($normalizedHeaders);

    // Mapeo de nombres alternativos para las columnas requeridas
    $headerMappings = [
        'codigo' => ['codigo', 'cod', 'id', 'employee_id', 'employeeid', 'código', 'codigoempleado'],
        'cedula' => ['cedula', 'dni', 'documento', 'documentoidentidad', 'numdoc', 'cédula', 'identificacion'],
        'nombre completo' => ['nombre completo', 'nombres', 'nombrecompleto', 'fullname', 'empleado', 'nombre', 'nombres y apellidos'],
        'cargo' => ['cargo', 'puesto', 'position', 'jobtitle', 'puesto laboral'],
        'direccion' => ['direccion', 'ubicacion', 'location', 'address', 'sede', 'oficina'],
        'gerencia' => ['gerencia', 'area', 'departamento', 'department', 'division', 'gerencia/departamento'],
        'jefatura' => ['jefatura', 'supervisor', 'manager', 'reportsto', 'jefe directo'],
        'coordinacion' => ['coordinacion', 'team', 'grupo', 'coordination', 'equipo'],
        'codigo lider' => ['codigo lider', 'idlider', 'idjefe', 'managerid', 'lider', 'jefe', 'codigo_jefe', 'codigolider', 'código líder'],
        'contrasena' => ['contrasena', 'password', 'clave', 'pass', 'contraseña'],
        'correo' => ['correo', 'email', 'mail', 'e-mail', 'correo electrónico', 'correoelectronico']
    ];
    
    $response['debug_info']['mappings'] = $headerMappings;
    
    // Encontrar correspondencias para columnas requeridas
    $foundColumns = [];
    $missingColumns = [];
    $mappingDetails = [];
    
    foreach ($headerMappings as $canonical => $aliases) {
        $found = false;
        $details = [
            'canonical' => $canonical,
            'aliases' => $aliases,
            'matches' => []
        ];
        
        foreach ($normalizedHeaders as $header) {
            if (in_array($header, $aliases)) {
                $foundColumns[$canonical] = $header;
                $found = true;
                $details['matches'][] = $header;
                break;
            }
        }
        
        $mappingDetails[] = $details;
        
        if (!$found) {
            $missingColumns[] = $canonical;
        }
    }
    
    $response['debug_info']['mapping_details'] = $mappingDetails;
    $response['debug_info']['found_columns'] = $foundColumns;
    $response['debug_info']['missing_columns'] = $missingColumns;
    
    // Configurar respuesta
    $response['normalized_headers'] = array_keys($headerMappings);
    
    // Arrays para detectar duplicados
    $cedulas = [];
    $codigos = [];
    $correos = [];
    
    $rowCount = 0;
    $maxRows = 300; // Límite de filas para previsualización
    $erroresGenerales = [];
    
    // Procesar filas con separador punto y coma
    while (($data = fgetcsv($handle, 0, ';')) !== false && $rowCount < $maxRows) {
        $rowData = [];
        $erroresFila = [];
        
        // Mapear datos a columnas canónicas
        foreach ($headerMappings as $canonical => $aliases) {
            // Si encontramos esta columna en el archivo
            if (isset($foundColumns[$canonical])) {
                $originalHeader = $foundColumns[$canonical];
                $index = array_search($originalHeader, $normalizedHeaders);
                $value = ($index !== false && isset($data[$index])) ? trim($data[$index]) : '';
                $rowData[$canonical] = $value;
            } else {
                $rowData[$canonical] = ''; // Columna no presente en el archivo
            }
        }
        
        // ============= Validaciones ====================
        // Validaciones para código
        if (!empty($rowData['codigo'])) {
            if (!is_numeric($rowData['codigo'])) {
                $erroresFila[] = ['columna' => 'codigo', 'mensaje' => 'Código debe contener solo números'];
                $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Código debe contener solo números";
            } elseif (!preg_match('/^\d{1,10}$/', $rowData['codigo'])) {
                $erroresFila[] = ['columna' => 'codigo', 'mensaje' => 'Código debe tener máximo 10 dígitos'];
                $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Código debe tener máximo 10 dígitos";
            }
        }
        
        // Validaciones para cédula
        if (!empty($rowData['cedula'])) {
            if (!is_numeric($rowData['cedula'])) {
                $erroresFila[] = ['columna' => 'cedula', 'mensaje' => 'Cédula debe contener solo números'];
                $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Cédula debe contener solo números";
            } elseif (!preg_match('/^\d{1,12}$/', $rowData['cedula'])) {
                $erroresFila[] = ['columna' => 'cedula', 'mensaje' => 'Cédula debe tener máximo 12 dígitos'];
                $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Cédula debe tener máximo 12 dígitos";
            }
        }
        
        // Validaciones para codigo lider
        if (!empty($rowData['codigo lider'])) {
            if (!is_numeric($rowData['codigo lider'])) {
                $erroresFila[] = ['columna' => 'codigo lider', 'mensaje' => 'Código líder debe ser numérico'];
                $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Código líder debe ser numérico";
            }
        }
        
        // Validaciones para correo
        if (!empty($rowData['correo'])) {
            if (strlen($rowData['correo']) > 120) {
                $erroresFila[] = ['columna' => 'correo', 'mensaje' => 'Correo debe tener máximo 120 caracteres'];
                $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Correo debe tener máximo 120 caracteres";
            } elseif (!filter_var($rowData['correo'], FILTER_VALIDATE_EMAIL)) {
                $erroresFila[] = ['columna' => 'correo', 'mensaje' => 'Correo inválido'];
                $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Correo inválido";
            } elseif (isset($correos[$rowData['correo']])) {
                $erroresFila[] = ['columna' => 'correo', 'mensaje' => 'Correo duplicado'];
                $erroresGenerales[] = "Fila " . ($rowCount + 1) . ": Correo duplicado: " . $rowData['correo'];
            }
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

        // Enmascarar contraseña
        $rowData['contrasena'] = '*********';

        // Guardar fila
        $response['rows'][] = [
            'data' => $rowData,
            'errores' => $erroresFila
        ];
        $rowCount++;
    }

    fclose($handle);
    unlink($tempFile);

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

    $response['debug_info']['sample_data'] = $data; // Muestra los datos crudos de la primera fila

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    $response['validation_errors'] = [$e->getMessage()];
}

echo json_encode($response);
?>