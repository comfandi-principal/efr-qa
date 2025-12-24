<?php
// convoca.php
session_start();
date_default_timezone_set("America/Lima");
error_reporting(E_ALL);

// seguridad básica: validar sesión
if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit();
}

include "conecta.php"; // debe definir $conexion (mysqli)

// Traer listas para selects (analistas y cargos)
$analistasSel = $conexion->query("SELECT codigo, nombres FROM colaboradores WHERE cargo = 540 AND estado='A' ORDER BY nombres");
$analistasCon = $conexion->query("SELECT cedula, nombres FROM colaboradores WHERE jefe = 35837 AND estado='A' ORDER BY nombres");
$cargos = $conexion->query("
  SELECT j.idj AS idcg, CONCAT(j.descripcion,' - ', j1.descripcion) AS cargo
  FROM jeranquia j
  INNER JOIN jeranquia j1 ON j.referencia = j1.idj
  WHERE j.tipo = 5
  ORDER BY j.descripcion ASC
");
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Somos efr</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body { background:#f6f8fb; font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue"; }
    .card { border-radius: 12px; box-shadow: 0 6px 18px rgba(23,32,64,0.04); }
    .small-input { font-size:0.9rem; }
    .table tbody tr { font-size: 0.95rem; }
    .modal-lg { max-width: 900px; }
    #tablaConv tbody td { font-size: 85%; vertical-align: middle; }
    .required-label::after {
      content: " *";
      color: red;
      font-weight: bold;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
  <div class="container-fluid">
    <?php include('nav.php'); ?>
  </div>
</nav>

<div class="container">
  <div class="card mb-4">
    <div class="card-body d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-0">Listado de Convocatorias</h5>
        <small class="text-muted">Gestiona, crea y edita convocatorias sin recargar</small>
      </div>
      <div>
        <button class="btn btn-primary" id="btnNuevo">
          <i class="bi bi-plus-lg"></i> Nuevo
        </button>
      </div>
    </div>
  </div>

  <div class="card p-3">
    <div class="table-responsive">
      <table id="tablaConv" class="table table-hover w-100">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Convocatoria</th>
            <th>Req</th>
            <th>Fecha fin</th>
            <th>Analista</th>
            <th>Analista C.</th>
            <th>Adjunto</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalForm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form id="formConv" class="modal-content needs-validation" novalidate>
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTitle">Nueva Convocatoria</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="action" id="action" value="create">
        <input type="hidden" name="idcb" id="idcb" value="">
        <div class="row g-3">

          <div class="col-md-9">
            <label class="form-label required-label">Cargo</label>
            <select name="detalle" id="detalle" class="form-select" required>
              <option value="">Seleccione...</option>
              <?php if ($cargos) while($r=$cargos->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($r['idcg']) ?>"><?= htmlspecialchars($r['cargo']) ?></option>
              <?php endwhile; ?>
            </select>
            <div class="invalid-feedback">El cargo es requerido.</div>
          </div>

          <div class="col-md-3">
            <label class="form-label required-label">Fecha fin Convocatoria</label>
            <input type="date" name="fecha" id="fecha" class="form-control" required>
            <div class="invalid-feedback">La fecha es requerida.</div>
          </div>

          <div class="col-md-4">
            <label class="form-label required-label">Num requerimiento</label>
            <input type="text" name="req" id="req" class="form-control small-input" required>
          </div>

          <div class="col-md-4">
            <label class="form-label required-label">Salario</label>
            <input type="text" name="salarion" id="salarion" class="form-control small-input" required>
          </div>

          <div class="col-md-4">
            <label class="form-label required-label">Jornada</label>
            <input type="text" name="jornada" id="jornada" class="form-control small-input" required>
          </div>

          <div class="col-md-4">
            <label class="form-label required-label">Tipo plaza</label>
            <input type="text" name="tplaza" id="tplaza" class="form-control small-input" required>
          </div>

          <div class="col-md-4">
            <label class="form-label required-label">Motivo</label>
            <input type="text" name="motivo" id="motivo" class="form-control small-input" required>
          </div>

          <div class="col-md-4">
            <label class="form-label required-label">Estado</label>
            <select name="estado" id="estado" class="form-select">
              <option value="1">Activo</option>
              <option value="0">Inactivo</option>
              <option value="2">Cerrada</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label required-label">Analista selección</label>
            <select name="analista" id="analista" class="form-select" required>
              <option value="">--</option>
              <?php if ($analistasSel) mysqli_data_seek($analistasSel,0); while($r=$analistasSel->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($r['codigo']) ?>"><?= htmlspecialchars($r['nombres']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label required-label">Analista contratación</label>
            <select name="analistac" id="analistac" class="form-select" required>
              <option value="">--</option>
              <?php if ($analistasCon) mysqli_data_seek($analistasCon,0); while($r=$analistasCon->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($r['cedula']) ?>"><?= htmlspecialchars($r['nombres']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-12">
            <label id="lblDescripcion" class="form-label required-label">Descripción (PDF)</label>
            <input type="file" name="descripcion" id="descripcion" class="form-control form-control-sm" multiple>
          </div>

          <div class="col-md-4 form-check">
            <input class="form-check-input" type="checkbox" id="teletrabajo" name="teletrabajo" value="1">
            <label class="form-check-label" for="teletrabajo">Teletrabajo</label>
          </div>

          <div class="col-md-4 form-check">
            <input class="form-check-input" type="checkbox" id="notificar" name="notificar" value="1">
            <label class="form-check-label" for="notificar">Notificar</label>
          </div>

        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" id="btnCancelar">Cancelar</button>
        <button type="submit" class="btn btn-primary" id="saveBtn">Guardar</button>
      </div>
    </form>
  </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(function(){

  const modalEl = document.getElementById('modalForm');
  const modalInstance = new bootstrap.Modal(modalEl);
  const $saveBtn = $('#saveBtn');
  const $form = $('#formConv');

  const table = $('#tablaConv').DataTable({
    ajax: {
      url: 'crudconvoca.php',
      type: 'POST',
      data: { action: 'list' },
      dataSrc: ''
    },
    columns: [
      { data: 'idcb', render: (d,type,row,meta)=> meta.row+1 },
      { data: 'detalle'},
      { data: 'req' },
      { data: 'fecha' },
      { data: 'analista', render: d => d ? d.toLowerCase().replace(/\b\w/g, c => c.toUpperCase()) : '' },
      { data: 'analistac', render: d => d ? d.toLowerCase().replace(/\b\w/g, c => c.toUpperCase()) : '' },
      { data: 'descripcion', render: d => d ? `<a href="${d}" target="_blank" class="text-primary text-decoration-none">Ver PDF</a>` : '<span class="text-muted">Sin archivo</span>' },
      { data: 'estado',
        render: function(d) {
          if (d == 1) return '<span class="badge bg-primary" style="font-size:0.9rem;">Activa</span>';
          if (d == 0) return '<span class="badge bg-secondary" style="font-size:0.9rem;">Inactiva</span>';
          if (d == 2) return '<span class="badge bg-warning text-dark" style="font-size:0.9rem;">Cerrada</span>';
          return '<span class="badge bg-light text-dark">Desconocido</span>';
        }
      },
      {
        data: null,
        orderable: false,
        render: row => `
          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary btn-edit" data-id="${row.idcb}" title="Editar"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${row.idcb}" title="Eliminar"><i class="bi bi-trash"></i></button>
          </div>`
      }
    ],
    responsive: true,
    pageLength: 10
  });

  function abrirModalNuevo(){
    $('#modalTitle').text('Nueva Convocatoria');
    $form[0].reset();
    $form.removeClass('was-validated');
    $('#action').val('create');
    $('#idcb').val('');
    $('#descripcion').attr('required', true); // ✅ obligatorio solo al crear
    $('#lblDescripcion').addClass('required-label');
    $saveBtn.prop('disabled', false);
    modalInstance.show();
  }

  $('#btnNuevo').on('click', function(){ abrirModalNuevo(); });

  $('#tablaConv').on('click', '.btn-edit', function(){
    const id = $(this).data('id');
    fetch('crudconvoca.php', {
      method: 'POST',
      body: new URLSearchParams({ action:'get', id:id })
    })
    .then(r=>r.json())
    .then(data=>{
      if(data && data.idcb){
        $('#modalTitle').text('Editar Convocatoria');
        $('#action').val('update');
        $('#idcb').val(data.idcb);
        $('#detalle').val(data.detalle);
        $('#req').val(data.req);
        $('#salarion').val(data.salarion);
        $('#jornada').val(data.jornada);
        $('#tplaza').val(data.tplaza);
        $('#motivo').val(data.motivo);
        $('#estado').val(data.estado);
        $('#analista').val(data.analista);
        $('#analistac').val(data.analistac);
        $('#fecha').val(data.fecha);
        $('#teletrabajo').prop('checked', data.teletrabajo==1);
        $('#notificar').prop('checked', data.notificar==1);
        $('#descripcion').removeAttr('required'); // ❌ no obligatorio al editar
        $('#lblDescripcion').removeClass('required-label');
        $form.removeClass('was-validated');
        $saveBtn.prop('disabled', false);
        modalInstance.show();
      } else {
        Swal.fire('Error','No se pudieron cargar los datos.','error');
      }
    });
  });

  // Eliminar
  $('#tablaConv').on('click', '.btn-delete', function(){
    const id = $(this).data('id');
    Swal.fire({
      title: '¿Eliminar convocatoria?',
      text: 'Esta acción no se puede deshacer.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sí, eliminar',
      cancelButtonText: 'Cancelar'
    }).then(result=>{
      if(result.isConfirmed){
        fetch('crudconvoca.php', {
          method:'POST',
          body: new URLSearchParams({ action:'delete', id:id })
        })
        .then(r=>r.json())
        .then(resp=>{
          if(resp.ok){
            Swal.fire('Eliminado', resp.msg, 'success');
            table.ajax.reload(null,false);
          } else {
            Swal.fire('Error', resp.msg || 'No se pudo eliminar', 'error');
          }
        });
      }
    });
  });

  // Guardar
  $form.on('submit', function(e){
    e.preventDefault();
    if (!this.checkValidity()){
      e.stopPropagation();
      $(this).addClass('was-validated');
      return;
    }

    const formData = new FormData(this);
    $saveBtn.prop('disabled', true);

    formData.set('teletrabajo', $('#teletrabajo').is(':checked') ? 1 : 0);
    formData.set('notificar', $('#notificar').is(':checked') ? 1 : 0);

    fetch('crudconvoca.php', { method:'POST', body: formData })
    .then(r=>r.json())
    .then(resp=>{
      if(resp.ok){
        Swal.fire({ icon: 'success', title: 'Éxito', text: resp.msg, timer: 1500, showConfirmButton: false })
        .then(()=>{
          modalInstance.hide();
          table.ajax.reload(null,false);
        });
      } else {
        Swal.fire('Error', resp.msg || 'No se pudo guardar', 'error');
      }
    })
    .catch(err=>{
      console.error(err);
      Swal.fire('Error','Error de red','error');
    })
    .finally(()=> $saveBtn.prop('disabled', false));
  });

  $('#btnCancelar').on('click', function(){
    modalInstance.hide();
    setTimeout(()=>{
      $form[0].reset();
      $form.removeClass('was-validated');
      $saveBtn.prop('disabled', false);
    }, 250);
  });

  modalEl.addEventListener('hidden.bs.modal', function () {
    $form[0].reset();
    $form.removeClass('was-validated');
    $saveBtn.prop('disabled', false);
  });

  // Formato de miles en salario
  const salarioInput = document.getElementById('salarion');
  salarioInput.addEventListener('input', function(){
    let value = this.value.replace(/\D/g, '');
    if (!value) return this.value = '';
    this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  });

  $form.on('submit', function(){
    const raw = $('#salarion').val().replace(/\./g, '');
    $('#salarion').val(raw);
  });

});
</script>
</body>
</html>
