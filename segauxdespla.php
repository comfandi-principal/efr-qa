<?php
  
date_default_timezone_set("America/Lima");
session_start();
error_reporting(0);

include("conecta.php");

$cli = $_SESSION['cli'];
$rol = $_SESSION['rol'];

if (!isset($rol)) {
  header("Location: login.php");
}

$fecha_ini = $_POST['fecha_ini'] ?? '';
$fecha_fin = $_POST['fecha_fin'] ?? '';
$condicion_fecha = '';

if (!empty($fecha_ini) && !empty($fecha_fin)) {
  $condicion_fecha = "AND DATE(s.fechasolicitud) BETWEEN '$fecha_ini' AND '$fecha_fin'";
}

$sql = "SELECT s.ids,s.codigo,c.nombres,c.cedula,d.cenco,d.origen,d.destino,
               CASE WHEN d.tipov = 1 THEN 'Moto' WHEN d.tipov = 2 THEN 'Automovil' END as vehiculo, 
               CASE WHEN d.tiporuta = 1 THEN 'Ida y vuelta' WHEN d.tiporuta = 0 THEN 'Solo ida' END AS ruta, 
               d.distancia, d.valor, s.fecha,s.fechasolicitud,
               CASE WHEN d.estado = 1 THEN 'Aprobado' WHEN d.estado = '2' THEN 'Rechazado' END AS nestado
        FROM solicitud s
        INNER JOIN desplazamiento d ON s.ids = d.ids
        INNER JOIN colaboradores c ON s.codigo = c.codigo
        WHERE beneficio = 34 AND d.estado IN (1,2)
        $condicion_fecha";

$result1 = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión desplazamiento</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  <link rel="icon" type="image/png" href="assets/img/logoefr.png">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
</head>
<body class="p-4">

<nav class="navbar navbar-default navbar-fixed-top">
    <?php   include('nav.php');  ?>
  </nav>

<h2>Gestión desplazamiento</h2>

<form method="POST" class="row g-2 align-items-end mb-4">
  <div class="col-auto">
    <label for="fecha_ini" class="form-label">Desde</label>
    <input type="date" class="form-control" id="fecha_ini" name="fecha_ini" value="<?php echo htmlspecialchars($fecha_ini); ?>">
  </div>
  <div class="col-auto">
    <label for="fecha_fin" class="form-label">Hasta</label>
    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="<?php echo htmlspecialchars($fecha_fin); ?>">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-outline-primary btn-sm">Filtrar</button>
    <a href="segauxdespla.php" class="btn btn-outline-secondary btn-sm">Limpiar</a>
  </div>
  <div class="col-auto">
    <a href="exportar_desplazamientos.php?fecha_ini=<?php echo urlencode($fecha_ini); ?>&fecha_fin=<?php echo urlencode($fecha_fin); ?>" class="btn btn-outline-success btn-sm">Exportar Excel</a>
  </div>
  <div class="col-auto">
    <a href="exportar_despnomina.php?fecha_ini=<?php echo urlencode($fecha_ini); ?>&fecha_fin=<?php echo urlencode($fecha_fin); ?>" class="btn btn-outline-success btn-sm">Exportar Nomina</a>
  </div>
</form>

<table id="Tabla" class="table table-sm table-striped">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Código</th>
      <th>Nombres</th>
      <th>Cédula</th>
      <th>Cenco</th>
      <th>Origen</th>
      <th>Destino</th>
      <th>Vehiculo</th>
      <th>Ruta</th>
      <th>Distancia</th>
      <th>Valor</th>
      <th>Fecha Reporte</th>
      <th>Fecha Solicitud</th>
      <th>Estado</th>
    </tr>
  </thead>
  <tbody>
    <?php $i = 0; while ($row = $result1->fetch_assoc()) { $i++; ?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['codigo']; ?></td>
      <td><?php echo $row['nombres']; ?></td>
      <td><?php echo $row['cedula']; ?></td>
      <td><?php echo $row['cenco']; ?></td>
      <td><?php echo $row['origen']; ?></td>
      <td><?php echo $row['destino']; ?></td>
      <td><?php echo $row['vehiculo']; ?></td>
      <td><?php echo $row['ruta']; ?></td>
      <td class="text-end"><?php echo number_format($row['distancia'], 0, '', '.'); ?></td>
      <td class="text-end"><?php echo number_format($row['valor'], 0, '', '.'); ?></td>
      <td><?php echo $row['fecha']; ?></td>
      <td><?php echo $row['fechasolicitud']; ?></td>
      <td><?php echo $row['nestado']; ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<script>
  $(document).ready(function () {
    $('#Tabla').DataTable();
  });
</script>

</body>
</html>
