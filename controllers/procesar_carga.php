<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
set_time_limit(300); // 5 minutos
ini_set('memory_limit', '512M');
header('Content-Type: application/json');

/* ======================================================
   === Incluye el modelo y sus manejadores (CRUDS) === */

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
    // Crear instancia de CRUD Colaborador
    $crud = new CrudColaborador($conexion);

    // Validar si se envió un archivo ( El CSV cargado en el formulario )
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
    $response['summary']['total'] = $totalRows;
    // Abrir el archivo CSV
    if (($handle = fopen($filePath, 'r')) === false) {
        throw new Exception('No se pudo abrir el archivo CSV');
    }
    // Leer cabeceras
    if (($headers = fgetcsv($handle, 0, ';')) === false) {
        throw new Exception('El archivo CSV está vacío');
    }
    // Normalizar cabeceras
    $normalizedHeaders = array_map(function ($header) {
        return trim(mb_strtolower($header));
    }, $headers);
    // Columnas requeridas
    $requiredColumns = ['codigo', 'cedula', 'nombre completo', 'cargo', 'direccion', 'gerencia', 'jefatura', 'coordinacion', 'codigo lider', 'contrasena', 'correo'];

    // Verificar columnas faltantes
    $missingColumns = [];
    foreach ($requiredColumns as $col) {
        if (!in_array($col, $normalizedHeaders)) {
            $missingColumns[] = $col;
        }
    }
    if (!empty($missingColumns)) {
        throw new Exception('Faltan las siguientes columnas: ' . implode(', ', $missingColumns) . ', ¡Verifica los campos requeridos!');
    }
    // Procesar filas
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

        /* ================ Validaciones =================
           =============================================== */

        // Validaciones para código
        if (empty($rowData['codigo'])) {
            $erroresFila[] = "Fila $rowCount: Código es obligatorio";
        } elseif (!is_numeric($rowData['codigo'])) {
            $erroresFila[] = "Fila $rowCount: Código debe contener solo números";
        } elseif (!preg_match('/^\d{1,10}$/', $rowData['codigo'])) {
            $erroresFila[] = "Fila $rowCount: Código debe tener máximo 10 dígitos";
        }
        // Validaciones para cédula
        if (empty($rowData['cedula'])) {
            $erroresFila[] = "Fila $rowCount: Cédula es obligatoria";
        } elseif (!is_numeric($rowData['cedula'])) {
            $erroresFila[] = "Fila $rowCount: Cédula debe contener solo números";
        } elseif (!preg_match('/^\d{1,12}$/', $rowData['cedula'])) {
            $erroresFila[] = "Fila $rowCount: Cédula debe tener máximo 12 dígitos";
        }
        // Validaciones para nombre
        if (empty($rowData['nombre completo'])) {
            $erroresFila[] = "Fila $rowCount: Nombre completo es obligatorio";
        }
        // Validaciones para cargo
        if (empty($rowData['cargo'])) {
            $erroresFila[] = "Fila $rowCount: Cargo es obligatorio";
        }
        // Validaciones para dirección
        if (empty($rowData['direccion'])) {
            $erroresFila[] = "Fila $rowCount: Dirección es obligatoria";
        }
        // Validaciones para gerencia
        if (empty($rowData['gerencia'])) {
            $erroresFila[] = "Fila $rowCount: Gerencia es obligatoria";
        }
        // Validaciones para jefatura
        if (empty($rowData['jefatura'])) {
            $erroresFila[] = "Fila $rowCount: Jefatura es obligatoria";
        }
        // Validaciones para coordinación
        if (empty($rowData['coordinacion'])) {
            $erroresFila[] = "Fila $rowCount: Coordinación es obligatoria";
        }
        // Validaciones para código líder
        if (empty($rowData['codigo lider'])) {
            $erroresFila[] = "Fila $rowCount: Código líder es obligatorio";
        } elseif (!is_numeric($rowData['codigo lider'])) {
            $erroresFila[] = "Fila $rowCount: Código líder debe ser numérico";
        }
        // Validaciones para contraseña
        if (empty($rowData['contrasena'])) {
            $erroresFila[] = "Fila $rowCount: Contraseña es obligatoria";
        }
        // Validaciones para correo
        if (empty($rowData['correo'])) {
            $erroresFila[] = "Fila $rowCount: Correo es obligatorio";
        } elseif (strlen($rowData['correo']) > 40) {
            $erroresFila[] = "Fila $rowCount: Correo debe tener máximo 40 caracteres";
        } elseif (!filter_var($rowData['correo'], FILTER_VALIDATE_EMAIL)) {
            $erroresFila[] = "Fila $rowCount: Correo inválido";
        }
        // Detectar duplicados en el archivo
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
        // Si no hay errores, preparar para inserción (en bdd)
        if (empty($erroresFila)) {
            $rowsToInsert[] = [
                'data' => $rowData,
                'row_number' => $rowCount
            ];
        } else {
            $erroresGenerales = array_merge($erroresGenerales, $erroresFila);
            $response['summary']['errors'] += count($erroresFila);
        }

        // Actualizar progreso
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

    // Procesar duplicados para la respuesta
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

    // Si hay errores, detener el proceso
    if (!empty($erroresGenerales)) {
        $response['validation_errors'] = $erroresGenerales;
        $response['message'] = 'Se encontraron errores en el archivo';
        unset($_SESSION['upload_progress']);
        echo json_encode($response);
        exit;
    }

    /* ================= Envío de data hacia Modelo =============
       =========== para crear colaboradores en bdd (Insert) ===== */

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

            // Buscar por código, cédula o correo
            $colaboradorExistente = $crud->buscarPorIdentificadores(
                $row['codigo'],
                $row['cedula'],
                $row['correo']
            );

            if ($colaboradorExistente) {
                // Verificar si hay cambios en los campos
                $camposCambiados = [];

                // Definir campos a comparar
                $camposComparar = ['codigo', 'cedula', 'nombres', 'cargo', 'direccion', 'gerencia', 'jefatura', 'coordinacion', 'codcargo', 'correo'];

                foreach ($camposComparar as $campo) {
                    $valorBD = $colaboradorExistente[$campo] ?? '';
                    // Mapear campo 'nombres' a 'nombre completo' del CSV
                    $mapeoCampos = [
                        'nombres' => 'nombre completo',
                        'codcargo' => 'codigo lider'
                    ];
                    $campoCSV = isset($mapeoCampos[$campo]) ? $mapeoCampos[$campo] : $campo;
                    $valorCSV = $row[$campoCSV];

                    if ($valorBD != $valorCSV) {
                        $camposCambiados[$campo] = [
                            'bd' => $valorBD,
                            'csv' => $valorCSV
                        ];
                    }
                }

                // Verificar contraseña
                $passwordCambiada = false;
                if (!password_verify($row['contrasena'], $colaboradorExistente['contrasena'])) {
                    $passwordCambiada = true;
                }

                // Si hay cambios, preparar para actualización
                if (!empty($camposCambiados) || $passwordCambiada) {
                    $colabActualizar = new Colaborador();
                    $colabActualizar->setCodigo($row['codigo']);
                    $colabActualizar->setCedula($row['cedula']);
                    $colabActualizar->setNombres($row['nombre completo']);
                    $colabActualizar->setCargo($row['cargo']);
                    $colabActualizar->setDireccion($row['direccion']);
                    $colabActualizar->setGerencia($row['gerencia']);
                    $colabActualizar->setJefatura($row['jefatura']);
                    $colabActualizar->setCoordinacion($row['coordinacion']);
                    $colabActualizar->setFecha(date('Y-m-d H:i:s'));
                    $colabActualizar->setCodCargo($row['codigo lider']);
                    $colabActualizar->setCorreo($row['correo']);

                    // Actualizar contraseña 
                    $colabActualizar->setContrasena($colaboradorExistente['contrasena']);

                    $rowsToUpdate[] = [
                        'colaborador' => $colabActualizar,
                        'row_number' => $rowNumber,
                        'codigo_original' => $colaboradorExistente['codigo'],
                        'changes' => $camposCambiados
                    ];
                } else {
                    // Sin cambios, contar como duplicado
                    $response['summary']['duplicates']++;
                    $response['summary']['duplicate_details'][] = [
                        'row_number' => $rowNumber,
                        'motivo' => 'Registro existente sin cambios'
                    ];
                }
            } else {
                // Nuevo registro
                $newRows[] = $rowInfo;
            }
        }

        $response['summary']['new'] = count($newRows);

        // Insertar nuevos registros

        $emailService = new EmailService($conexion);

        foreach ($newRows as $rowInfo) {
            $row = $rowInfo['data'];
            $rowNumber = $rowInfo['row_number'];

            $colaborador = new Colaborador();
            $colaborador->setCodigo($row['codigo']);
            $colaborador->setCedula($row['cedula']);
            $colaborador->setNombres($row['nombre completo']);
            $colaborador->setCargo($row['cargo']);
            $colaborador->setDireccion($row['direccion']);
            $colaborador->setGerencia($row['gerencia']);
            $colaborador->setJefatura($row['jefatura']);
            $colaborador->setCoordinacion($row['coordinacion']);
            $colaborador->setFecha(date('Y-m-d H:i:s'));
            $colaborador->setCodCargo($row['codigo lider']);
            $colaborador->setCorreo($row['correo']);

            // Guardar contraseña en claro para el correo
            $contrasenaClara = $row['contrasena'];
            // Encriptar según dominio - SOLO UNA VEZ
            $dominio = explode('@', $row['correo'])[1] ?? '';
            if ($dominio === 'comfandi.edu.co') {
                $hashedPassword = md5($contrasenaClara);
            } else {
                $hashedPassword = password_hash($contrasenaClara, PASSWORD_DEFAULT);
            }

            $colaborador->setContrasena($hashedPassword);

            if ($crud->crearColaborador($colaborador)) {
                $insertedCount++;
                $emailService->agregarACola($colaborador, $contrasenaClara);

            } else {
                $errorMsg = "Fila $rowNumber: " . $conexion->error;
                $insertErrors[] = $errorMsg;
                $response['summary']['errors']++;
            }
        }

        // Procesar cola de correos después de insertar todos los registros
        if ($insertedCount > 0) {
            $resultadosCorreos = $emailService->procesarCola();

            // Agregar resultados a la respuesta
            $response['email_results'] = $resultadosCorreos;
        }

        // Actualizar registros existentes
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

        // Construir mensaje de resumen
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

        // Recorrer todas las filas procesadas
        foreach ($rowsToInsert as $rowInfo) {
            $row = $rowInfo['data'];
            $rowNumber = $rowInfo['row_number'];

            $estado = 'pendiente';
            $errores = [];

            // Buscar si la fila tiene errores
            foreach ($erroresGenerales as $error) {
                if (strpos($error, "Fila $rowNumber:") === 0) {
                    $errores[] = $error;
                }
            }

            // Determinar estado
            if (!empty($errores)) {
                $estado = 'error';
            } else {
                // Verificar si fue insertada o actualizada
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

        // Agregar filas con errores que no están en rowsToInsert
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
        // Agregar mensaje de error a la respuesta
        $response['message'] = 'Error durante el procesamiento: ' . $e->getMessage();
        $response['status'] = 'error';
    }
    // Limpiar estado de sesión
    unset($_SESSION['upload_progress']);

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    $response['validation_errors'] = [$e->getMessage()];
    unset($_SESSION['upload_progress']);
}

echo json_encode($response);
?>