<?php
include("conecta.php");

$fecha_ini = $_GET['fecha_ini'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';
$condicion_fecha = "";

if (!empty($fecha_ini) && !empty($fecha_fin)) {
    $condicion_fecha = "AND DATE(s.fechasolicitud) BETWEEN '$fecha_ini' AND '$fecha_fin'";
}

// Encabezados para archivo CSV
header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=reporte_nomina.csv");

// Abrir la salida estándar como archivo
$output = fopen('php://output', 'w');

// Escribir cabeceras del archivo
//fputcsv($output, ['Cedula', 'Valor', 'Cenco'], ';');

// Consulta ajustada
$sql = "SELECT c.cedula, d.valor, d.cenco
        FROM solicitud s
        INNER JOIN desplazamiento d ON s.ids = d.ids
        INNER JOIN colaboradores c ON s.codigo = c.codigo
        WHERE beneficio = 34 AND d.estado IN (1) $condicion_fecha";

$result = $conexion->query($sql);

// Escribir datos al archivo CSV
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['cedula'], $row['valor'], $row['cenco']], ';');
}

// Cerrar recurso de salida
fclose($output);
exit;
?>
