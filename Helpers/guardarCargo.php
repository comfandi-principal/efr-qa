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
    $referencia = $_POST['referencia'] ?? 0;
    
    if (empty($nombre) || empty($tipoCargo)) {
        throw new Exception("Datos incompletos");
    }
    
    $mapTipoToIdc = [
        'direccion' => 4,
        'gerencia' => 6,
        'jefatura' => 7,
        'coordinacion' => 3
    ];
    
    if (!isset($mapTipoToIdc[$tipoCargo])) {
        throw new Exception("Tipo de cargo no válido");
    }
    
    $idc = $mapTipoToIdc[$tipoCargo];
    $crudJeranquia = new CrudJeranquia($conexion);
    
    // Verificar si el nombre ya existe
    if ($crudJeranquia->existeNombre($nombre, $idc)) {
        throw new Exception("Este nombre de cargo ya existe");
    }
    
    // Crear el cargo con la referencia adecuada
    if ($tipoCargo === "direccion") {
        $id = $crudJeranquia->crearJeranquia($nombre, $idc);
    } else {
        // Para otros cargos, usamos la referencia
        $id = $crudJeranquia->crearJeranquia($nombre, $idc, $referencia);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Cargo creado exitosamente',
        'id' => $id
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>