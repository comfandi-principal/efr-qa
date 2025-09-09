<?php
require "conecta.php";

$idb = $_POST['idb'] ?? '';
$beneficio = $_POST['beneficio'] ?? '';
$referencia = $_POST['referencia'] ?? 0;
$descripcion = $_POST['descripcion'] ?? '';
$aprobador = $_POST['aprobador'] ?? '';
$estado = $_POST['estado'] ?? 'A';

if ($idb) {
    // Editar
    $stmt = $conexion->prepare("UPDATE beneficios SET beneficio=?, referencia=?, descripcion=?, aprobador=?, estado=? WHERE idb=?");
    $stmt->bind_param("sisssi", $beneficio, $referencia, $descripcion, $aprobador, $estado, $idb);
    $stmt->execute();
} else {
    // Crear
    $stmt = $conexion->prepare("INSERT INTO beneficios (beneficio, referencia, descripcion, aprobador, estado) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sisss", $beneficio, $referencia, $descripcion, $aprobador, $estado);
    $stmt->execute();
}

header("Location: crudbenef.php");
exit;
