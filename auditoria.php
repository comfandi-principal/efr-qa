<?php
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");

// Validación de sesión
if (empty($_SESSION['rol'])) {
    header("Location: login.php");
    exit;
}

$cli = $_SESSION['cli'] ?? '';
$rol = $_SESSION['rol'] ?? '';
$cod = $_SESSION['cod'] ?? '';
$clv = $_SESSION['clv'] ?? '';

// Consulta auditoría
$cons = "SELECT a.ids,
                s.codigo,
                c.nombres,
                b.beneficio AS ngrupo,
                b1.beneficio AS nbeneficio,
                a.campo,
                a.valorini,
                a.valorfin,
                a.usuario,
                c1.nombres AS nusuario,
                a.fecha
         FROM auditoria a
         LEFT JOIN solicitud s ON a.ids = s.ids
         LEFT JOIN colaboradores c ON s.codigo = c.codigo
         LEFT JOIN beneficios b ON s.grupo = b.idb
         LEFT JOIN beneficios b1 ON s.beneficio = b1.idb
         LEFT JOIN colaboradores c1 ON a.usuario = c1.codigo
         ORDER BY a.fecha DESC";

$result = $conexion->query($cons);

// Validar error en la consulta
if (!$result) {
    die("Error en la consulta: " . $conexion->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <title>Somos EFR - Auditoría</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/navbar-top-fixed.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="assets/img/logoefr.png">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

  <style>
    .content { margin-top: 80px; }
    table td, table th { vertical-align: middle !important; }
  </style>
</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
    <?php   include('nav.php');  ?>
  </nav>



<div class="container">
    <div class="content">
        <h3>Auditoría de cambios</h3>
        <hr>
        <div class="table-responsive">
            <table id="Tabla" class="table table-striped table-bordered table-condensed">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center">Ids</th>
                        <th class="text-center">Código</th>
                        <th class="text-center">Nombres</th>
                        <th class="text-center">Grupo</th>
                        <th class="text-center">Beneficio</th>
                        <th class="text-center">Campo</th>
                        <th class="text-center">Valor anterior</th>
                        <th class="text-center">Valor nuevo</th>
                        <th class="text-center">Usuario</th>
                        <th class="text-center">Nombre usuario</th>
                        <th class="text-center">Fecha modificación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['ids']) ?></td>
                            <td><?= htmlspecialchars($row['codigo']) ?></td>
                            <td><?= htmlspecialchars($row['nombres']) ?></td>
                            <td><?= htmlspecialchars($row['ngrupo']) ?></td>
                            <td><?= htmlspecialchars($row['nbeneficio']) ?></td>
                            <td><?= htmlspecialchars($row['campo']) ?></td>
                            <td><?= htmlspecialchars($row['valorini']) ?></td>
                            <td><?= htmlspecialchars($row['valorfin']) ?></td>
                            <td><?= htmlspecialchars($row['usuario']) ?></td>
                            <td><?= htmlspecialchars($row['nusuario']) ?></td>
                            <td><?= htmlspecialchars($row['fecha']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function () {
    $('#Tabla').DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.11.5/i18n/es_es.json"
        }
    });
});
</script>

</body>
</html>
