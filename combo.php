<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['idj'])) {
    $idj = $_POST['idj'];

    include("conecta.php");

    // Utiliza el marcador de posición '?' en la consulta
    $sql = "SELECT idcb, c.idb, b.beneficio, detalle, c.descripcion
              FROM combos c
             INNER JOIN beneficios b ON c.idb = b.idb
             WHERE c.idb = ?";

    // Preparar la consulta
    $stmt = $conexion->prepare($sql);

    // Verificar si la preparación fue exitosa
    if (!$stmt) {
        die('Error al preparar la consulta: ' . $conexion->error);
    }

    // Vincular el parámetro
    $stmt->bind_param("i", $idj);  // 'i' indica que es un entero

    // Ejecutar la consulta
    $stmt->execute();

    // Obtener el resultado
    $result = $stmt->get_result();

    // Crear un array para almacenar los resultados
    $data = array();

    // Iterar por los resultados y guardarlos en el array
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    // Devolver los resultados como JSON
    header('Content-Type: application/json');
    echo json_encode($data);

    // Cerrar la declaración y la conexión
    $stmt->close();
    $conexion->close();
}
?>
