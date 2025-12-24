<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
set_time_limit(300); // 5 minutos
ini_set('memory_limit', '512M');
header('Content-Type: application/json');

require_once("../conecta.php");
require_once '../Models/Colaborador.php';
require_once '../Actions/Crud_Colaborador.php';
require_once '../Services/EmailService.php';

$response = [
    'status' => 'error',
    'message' => '',
    'total' => 0,
    'processed' => 0,
    'validation_errors' => [],
    'duplicates' => [
        'cedula' => [],
        'codigo' => [],
        'correo' => []
    ],
    'summary' => [
        'total' => 0,
        'new' => 0,
        'duplicates' => 0,
        'errors' => 0,
        'duplicate_details' => []
    ]
];

try {
    $crud = new CrudColaborador($conexion);

    if (!isset($_FILES['archivo'])) {
        throw new Exception('No se recibió ningún archivo');
    }

    $file = $_FILES['archivo'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al subir el archivo: ' . $file['error']);
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (strtolower($ext) !== 'csv') {
        throw new Exception('Solo se permiten archivos CSV');
    }
    
    if ($file['size'] > 10 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande (máximo 10MB)');
    }
    
    $filePath = $file['tmp_name'];
    $totalRows = count(file($filePath)) - 1; // Excluir encabezados
    $response['total'] = $totalRows;
    $response['summary']['total'] = $totalRows;
    
    if (($handle = fopen($filePath, 'r')) === false) {
        throw new Exception('No se pudo abrir el archivo CSV');
    }
    
    if (($headers = fgetcsv($handle, 0, ';')) === false) {
        throw new Exception('El archivo CSV está vacío');
    }
    
    $normalizedHeaders = array_map(function ($header) {
        return trim(mb_strtolower($header));
    }, $headers);
    
    // Columnas esperadas (opcionales)
    $expectedColumns = ['codigo', 'cedula', 'nombre completo', 'cargo', 'direccion', 'gerencia', 'jefatura', 'coordinacion', 'codigo lider', 'contrasena', 'correo'];
    
    $rowCount = 0;
    $batchSize = 200;
    $erroresGenerales = [];
    $cedulas = [];
    $codigos = [];
    $correos = [];
    $rowsToInsert = [];

    while (($data = fgetcsv($handle, 0, ';')) !== false) {
        $rowCount++;
        $rowData = [];
        $erroresFila = [];
        $rowData['numero_fila'] = $rowCount;

        // Asociar datos con cabeceras
        foreach ($normalizedHeaders as $index => $header) {
            $value = isset($data[$index]) ? trim($data[$index]) : '';
            $rowData[$header] = $value;
        }
        
        // Asegurar que todos los campos esperados existan
        foreach ($expectedColumns as $col) {
            if (!isset($rowData[$col])) {
                $rowData[$col] = '';
            }
        }

        /* ================ Validaciones ================= */
        
        // Validaciones para código (solo si no está vacío)
        if (!empty($rowData['codigo'])) {
            if (!is_numeric($rowData['codigo'])) {
                $erroresFila[] = "Fila $rowCount: Código debe contener solo números";
            } elseif (!preg_match('/^\d{1,10}$/', $rowData['codigo'])) {
                $erroresFila[] = "Fila $rowCount: Código debe tener máximo 10 dígitos";
            }
        }
        
        // Validaciones para cédula (solo si no está vacío)
        if (!empty($rowData['cedula'])) {
            if (!is_numeric($rowData['cedula'])) {
                $erroresFila[] = "Fila $rowCount: Cédula debe contener solo números";
            } elseif (!preg_match('/^\d{1,12}$/', $rowData['cedula'])) {
                $erroresFila[] = "Fila $rowCount: Cédula debe tener máximo 12 dígitos";
            }
        }
        
        // Validaciones para código líder (solo si no está vacío)
        if (!empty($rowData['codigo lider'])) {
            if (!is_numeric($rowData['codigo lider'])) {
                $erroresFila[] = "Fila $rowCount: Código líder debe ser numérico";
            }
        }
        
        // Validaciones para correo (solo si no está vacío)
        if (!empty($rowData['correo'])) {
            if (strlen($rowData['correo']) > 40) {
                $erroresFila[] = "Fila $rowCount: Correo debe tener máximo 40 caracteres";
            } elseif (!filter_var($rowData['correo'], FILTER_VALIDATE_EMAIL)) {
                $erroresFila[] = "Fila $rowCount: Correo inválido";
            }
        }
        
        // Detectar duplicados en el archivo (solo para campos no vacíos)
        if (!empty($rowData['cedula'])) {
            if (!isset($cedulas[$rowData['cedula']])) {
                $cedulas[$rowData['cedula']] = [];
            }
            $cedulas[$rowData['cedula']][] = $rowCount;
        }
        
        if (!empty($rowData['codigo'])) {
            if (!isset($codigos[$rowData['codigo']])) {
                $codigos[$rowData['codigo']] = [];
            }
            $codigos[$rowData['codigo']][] = $rowCount;
        }
        
        if (!empty($rowData['correo'])) {
            if (!isset($correos[$rowData['correo']])) {
                $correos[$rowData['correo']] = [];
            }
            $correos[$rowData['correo']][] = $rowCount;
        }
        
        if (empty($erroresFila)) {
            $rowsToInsert[] = [
                'data' => $rowData,
                'row_number' => $rowCount
            ];
        } else {
            $erroresGenerales = array_merge($erroresGenerales, $erroresFila);
            $response['summary']['errors'] += count($erroresFila);
        }

        if ($rowCount % $batchSize === 0 || $rowCount === $totalRows) {
            $progress = [
                'total' => $totalRows,
                'processed' => $rowCount,
                'status' => 'Procesando',
                'message' => "Validados $rowCount/$totalRows registros"
            ];
            $_SESSION['upload_progress'] = $progress;
        }
    }

    fclose($handle);

    foreach ($cedulas as $cedula => $filas) {
        if (count($filas) > 1) {
            $response['duplicates']['cedula'][] = [
                'valor' => $cedula,
                'filas' => $filas
            ];
            $erroresGenerales[] = "Cédula duplicada: $cedula (filas: " . implode(', ', $filas) . ")";
            $response['summary']['errors'] += count($filas);
        }
    }
    
    foreach ($codigos as $codigo => $filas) {
        if (count($filas) > 1) {
            $response['duplicates']['codigo'][] = [
                'valor' => $codigo,
                'filas' => $filas
            ];
            $erroresGenerales[] = "Código duplicado: $codigo (filas: " . implode(', ', $filas) . ")";
            $response['summary']['errors'] += count($filas);
        }
    }
    
    foreach ($correos as $correo => $filas) {
        if (count($filas) > 1) {
            $response['duplicates']['correo'][] = [
                'valor' => $correo,
                'filas' => $filas
            ];
            $erroresGenerales[] = "Correo duplicado: $correo (filas: " . implode(', ', $filas) . ")";
            $response['summary']['errors'] += count($filas);
        }
    }

    if (!empty($erroresGenerales)) {
        $response['validation_errors'] = $erroresGenerales;
        $response['message'] = 'Se encontraron errores en el archivo';
        unset($_SESSION['upload_progress']);
        echo json_encode($response);
        exit;
    }

    /* ================= Envío de data hacia Modelo ============= */
    
    $insertedCount = 0;
    $updatedCount = 0;
    $insertErrors = [];
    $updateErrors = [];
    $dbDuplicates = [];

    try {
        $newRows = [];
        $rowsToUpdate = [];

        foreach ($rowsToInsert as $rowInfo) {
            $row = $rowInfo['data'];
            $rowNumber = $rowInfo['row_number'];

            // Convertir campos numéricos vacíos a 0
            $codigo = !empty($row['codigo']) ? $row['codigo'] : 0;
            $cedula = !empty($row['cedula']) ? $row['cedula'] : 0;
            $codigoLider = !empty($row['codigo lider']) ? $row['codigo lider'] : 0;

            $colaboradorExistente = $crud->buscarPorIdentificadores(
                $codigo,
                $cedula,
                $row['correo']
            );

            if ($colaboradorExistente) {
                $camposCambiados = [];
                $camposComparar = ['codigo', 'cedula', 'nombres', 'cargo', 'direccion', 'gerencia', 'jefatura', 'coordinacion', 'codcargo', 'correo'];

                foreach ($camposComparar as $campo) {
                    $valorBD = $colaboradorExistente[$campo] ?? '';
                    $mapeoCampos = [
                        'nombres' => 'nombre completo',
                        'codcargo' => 'codigo lider'
                    ];
                    $campoCSV = isset($mapeoCampos[$campo]) ? $mapeoCampos[$campo] : $campo;
                    $valorCSV = $row[$campoCSV] ?? '';

                    if ($valorBD != $valorCSV) {
                        $camposCambiados[$campo] = [
                            'bd' => $valorBD,
                            'csv' => $valorCSV
                        ];
                    }
                }

                $passwordCambiada = false;
                if (!empty($row['contrasena']) && !password_verify($row['contrasena'], $colaboradorExistente['contrasena'])) {
                    $passwordCambiada = true;
                }

                if (!empty($camposCambiados) || $passwordCambiada) {
                    $colabActualizar = new Colaborador();
                    $colabActualizar->setCodigo($codigo);
                    $colabActualizar->setCedula($cedula);
                    $colabActualizar->setNombres($row['nombre completo'] ?? '');
                    $colabActualizar->setCargo($row['cargo'] ?? '');
                    $colabActualizar->setDireccion($row['direccion'] ?? '');
                    $colabActualizar->setGerencia($row['gerencia'] ?? '');
                    $colabActualizar->setJefatura($row['jefatura'] ?? '');
                    $colabActualizar->setCoordinacion($row['coordinacion'] ?? '');
                    $colabActualizar->setFecha(date('Y-m-d H:i:s'));
                    $colabActualizar->setCodCargo($codigoLider);
                    $colabActualizar->setCorreo($row['correo'] ?? '');

                    if ($passwordCambiada) {
                        $colabActualizar->setContrasena($row['contrasena']);
                    } else {
                        $colabActualizar->setContrasena($colaboradorExistente['contrasena']);
                    }

                    $rowsToUpdate[] = [
                        'colaborador' => $colabActualizar,
                        'row_number' => $rowNumber,
                        'codigo_original' => $colaboradorExistente['codigo'],
                        'changes' => $camposCambiados
                    ];
                } else {
                    $response['summary']['duplicates']++;
                    $response['summary']['duplicate_details'][] = [
                        'row_number' => $rowNumber,
                        'motivo' => 'Registro existente sin cambios'
                    ];
                }
            } else {
                $newRows[] = $rowInfo;
            }
        }

        $response['summary']['new'] = count($newRows);
        $emailService = new EmailService($conexion);

        foreach ($newRows as $rowInfo) {
            $row = $rowInfo['data'];
            $rowNumber = $rowInfo['row_number'];

            // Convertir campos numéricos vacíos a 0
            $codigo = !empty($row['codigo']) ? $row['codigo'] : 0;
            $cedula = !empty($row['cedula']) ? $row['cedula'] : 0;
            $codigoLider = !empty($row['codigo lider']) ? $row['codigo lider'] : 0;

            $colaborador = new Colaborador();
            $colaborador->setCodigo($codigo);
            $colaborador->setCedula($cedula);
            $colaborador->setNombres($row['nombre completo'] ?? '');
            $colaborador->setCargo($row['cargo'] ?? '');
            $colaborador->setDireccion($row['direccion'] ?? '');
            $colaborador->setGerencia($row['gerencia'] ?? '');
            $colaborador->setJefatura($row['jefatura'] ?? '');
            $colaborador->setCoordinacion($row['coordinacion'] ?? '');
            $colaborador->setFecha(date('Y-m-d H:i:s'));
            $colaborador->setCodCargo($codigoLider);
            $colaborador->setCorreo($row['correo'] ?? '');

            if (!empty($row['contrasena'])) {
                $contrasenaClara = $row['contrasena'];
                $dominio = explode('@', $row['correo'])[1] ?? '';
                if ($dominio === 'comfandi.edu.co') {
                    $hashedPassword = md5($contrasenaClara);
                } else {
                    $hashedPassword = password_hash($contrasenaClara, PASSWORD_DEFAULT);
                }
                $colaborador->setContrasena($hashedPassword);
            } else {
                $colaborador->setContrasena('');
            }

            if ($crud->crearColaborador($colaborador)) {
                $insertedCount++;
                if (!empty($row['contrasena']) && !empty($row['correo'])) {
                    $emailService->agregarACola($colaborador, $contrasenaClara);
                }
            } else {
                $errorMsg = "Fila $rowNumber: " . $conexion->error;
                $insertErrors[] = $errorMsg;
                $response['summary']['errors']++;
            }
        }

        if ($insertedCount > 0) {
            $resultadosCorreos = $emailService->procesarCola();
            $response['email_results'] = $resultadosCorreos;
        }

        foreach ($rowsToUpdate as $updateInfo) {
            if ($crud->actualizarColaborador($updateInfo['colaborador'], $updateInfo['codigo_original'])) {
                $updatedCount++;
            } else {
                $errorMsg = "Fila {$updateInfo['row_number']}: " . $conexion->error;
                $updateErrors[] = $errorMsg;
                $response['summary']['errors']++;
            }
        }

        $response['summary']['updated'] = $updatedCount;
        $response['processed'] = $insertedCount + $updatedCount;

        $newCount = $insertedCount;
        $updatedCountVal = $updatedCount;
        $duplicateCount = $response['summary']['duplicates'];
        $errorCount = $response['summary']['errors'];

        $message = "Resumen de carga: </br>";
        $message .= "<span><strong>$newCount nuevos</strong> colaboradores. </span></br>";
        $message .= "<span><strong>$updatedCountVal actualizados</strong>. </span></br>";

        if ($duplicateCount > 0) {
            $message .= "<strong>$duplicateCount duplicados</strong> (sin cambios). ";
        }

        if ($errorCount > 0) {
            $message .= "<strong>$errorCount errores</strong> durante el cargue. ";
        }

        $response['message'] = $message;

        if ($insertedCount > 0 || $updatedCountVal > 0) {
            $response['status'] = 'success';
        } else {
            $response['status'] = 'error';
            if ($duplicateCount > 0) {
                $response['message'] = "No se agregó ni actualizó ningún colaborador. Se encontraron $duplicateCount registros existentes sin cambios.";
            } else if ($errorCount > 0) {
                $response['message'] = "No se agregó ni actualizó ningún colaborador debido a errores.";
            } else {
                $response['message'] = "No se realizaron operaciones en la base de datos.";
            }
        }

        $response['detailed_data'] = [];

        foreach ($rowsToInsert as $rowInfo) {
            $row = $rowInfo['data'];
            $rowNumber = $rowInfo['row_number'];

            $estado = 'pendiente';
            $errores = [];

            foreach ($erroresGenerales as $error) {
                if (strpos($error, "Fila $rowNumber:") === 0) {
                    $errores[] = $error;
                }
            }

            if (!empty($errores)) {
                $estado = 'error';
            } else {
                $encontrado = false;
                foreach ($newRows as $newRow) {
                    if ($newRow['row_number'] === $rowNumber) {
                        $estado = 'nuevo';
                        $encontrado = true;
                        break;
                    }
                }
                if (!$encontrado) {
                    foreach ($rowsToUpdate as $updateRow) {
                        if ($updateRow['row_number'] === $rowNumber) {
                            $estado = 'actualizado';
                            break;
                        }
                    }
                }
            }

            $response['detailed_data'][] = [
                'datos' => $row,
                'estado' => $estado,
                'errores' => implode('; ', $errores)
            ];
        }

        foreach ($erroresGenerales as $error) {
            if (preg_match('/Fila (\d+):/', $error, $matches)) {
                $rowNum = (int) $matches[1];
                $existe = false;

                foreach ($response['detailed_data'] as $item) {
                    if ($item['datos']['numero_fila'] === $rowNum) {
                        $existe = true;
                        break;
                    }
                }

                if (!$existe) {
                    $response['detailed_data'][] = [
                        'datos' => ['numero_fila' => $rowNum],
                        'estado' => 'error',
                        'errores' => $error
                    ];
                }
            }
        }

    } catch (Exception $e) {
        error_log("Error en proceso de creación/actualización de colaboradores: " . $e->getMessage());
        $response['insert_errors'] = $e->getMessage();
        $response['summary']['errors'] = (count($newRows) - $insertedCount) + (count($rowsToUpdate) - $updatedCount);
        $response['message'] = 'Error durante el procesamiento: ' . $e->getMessage();
        $response['status'] = 'error';
    }
    
    unset($_SESSION['upload_progress']);

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    $response['validation_errors'] = [$e->getMessage()];
    unset($_SESSION['upload_progress']);
}

echo json_encode($response);
?>