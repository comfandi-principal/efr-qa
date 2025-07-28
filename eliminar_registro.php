<?php
header('Content-Type: application/json');
include('conecta.php');

$id = $_POST['id'] ?? 0;
$tipo = $_POST['tipo'] ?? '';

if (!$id || !$tipo) {
    echo json_encode(['success' => false, 'message' => 'Faltan parámetros']);
    exit;
}

try {
    // Verificar si el registro tiene dependencias
    $sqlCheck = "SELECT COUNT(*) as count FROM jeranquia WHERE referencia = ?";
    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $id);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['count'] > 0) {
        throw new Exception("No se puede eliminar porque tiene elementos dependientes");
    }
    
    // Eliminar el registro
    $sql = "DELETE FROM jeranquia WHERE idj = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registro eliminado exitosamente']);
    } else {
        throw new Exception("Error al eliminar el registro: " . $stmt->error);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>