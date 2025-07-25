<?php
include('conecta.php');
$tipo = $_POST['tipo'] ?? '';

// Mapear tipo a nivel
$niveles = [
    'direccion' => 1,
    'gerencia' => 2,
    'jefatura' => 3,
    'coordinacion' => 4
];

$nivel = $niveles[$tipo] ?? 0;

if (!$nivel) {
    echo "<div class='alert alert-danger'>Tipo no válido</div>";
    exit;
}

// Consulta para obtener registros de ese nivel
$sql = "SELECT idj, descripcion FROM jeranquia WHERE tipo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $nivel);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-info'>No hay registros disponibles para este tipo</div>";
    exit;
}

$html = '';
while ($row = $result->fetch_assoc()) {
    $html .= "<div class='registro-item'>
                <div>
                    <div class='registro-nombre'>{$row['descripcion']}</div>
                </div>
                <div class='registro-acciones'>
                    <button class='btn btn-editar btn-editar-registro' data-id='{$row['idj']}'>
                        <i class='fas fa-edit me-1'></i>&nbsp;Editar
                    </button>
                    <button class='btn btn-eliminar btn-eliminar-registro' data-id='{$row['idj']}'>
                        <i class='fas fa-trash me-1'></i>&nbsp;Eliminar
                    </button>
                </div>
              </div>";
}

echo $html;
?>