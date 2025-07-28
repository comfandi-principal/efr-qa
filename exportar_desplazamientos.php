<?php
include("conecta.php");

$fecha_ini = $_GET['fecha_ini'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';
$condicion_fecha = "";

if (!empty($fecha_ini) && !empty($fecha_fin)) {
    $condicion_fecha = "AND DATE(s.fechasolicitud) BETWEEN '$fecha_ini' AND '$fecha_fin'";
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=reporte_desplazamientos.xls");

echo "<table border='1'>";
echo "<tr>
        <th>Codigo</th><th>Nombres</th><th>Cedula</th><th>Cenco</th><th>Origen</th><th>Destino</th>
        <th>Vehiculo</th><th>Ruta</th><th>Distancia</th><th>Fecha Reporte</th><th>Fecha Solicitud</th><th>Estado</th>
      </tr>";

$sql = "SELECT s.codigo,c.nombres,c.cedula,d.cenco,d.origen,d.destino,
               CASE WHEN d.tipov = 1 THEN 'Moto' WHEN d.tipov = 2 THEN 'Automovil' END AS vehiculo,
               CASE WHEN d.tiporuta = 1 THEN 'Ida y vuelta' WHEN d.tiporuta = 0 THEN 'Solo ida' END AS ruta,
               d.distancia,d.valor,s.fecha,s.fechasolicitud,CASE WHEN d.estado = 1 THEN 'Aprobado' WHEN d.estado = 2 THEN 'Rechazado' END AS nestado
        FROM solicitud s
        INNER JOIN desplazamiento d ON s.ids = d.ids
        INNER JOIN colaboradores c ON s.codigo = c.codigo
        WHERE beneficio = 34 AND d.estado IN (1,2) $condicion_fecha";

$result = $conexion->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['codigo']}</td><td>{$row['nombres']}</td><td>{$row['cedula']}</td><td>{$row['cenco']}</td>
            <td>{$row['origen']}</td><td>{$row['destino']}</td><td>{$row['vehiculo']}</td><td>{$row['ruta']}</td>
            <td>{$row['distancia']}</td><td>{$row['fecha']}</td><td>{$row['fechasolicitud']}</td><td>{$row['nestado']}</td>
          </tr>";
}
echo "</table>";
?>
