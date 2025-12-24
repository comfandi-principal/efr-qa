<?php
include("conecta.php");
session_start();
$cod = $_SESSION['cod'];
$tipo = $_GET['tipo'];
$fecha_inicio = $_GET['fecha_inicio'] ?? date("Y-m-01");
$fecha_fin = $_GET['fecha_fin'] ?? date("Y-m-t");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=reporte_${tipo}_" . date("Ymd_His") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

if ($tipo === 'vencen') {
    $sql = "SELECT c.codigo,c.nombre,c.cencos,
                COUNT(CASE WHEN nc.motivo NOT IN (1,6) THEN 1 END) AS prorrogas,
                MAX(nc.fechainicio) AS ultima_fechainicio,
                MAX(nc.fechafin) AS ultima_fechafin,
                c.codcargo,c.nomcargo,c.tipo_contrato,c.nombre_tipo_contrato,
                c.motivopro,c.motivoprorroga,c.sodcond,c.nomsod,
                c.codjefe,c.jefenom,c.direccion,c.gerencia,c.jefatura,c.coord,c.punto,
                c.dependencia,c.tipoplaza,c.nomplanta,fechavenplanta
          FROM contratos c
          INNER JOIN novedadcontrato nc ON c.codigo = nc.codigo
          INNER JOIN colaboradores cb ON c.codjefe = cb.codigo
          WHERE c.codjefe = ?
          GROUP BY c.codigo, c.nombre, c.cencos, c.codcargo, c.nomcargo,
         c.tipo_contrato, c.nombre_tipo_contrato, c.motivopro,
         c.motivoprorroga, c.sodcond, c.nomsod, c.codjefe, c.jefenom,
         c.direccion, c.gerencia, c.jefatura, c.coord, c.punto,
         c.dependencia, c.tipoplaza, c.nomplanta, c.fechavenplanta, cb.cedula
        HAVING MAX(nc.fechafin) BETWEEN ? AND ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iss", $cod, $fecha_inicio, $fecha_fin);
} else {
    $sql = "SELECT c.codigo,c.nombre,c.cencos,
                COUNT(CASE WHEN nc.motivo IN (6) THEN 1 END) AS prorrogas,
                MAX(nc.fechainicio) AS ultima_fechainicio,
                MAX(nc.fechafin) AS ultima_fechafin,
                c.codcargo,c.nomcargo,c.tipo_contrato,c.nombre_tipo_contrato,
                c.motivopro,c.motivoprorroga,c.sodcond,c.nomsod,
                c.codjefe,c.jefenom,c.direccion,c.gerencia,c.jefatura,c.coord,c.punto,
                c.dependencia,c.tipoplaza,c.nomplanta,fechavenplanta,
          FROM contratos c
          INNER JOIN novedadcontrato nc ON c.codigo = nc.codigo
          INNER JOIN colaboradores cb ON c.codjefe = cb.codigo
          WHERE c.codjefe = ?
          GROUP BY c.codigo, c.nombre, c.cencos, c.codcargo, c.nomcargo,
         c.tipo_contrato, c.nombre_tipo_contrato, c.motivopro,
         c.motivoprorroga, c.sodcond, c.nomsod, c.codjefe, c.jefenom,
         c.direccion, c.gerencia, c.jefatura, c.coord, c.punto,
         c.dependencia, c.tipoplaza, c.nomplanta, c.fechavenplanta, cb.cedula
        HAVING MAX(nc.fechafin) BETWEEN ? AND ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iss", $cod, $fecha_inicio, $fecha_fin);
}

$stmt->execute();
$resultado = $stmt->get_result();

echo "<table border='1'>";
echo "<tr><th>Codigo</th><th>Nombre</th><th>Cenco</th><th>Prorrogas</th><th>Ultimafechainicio</th><th>Ultimafechafin</th><th>codcargo</th><th>Cargo</th><th>TipoContrato</th><th>Contrato</th><th>CodMotivoProrroga</th><th>MotivoProrroga</th>
          <th>Sodcond</th><th>Nomsod</th><th>Codjefe</th><th>Jefenom</th><th>Direccion</th><th>Gerencia</th><th>Jefatura</th><th>coord</th><th>Punto</th><th>Dependencia</th><th>Tipoplaza</th><th>Nomplanta</th><th>fechavenplanta</th>";
while ($fila = $resultado->fetch_assoc()) {
    echo "<tr>";
    foreach ($fila as $valor) {
        echo "<td>" . htmlspecialchars($valor) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";

$stmt->close();
$conexion->close();
?>
