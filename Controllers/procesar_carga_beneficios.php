<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
set_time_limit(300);
ini_set('memory_limit', '512M');
header('Content-Type: application/json');

require_once("../conecta.php");
require_once '../Models/Beneficio.php';
require_once '../Actions/Crud_Beneficio.php';
require_once '../Helpers/SimpleXLSX.php';

use Shuchkin\SimpleXLSX;

$response = [
    'status' => 'error',
    'message' => '',
    'total' => 0,
    'processed' => 0,
    'validation_errors' => [],
    'duplicates' => ['codigo' => []],
    'summary' => [
        'total' => 0,
        'new' => 0,
        'updated' => 0,
        'duplicates' => 0,
        'errors' => 0
    ],
    'detailed_data' => []
];

try {
    if (!isset($_FILES['archivo'])) {
        throw new Exception('No se recibió ningún archivo');
    }
    
    $file = $_FILES['archivo'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al subir el archivo: ' . $file['error']);
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $validExtensions = ['xlsx', 'xls'];
    if (!in_array(strtolower($ext), $validExtensions)) {
        throw new Exception('Solo se permiten archivos Excel (.xlsx, .xls)');
    }
    
    if ($file['size'] > 10 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande (máximo 10MB)');
    }
    
    $xlsx = SimpleXLSX::parse($file['tmp_name']);
    
    if (!$xlsx) {
        throw new Exception('Error al leer el archivo: ' . SimpleXLSX::parseError());
    }
    
    $sheetIndex = 0;
    $rows = $xlsx->rows($sheetIndex);
    
    // Saltar encabezados si existen
    $encabezados = array_shift($rows);
    
    $totalRows = count($rows);
    $response['total'] = $totalRows;
    $response['summary']['total'] = $totalRows;

    $crud = new CrudBeneficio($conexion);

    $rowCount = 0;
    $erroresGenerales = [];
    $codigos = [];
    $rowsToInsert = [];

    foreach ($rows as $rowIndex => $row) {
        $rowCount++;
        $rowData = [
            'codigo'     => isset($row[0]) ? trim($row[0]) : '',
            'grupo'      => isset($row[1]) ? trim($row[1]) : '',
            'beneficio'  => isset($row[2]) ? trim($row[2]) : '',
            'fecha'      => isset($row[3]) ? trim($row[3]) : '',
            'inversion'  => isset($row[4]) ? trim($row[4]) : '',
            'facilitador'=> isset($row[5]) ? trim($row[5]) : '',
            'tiempo'     => isset($row[6]) ? trim($row[6]) : '',
            'duracion'   => isset($row[7]) ? trim($row[7]) : '',
        ];
        
        $erroresFila = [];

        // Validaciones
        if (empty($rowData['codigo'])) {
            $erroresFila[] = "Fila $rowCount: Código es obligatorio";
        } elseif (!is_numeric($rowData['codigo'])) {
            $erroresFila[] = "Fila $rowCount: Código debe ser numérico";
        }
        
        if (empty($rowData['grupo'])) {
            $erroresFila[] = "Fila $rowCount: Grupo es obligatorio";
        }
        
        if (empty($rowData['beneficio'])) {
            $erroresFila[] = "Fila $rowCount: Beneficio es obligatorio";
        } elseif (!is_numeric($rowData['beneficio'])) {
            $erroresFila[] = "Fila $rowCount: Beneficio debe ser numérico";
        }
        
        if (empty($rowData['fecha'])) {
            $erroresFila[] = "Fila $rowCount: Fecha es obligatoria";
        } else {
            $fechaStr = trim($rowData['fecha']);
            $formatos = ['d/m/Y', 'd/m/Y H:i:s', 'd-m-Y', 'Y-m-d', 'm/d/Y', 'Y-m-d H:i:s'];
            $fechaValida = false;
            $dateObj = null;
            
            foreach ($formatos as $formato) {
                $dateObj = DateTime::createFromFormat($formato, $fechaStr);
                if ($dateObj && $dateObj->format($formato) === $fechaStr) {
                    $fechaValida = true;
                    break;
                }
            }
            
            if (!$fechaValida) {
                if (($timestamp = strtotime($fechaStr)) !== false) {
                    $dateObj = new DateTime("@$timestamp");
                    $fechaValida = true;
                } else {
                    $erroresFila[] = "Fila $rowCount: Formato de fecha inválido";
                }
            }
            
            if ($fechaValida) {
                $rowData['fecha_mysql'] = $dateObj->format('Y-m-d');
            }
        }
        
        if (empty($rowData['inversion'])) {
            $erroresFila[] = "Fila $rowCount: Inversión es obligatoria";
        } elseif (!is_numeric($rowData['inversion'])) {
            $erroresFila[] = "Fila $rowCount: Inversión debe ser numérica";
        }
        
        if (empty($rowData['facilitador'])) {
            $erroresFila[] = "Fila $rowCount: Facilitador es obligatorio";
        }
        
        $tiemposValidos = ['horas', 'dias', 'semanas', 'meses'];
        if (empty($rowData['tiempo'])) {
            $erroresFila[] = "Fila $rowCount: Tiempo es obligatorio";
        } elseif (!in_array(strtolower($rowData['tiempo']), $tiemposValidos)) {
            $erroresFila[] = "Fila $rowCount: Tiempo inválido (debe ser: horas, dias, semanas, meses)";
        }
        
        if (empty($rowData['duracion'])) {
            $erroresFila[] = "Fila $rowCount: Duración es obligatoria";
        } elseif (!ctype_digit($rowData['duracion'])) {
            $erroresFila[] = "Fila $rowCount: Duración debe ser un entero positivo";
        }

        if (!empty($rowData['codigo'])) {
            $codigo = $rowData['codigo'];
            if (!isset($codigos[$codigo])) {
                $codigos[$codigo] = [];
            }
            $codigos[$codigo][] = $rowCount;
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

    if (!empty($erroresGenerales)) {
        $response['validation_errors'] = $erroresGenerales;
        $response['message'] = 'Se encontraron errores en el archivo';
        echo json_encode($response);
        exit;
    }

    $newCount = 0;
    $updatedCount = 0;
    $insertErrors = [];
    $updateErrors = [];

    foreach ($rowsToInsert as $rowInfo) {
        $rowData = $rowInfo['data'];
        $rowNumber = $rowInfo['row_number'];
        
        try {
            $beneficio = new Beneficio();
            $beneficio->setCodigo($rowData['codigo']);
            $beneficio->setGrupo($rowData['grupo']);
            $beneficio->setBeneficio($rowData['beneficio']);
            $beneficio->setFecha($rowData['fecha_mysql']);
            $beneficio->setValor($rowData['inversion']);
            $beneficio->setAprobador($rowData['facilitador']);
            
            $unidadMedida = substr(strtolower($rowData['tiempo']), 0, 1);
            $beneficio->setUnidadmedida($unidadMedida);
            
            $beneficio->setDuracion($rowData['duracion']);

            $existente = $crud->buscarPorCodigo($rowData['codigo']);
            
            if ($existente) {
                if ($crud->actualizarBeneficio($beneficio, $rowData['codigo'])) {
                    $updatedCount++;
                } else {
                    $errorMsg = "Fila $rowNumber: " . $conexion->error;
                    $updateErrors[] = $errorMsg;
                    $response['summary']['errors']++;
                }
            } else {
                if ($crud->crearBeneficio($beneficio)) {
                    $newCount++;
                } else {
                    $errorMsg = "Fila $rowNumber: " . $conexion->error;
                    $insertErrors[] = $errorMsg;
                    $response['summary']['errors']++;
                }
            }
        } catch (Exception $e) {
            $errorMsg = "Fila $rowNumber: " . $e->getMessage();
            $insertErrors[] = $errorMsg;
            $response['summary']['errors']++;
        }
    }

    $response['summary']['new'] = $newCount;
    $response['summary']['updated'] = $updatedCount;
    $response['processed'] = $newCount + $updatedCount;
    $response['status'] = ($newCount > 0 || $updatedCount > 0) ? 'success' : 'error';
    
    $message = "Resumen de carga: <br>";
    $message .= "<strong>$newCount nuevos</strong> beneficios creados<br>";
    $message .= "<strong>$updatedCount actualizados</strong><br>";
    
    if ($response['summary']['errors'] > 0) {
        $message .= "<strong>{$response['summary']['errors']} errores</strong> durante la carga";
    }
    
    $response['message'] = $message;
    
    $response['detailed_data'] = [];
    foreach ($rowsToInsert as $rowInfo) {
        $rowData = $rowInfo['data'];
        $rowNumber = $rowInfo['row_number'];
        
        $estado = 'procesado';
        $errorMsg = '';
        
        foreach ($insertErrors as $error) {
            if (strpos($error, "Fila $rowNumber:") !== false) {
                $estado = 'error';
                $errorMsg = $error;
                break;
            }
        }
        foreach ($updateErrors as $error) {
            if (strpos($error, "Fila $rowNumber:") !== false) {
                $estado = 'error';
                $errorMsg = $error;
                break;
            }
        }
        
        $response['detailed_data'][] = [
            'datos' => $rowData,
            'estado' => $estado,
            'errores' => $errorMsg
        ];
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    $response['validation_errors'] = [$e->getMessage()];
}

echo json_encode($response);
?>