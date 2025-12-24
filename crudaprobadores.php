<?php
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");

// Validación de sesión
if (empty($_SESSION['rol']) || empty($_SESSION['cli']) || empty($_SESSION['cod'])) {
    header("Location: login.php");
    exit;
}

$cli = $_SESSION['cli'] ?? '';
$rol = $_SESSION['rol'] ?? '';
$cod = $_SESSION['cod'] ?? '';
$clv = $_SESSION['clv'] ?? '';

// Obtener lista de aprobadores
$result = $conexion->query("
    SELECT a.ida, a.idc, c.nombres, a.idb, b.beneficio, a.ciudad, cd.descripcion AS nciudad
      FROM aprobador a
     INNER JOIN colaboradores c ON a.idc = c.cedula 
     INNER JOIN beneficios b ON a.idb = b.idb
     INNER JOIN ciudad cd ON a.ciudad = cd.idc
     ORDER BY c.nombres, b.beneficio ASC");

// Beneficios
$resultb = $conexion->query("
    SELECT idb, beneficio 
      FROM beneficios 
     WHERE referencia > 0 
     ORDER BY beneficio ASC");

$beneficios = $resultb->fetch_all(MYSQLI_ASSOC);

// Ciudades
$resultc = $conexion->query("
    SELECT idc, descripcion 
      FROM ciudad 
     WHERE referencia = 1 
     ORDER BY descripcion ASC");

$ciudades = $resultc->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <title>Somos EFR - Auditoría</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

  <link rel="icon" type="image/png" href="assets/img/logoefr.png">
  <link href="assets/css/navbar-top-fixed.css" rel="stylesheet">

  <style>
    body {
      padding-top: 70px; /* evita que el menú tape el contenido */
    }
    table td, table th {
      vertical-align: middle !important;
    }
  </style>
</head>
<body class="bg-light">

<!-- Navbar Bootstrap 5 -->
<nav class="navbar navbar-expand-lg navbar-dark bg-white fixed-top">
  <div class="container-fluid">
    <?php include_once('nav.php'); ?>
  </div>
</nav>

<div class="container">
  <h4 class="mb-4">Gestión de Aprobadores</h4>
  <button class="btn btn-primary btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
    <i class="bi bi-person-plus"></i> Nuevo
  </button>

  <table id="Tabla" class="table table-bordered table-hover align-middle">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Cédula</th>
        <th>Nombres</th>
        <th>Beneficio</th>
        <th>Ciudad</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= (int)$row['ida'] ?></td>
        <td><?= htmlspecialchars($row['idc'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
        <td><?= ucwords(strtolower(htmlspecialchars($row['nombres'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'))) ?></td>
        <td><?= htmlspecialchars($row['beneficio'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
        <td><?= ucwords(strtolower(htmlspecialchars($row['nciudad'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'))) ?></td>
        <td class="text-center">
          <div class="d-inline-flex">
            <button class="btn btn-primary btn-sm me-1"
                    title="Editar"
                    aria-label="Editar"
                    data-bs-toggle="modal" 
                    data-bs-target="#editModal" 
                    data-id="<?= $row['ida'] ?>" 
                    data-idc="<?= $row['idc'] ?>" 
                    data-idb="<?= $row['idb'] ?>" 
                    data-ciudad="<?= $row['ciudad'] ?>">
              <i class="bi bi-pencil-square"></i>
            </button>
            <a href="boraraprob.php?ida=<?= $row['ida'] ?>" 
               class="btn btn-danger btn-sm"
               title="Eliminar"
               aria-label="Eliminar"
               onclick="return confirm('¿Seguro de eliminar?')">
              <i class="bi bi-trash"></i>
            </a>
          </div>
        </td>   
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Modal Crear -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="guardaraprob.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-person-plus"></i> Nuevo Aprobador</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="idc" class="form-label">Cédula</label>
          <input type="text" name="idc" id="idc" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="idb" class="form-label">Beneficio</label>
          <select name="idb" id="idb" class="form-control" required>
            <option value="">-</option>
            <?php foreach($beneficios as $b): ?>
              <option value="<?= $b['idb'] ?>"><?= htmlspecialchars($b['beneficio'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="ciudad" class="form-label">Ciudad</label>
          <select name="ciudad" id="ciudad" class="form-control" required>
            <option value="">-</option>
            <?php foreach($ciudades as $c): ?>
              <option value="<?= $c['idc'] ?>"><?= htmlspecialchars($c['descripcion'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Editar -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="actaprobador.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Editar Aprobador</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="ida" id="edit_ida">
        <div class="mb-3">
          <label for="edit_idc" class="form-label">Cédula</label>
          <input type="text" name="idc" id="edit_idc" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="edit_idb" class="form-label">Beneficio</label>
          <select name="idb" id="edit_idb" class="form-control" required>
            <option value="">-</option>
            <?php foreach($beneficios as $b): ?>
              <option value="<?= $b['idb'] ?>"><?= htmlspecialchars($b['beneficio'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="edit_ciudad" class="form-label">Ciudad</label>
          <select name="ciudad" id="edit_ciudad" class="form-control" required>
            <option value="">-</option>
            <?php foreach($ciudades as $c): ?>
              <option value="<?= $c['idc'] ?>"><?= htmlspecialchars($c['descripcion'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Actualizar</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap 5 Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;
    document.getElementById('edit_ida').value = button.getAttribute('data-id');
    document.getElementById('edit_idc').value = button.getAttribute('data-idc');

    // Seleccionar beneficio
    const idb = button.getAttribute('data-idb');
    document.querySelectorAll('#edit_idb option').forEach(opt => {
      opt.selected = (opt.value === idb);
    });

    // Seleccionar ciudad
    const ciudad = button.getAttribute('data-ciudad');
    document.querySelectorAll('#edit_ciudad option').forEach(opt => {
      opt.selected = (opt.value === ciudad);
    });
  });

  // Inicializar DataTable
  $(document).ready(function () {
    $('#Tabla').DataTable({
      responsive: true,
      language: {
        url: "//cdn.datatables.net/plug-ins/1.11.5/i18n/es_es.json"
      }
    });
  });
</script>

</body>
</html>
