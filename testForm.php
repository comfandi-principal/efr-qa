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

$accion = $_POST['accion'] ?? '';
$tipo = $_POST['tipo'] ?? '';
$nivel = $_POST['nivel'] ?? 0;

$nombre = '';
$referencia = null;
$id = $_POST['id'] ?? 0;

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

    // MODIFICACIÓN PARA SOPORTAR EDICIÓN
    if ($accion === 'editar' && $id) {
        // Actualización de registro existente
        if ($referencia === null) {
            $sql = "UPDATE jeranquia SET descripcion = ? WHERE idj = ?";
            $stmt = $conexion->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Error en preparación de consulta: " . $conexion->error);
            }
            
            $stmt->bind_param("si", $nombre, $id);
        } else {
            $sql = "UPDATE jeranquia SET descripcion = ?, referencia = ? WHERE idj = ?";
            $stmt = $conexion->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Error en preparación de consulta: " . $conexion->error);
            }
            
            $stmt->bind_param("sii", $nombre, $referencia, $id);
        }
        
        $tipoNombres = [
            'direccion' => 'Dirección',
            'gerencia' => 'Gerencia',
            'jefatura' => 'Jefatura',
            'coordinacion' => 'Coordinación'
        ];
        
        $mensaje = $tipoNombres[$tipo] . ' actualizada exitosamente';
    } else {
        // Creación de nuevo registro (código existente)
        if ($referencia === null) {
            $sql = "INSERT INTO jeranquia (descripcion, tipo, estado) VALUES (?, ?, 1)";
            $stmt = $conexion->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Error en preparación de consulta: " . $conexion->error);
            }
            
            $stmt->bind_param("si", $nombre, $nivel);
        } else {
            $sql = "INSERT INTO jeranquia (descripcion, tipo, referencia, estado) VALUES (?, ?, ?, 1)";
            $stmt = $conexion->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Error en preparación de consulta: " . $conexion->error);
            }
            
            $stmt->bind_param("sii", $nombre, $nivel, $referencia);
        }
        
        $tipoNombres = [
            'direccion' => 'Dirección',
            'gerencia' => 'Gerencia',
            'jefatura' => 'Jefatura',
            'coordinacion' => 'Coordinación'
        ];
        
        $mensaje = $tipoNombres[$tipo] . ' creada exitosamente';
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => $mensaje
        ]);
    } else {
        throw new Exception("Error al ejecutar consulta: " . $stmt->error);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>