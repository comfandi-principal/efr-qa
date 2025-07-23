<?php
/*$post = $_POST;

echo '<pre>';
var_dump($_POST);

 foreach ($_POST['beneficiarios'] as $beneficiarios) {
    echo $beneficiarios['nombre'] . ', ';
    echo $beneficiarios['parentesco'] . ', ';
    echo $beneficiarios['documento'] . ', ';
}
echo '</pre>';echo '<pre>';
foreach ($post as $posts) {
    var_dump($posts);
}
echo '</pre>'; */

session_start();
if ($_SESSION['rol'] != 2) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

include('conecta.php');

// Recibir datos
$accion = $_POST['accion'] ?? '';
$direccionId = $_POST['direccion'] ?? null;
$gerenciaId = $_POST['gerencia'] ?? null;
$jefaturaId = $_POST['jefatura'] ?? null;
$coordinacionNombre = trim($_POST['coordinacion'] ?? '');

// Validar datos
if (empty($coordinacionNombre)) {
    echo json_encode(['success' => false, 'message' => 'El nombre de la coordinación es obligatorio']);
    exit;
}

try {
    // Determinar el nivel según la jerarquía seleccionada
    $referencia = null;
    $nivel = 4; // Nivel para coordinaciones
    
    if ($jefaturaId) {
        $referencia = $jefaturaId;
    } elseif ($gerenciaId) {
        $referencia = $gerenciaId;
    } elseif ($direccionId) {
        $referencia = $direccionId;
    } else {
        echo json_encode(['success' => false, 'message' => 'Debe seleccionar al menos una dirección']);
        exit;
    }

    // Insertar en la base de datos usando los campos correctos
    $sql = "INSERT INTO jeranquia (descripcion, tipo, referencia, estado) VALUES (?, ?, ?, 1)";
    $stmt = $conexion->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Error en preparación de consulta: " . $conexion->error);
    }
    
    $stmt->bind_param("sii", $coordinacionNombre, $nivel, $referencia);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => ($accion == 'crear') 
                ? 'Coordinación creada exitosamente' 
                : 'Coordinación actualizada exitosamente'
        ]);
    } else {
        throw new Exception("Error al ejecutar consulta: " . $stmt->error);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>