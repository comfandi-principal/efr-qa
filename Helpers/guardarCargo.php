<?php
header('Content-Type: application/json');

require_once("../conecta.php");
require_once '../Models/Jeranquia.php';
require_once '../Actions/Crud_Jeranquia.php';

// Mapeo de tipos a ID de estructura
$mapTipoToIdc = [
    'direccion' => 4,
    'gerencia' => 6,
    'jefatura' => 7,
    'coordinacion' => 3
];

try {
    $nombre = $_POST['nombre'] ?? '';
    $tipoCargo = $_POST['tipo_cargo'] ?? '';
    
    if (empty($nombre) || empty($tipoCargo)) {
        throw new Exception("Datos incompletos para guardar el cargo");
    }

    if (!isset($mapTipoToIdc[$tipoCargo])) {
        throw new Exception("Tipo de cargo no válido");
    }

    $idc = $mapTipoToIdc[$tipoCargo];

    // Obtener conexión PDO
    // global $conexion;
    $conexion;

    $crudJeranquia = new CrudJeranquia($conexion);

    // Insertar nuevo cargo
    $nuevoId = $crudJeranquia->crearJeranquia($nombre, $idc);

    echo json_encode([
        'success' => true,
        'message' => 'Cargo guardado correctamente',
        'id' => $nuevoId
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>