<?php
header('Content-Type: application/json');
require_once("../conecta.php");

try {
    $tipo = $_POST['tipo'] ?? '';
    $referencia = $_POST['referencia'] ?? 0;
    
    $sql = "SELECT idj, descripcion FROM jeranquia WHERE estado = 'Activo'";
    
    switch($tipo) {
        case 'direccion':
            $sql .= " AND tipo = 4"; // ID para Dirección
            break;
        case 'gerencia':
            $sql .= " AND tipo = 6 AND referencia = $referencia"; // ID para Gerencia
            break;
        case 'jefatura':
            $sql .= " AND tipo = 7 AND referencia = $referencia"; // ID para Jefatura
            break;
        case 'coordinacion':
            $sql .= " AND tipo = 3 AND referencia = $referencia"; // ID para Coordinación
            break;
        default:
            throw new Exception("Tipo no válido");
    }
    
    $result = $conexion->query($sql);
    
    if (!$result) {
        throw new Exception("Error en la consulta: " . $conexion->error);
    }
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    echo json_encode($data);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}