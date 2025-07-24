<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if ($_SESSION['rol'] != 2) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

include('conecta.php');

$logFile = 'debug.log';
$logContent = "[" . date('Y-m-d H:i:s') . "] Inicio del proceso\n";
$logContent .= "Datos recibidos:\n" . print_r($_POST, true) . "\n";

$accion = $_POST['accion'] ?? '';
$tipo = $_POST['tipo'] ?? '';
$nivel = $_POST['nivel'] ?? 0;

$nombre = '';
$referencia = null;

try {
    switch($tipo) {
        case 'direccion':
            $nombre = trim($_POST['nombre'] ?? '');
            $referencia = null;
            break;
            
        case 'gerencia':
            $nombre = trim($_POST['nombre'] ?? '');
            $referencia = $_POST['direccion'] ?? null;
            break;
            
        case 'jefatura':
            $nombre = trim($_POST['nombre'] ?? '');
            $referencia = $_POST['gerencia'] ?? null;
            break;
            
        case 'coordinacion':
            $nombre = trim($_POST['nombre'] ?? '');
            $referencia = $_POST['jefatura'] ?? null;
            
            if (!$referencia) $referencia = $_POST['gerencia'] ?? null;
            if (!$referencia) $referencia = $_POST['direccion'] ?? null;
            break;
            
        default:
            throw new Exception("Tipo de jerarquía no válido: $tipo");
    }

    if (empty($nombre)) {
        throw new Exception("El nombre es obligatorio");
    }
    
    if ($nivel > 1 && !$referencia) {
        throw new Exception("Debe seleccionar una referencia válida");
    }

    $logContent .= "Datos procesados: nombre=$nombre, referencia=$referencia, nivel=$nivel\n";

    // SOLUCIÓN: Manejo correcto de valores nulos
    if ($referencia === null) {
        $sql = "INSERT INTO jeranquia (descripcion, tipo, estado) VALUES (?, ?, 1)";
        $stmt = $conexion->prepare($sql);
        
        if (!$stmt) {
            $error = $conexion->error;
            $logContent .= "Error en preparación de consulta: $error\n";
            throw new Exception("Error en preparación de consulta: $error");
        }
        
        $stmt->bind_param("si", $nombre, $nivel);
    } else {
        $sql = "INSERT INTO jeranquia (descripcion, tipo, referencia, estado) VALUES (?, ?, ?, 1)";
        $stmt = $conexion->prepare($sql);
        
        if (!$stmt) {
            $error = $conexion->error;
            $logContent .= "Error en preparación de consulta: $error\n";
            throw new Exception("Error en preparación de consulta: $error");
        }
        
        $stmt->bind_param("sii", $nombre, $nivel, $referencia);
    }
    
    if ($stmt->execute()) {
        $tipoNombres = [
            'direccion' => 'Dirección',
            'gerencia' => 'Gerencia',
            'jefatura' => 'Jefatura',
            'coordinacion' => 'Coordinación'
        ];
        
        $mensaje = ($accion == 'crear') 
            ? $tipoNombres[$tipo] . ' creada exitosamente' 
            : $tipoNombres[$tipo] . ' actualizada exitosamente';
            
        $logContent .= "Operación exitosa: $mensaje\n";
        file_put_contents($logFile, $logContent, FILE_APPEND);
        
        echo json_encode([
            'success' => true,
            'message' => $mensaje
        ]);
    } else {
        $error = $stmt->error;
        $logContent .= "Error al ejecutar consulta: $error\n";
        file_put_contents($logFile, $logContent, FILE_APPEND);
        throw new Exception("Error al ejecutar consulta: $error");
    }
} catch (Exception $e) {
    $logContent .= "Error: " . $e->getMessage() . "\n";
    file_put_contents($logFile, $logContent, FILE_APPEND);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}