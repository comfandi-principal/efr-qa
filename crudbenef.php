<?php
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");
$cli = $_SESSION['cli'];
// echo $cli;
$tipo = $_SESSION['tipo'];
$rol = $_SESSION['rol'];

if (!isset($cli)) {
  header("Location: login.php");
}
// Consultar grupos y beneficios
$sql = "
    SELECT b1.idb, b1.beneficio, b1.referencia, b1.descripcion, b1.aprobador, b1.estado,
           g.beneficio AS grupo
    FROM beneficios b1
    LEFT JOIN beneficios g ON b1.referencia = g.idb
    ORDER BY 
      CASE WHEN b1.referencia=0 THEN b1.idb END, 
      b1.referencia, b1.idb
";
$result = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
	<title>Somos EFR</title>
  <link rel="icon" type="image/png" href="assets/img/logoefr.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Estilos de DataTables -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- DataTables -->
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

</head>

<style>
    body {
      font-family: 'Outfit', sans-serif;
    }
</style>

<body class="bg-light">

  <nav class="navbar navbar-default navbar-fixed-top">
    <?php include('nav.php');  ?>
  </nav>


<div class="container mt-5">
  <h3 class="mb-">Gestión de Beneficios</h3>

  <!-- Botones -->
  <button class="btn btn-primary btn-sm mb-3"  data-bs-toggle="modal" data-bs-target="#modalBeneficio" onclick="nuevoGrupo()"><i class="bi bi-plus-circle"></i> Nuevo Grupo</button>
  <button class="btn btn-success btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#modalBeneficio" onclick="nuevoBeneficio()"><i class="bi bi-plus-circle"></i> Nuevo Beneficio</button>

  <!-- Tabla -->
  <div class="table-responsive">
    <table  id="Tabla" class="table table-sm table-striped table-hover mt-4">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Grupo</th>
          <th>Beneficio</th>
          <th>Descripción</th>
          <th>Aprobador</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr class="<?= $row['referencia']==0 ? 'table-secondary fw-bold' : '' ?>">
          <td><?= $row['idb'] ?></td>
          <td><?= $row['referencia']==0 ? '—' : htmlspecialchars($row['grupo']) ?></td>
          <td><?= htmlspecialchars($row['beneficio']) ?></td>
          <td><?= htmlspecialchars($row['descripcion']) ?></td>
          <td><?= htmlspecialchars($row['aprobador']) ?></td>
          <td>
             <span class="<?= $row['estado']=='A' ? 'text-primary' : 'text-danger' ?>">
               <?= $row['estado']=='A' ? 'Activo' : 'Inactivo' ?>
             </span>
          </td>
          <td>
            <button class="btn btn-primary btn-sm mb-3" 
                    onclick='editarBeneficio(<?= json_encode($row) ?>)'>
              <i class="bi bi-pencil"></i>
            </button>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalBeneficio" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" method="post" action="guardarcrudben.php">
      <div class="modal-header">
        <h5 class="modal-title">Registro de Beneficio / Grupo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="idb" id="idb">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Beneficio / Grupo</label>
            <input type="text" class="form-control" name="beneficio" id="beneficio" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Grupo</label>
            <select class="form-select" name="referencia" id="referencia">
              <option value="0">— Es un Grupo —</option>
              <?php
              $grupos = $conexion->query("SELECT idb, beneficio FROM beneficios WHERE referencia=0 ORDER BY beneficio");
              while ($g = $grupos->fetch_assoc()): ?>
                <option value="<?= $g['idb'] ?>"><?= htmlspecialchars($g['beneficio']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" id="descripcion" rows="2"></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Aprobador</label>
            <input type="text" class="form-control" name="aprobador" id="aprobador">
          </div>

          <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select class="form-select" name="estado" id="estado">
              <option value="A">Activo</option>
              <option value="I">Inactivo</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Guardar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function nuevoGrupo() {
  document.querySelector("#idb").value = "";
  document.querySelector("#beneficio").value = "";
  document.querySelector("#descripcion").value = "";
  document.querySelector("#aprobador").value = "";
  document.querySelector("#estado").value = "A";
  document.querySelector("#referencia").value = "0"; // grupo
}

function nuevoBeneficio() {
  document.querySelector("#idb").value = "";
  document.querySelector("#beneficio").value = "";
  document.querySelector("#descripcion").value = "";
  document.querySelector("#aprobador").value = "";
  document.querySelector("#estado").value = "A";
  document.querySelector("#referencia").value = ""; // debe elegir grupo
}

function editarBeneficio(data) {
  document.querySelector("#idb").value = data.idb;
  document.querySelector("#beneficio").value = data.beneficio;
  document.querySelector("#referencia").value = data.referencia;
  document.querySelector("#descripcion").value = data.descripcion;
  document.querySelector("#aprobador").value = data.aprobador;
  document.querySelector("#estado").value = data.estado;
  new bootstrap.Modal(document.getElementById('modalBeneficio')).show();
}
</script>

<script>
    $(document).ready(function () {
        $('#Tabla').DataTable();
    });
</script>

</body>
</html>
