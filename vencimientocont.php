<?php 
include("conecta.php");
session_start();

$cod = $_SESSION['cod'];
$ger = $_SESSION['gerencia'];
$jef = $_SESSION['jefatura'] ?? 0;

// --- Fechas por defecto ---
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date("Y-m-01");
$fecha_fin    = isset($_GET['fecha_fin'])    ? $_GET['fecha_fin']    : date("Y-m-t");

/* ============================================================
   PESTAÑA 1: CONTRATOS QUE VENCEN (filtro por fechas)
   ============================================================ */
$sql_vencen = "SELECT c.codigo, c.nombre, c.cencos, t.prorrogas, t.ultima_fechainicio, t.ultima_fechafin,
                      c.codcargo, c.nomcargo, c.tipo_contrato, c.nombre_tipo_contrato, c.motivopro,
                      c.motivoprorroga, c.sodcond, c.nomsod, c.codjefe, c.jefenom, c.direccion,
                      c.gerencia, c.jefatura, c.coord, c.punto, c.dependencia, c.tipoplaza,
                      c.nomplanta, c.fechavenplanta, CONCAT(cb.cedula, '@comfandi.com.co') AS correo,
                      CASE 
                            WHEN c.estado = 0 THEN 'No continuidad'
                            WHEN c.estado = 1 THEN 'Prorrogar'
                            WHEN c.estado = 2 THEN 'Terminación'
                            WHEN c.estado = 3 THEN 'Terminación Aprobada'
                            WHEN c.estado = 4 THEN 'No Terminación'
                            ELSE ''
                      END AS estado,c.observacion,cb.fingreso
                FROM contratos c
               INNER JOIN colaboradores cb ON c.codjefe = cb.codigo
               INNER JOIN (SELECT codigo, COUNT(motivo) AS prorrogas,MAX(fechainicio) AS ultima_fechainicio,
                                  MAX(fechafin) AS ultima_fechafin
                             FROM novedadcontrato
                            GROUP BY codigo) t ON c.codigo = t.codigo
                            WHERE c.fecha_terminacion_ultprorroga BETWEEN ? AND ?
                              AND c.codjefe = ?
                              AND c.codigo IN (SELECT DISTINCT codigo 
                                                 FROM contratos 
                                                WHERE motivopro NOT IN (6))";

$stmt_vencen = $conexion->prepare($sql_vencen);
$stmt_vencen->bind_param("ssi", $fecha_inicio, $fecha_fin, $cod);
$stmt_vencen->execute();
$resultado_vencen = $stmt_vencen->get_result();


/* ============================================================
   PESTAÑA 2: PRÓRROGA AUTOMÁTICA (sin filtro por fechas)
   ============================================================ */
$sql_auto = "SELECT c.codigo, c.nombre, c.cencos, t.prorrogas, t.ultima_fechainicio, t.ultima_fechafin,
                    c.codcargo, c.nomcargo, c.tipo_contrato, c.nombre_tipo_contrato, c.motivopro,
                    c.motivoprorroga, c.sodcond, c.nomsod, c.codjefe, c.jefenom, c.direccion,
                    c.gerencia, c.jefatura, c.coord, c.punto, c.dependencia, c.tipoplaza,
                    c.nomplanta, c.fechavenplanta, CONCAT(cb.cedula, '@comfandi.com.co') AS correo,
                    CASE 
                          WHEN c.estado = 0 THEN 'No continuidad'
                          WHEN c.estado = 1 THEN 'Prorrogar'
                          WHEN c.estado = 2 THEN 'Terminación'
                          WHEN c.estado = 3 THEN 'Terminación Aprobada'
                          WHEN c.estado = 4 THEN 'No Terminación'
                          ELSE ''
                    END AS estado,c.observacion,cb.fingreso
               FROM contratos c
              INNER JOIN colaboradores cb ON c.codjefe = cb.codigo
              INNER JOIN (SELECT codigo, COUNT(motivo) AS prorrogas,MAX(fechainicio) AS ultima_fechainicio,
                                 MAX(fechafin) AS ultima_fechafin
                            FROM novedadcontrato
                           GROUP BY codigo) t ON c.codigo = t.codigo
                           WHERE c.codjefe = ?
                             AND c.codigo IN (SELECT DISTINCT codigo FROM contratos WHERE motivopro IN (6))";

$stmt_auto = $conexion->prepare($sql_auto);
$stmt_auto->bind_param("i", $cod);
$stmt_auto->execute();
$resultado_auto = $stmt_auto->get_result();


/* ============================================================
   PESTAÑA 3: TERMINACIÓN PRÓRROGA AUTOMÁTICA (Gerencia)
   ============================================================ */
$sql_autoger = "SELECT c.codigo, c.nombre, c.cencos, t.prorrogas, t.ultima_fechainicio, t.ultima_fechafin,
                       c.codcargo, c.nomcargo, c.tipo_contrato, c.nombre_tipo_contrato, c.motivopro,
                       c.motivoprorroga, c.sodcond, c.nomsod, c.codjefe, c.jefenom, c.direccion,
                       c.gerencia, c.jefatura, c.coord, c.punto, c.dependencia, c.tipoplaza,
                       c.nomplanta, c.fechavenplanta,
                       CASE 
                            WHEN c.estado = 0 THEN 'No continuidad'
                            WHEN c.estado = 1 THEN 'Prorrogar'
                            WHEN c.estado = 2 THEN 'Terminación'
                            WHEN c.estado = 3 THEN 'Terminación Aprobada'
                            WHEN c.estado = 4 THEN 'No Terminación'
                            ELSE ''
                        END AS estado,c.observacion,cb.fingreso
                  FROM contratos c
                 INNER JOIN colaboradores cb 
                        ON c.codigo = cb.codigo
                        AND cb.gerencia = ?
                 INNER JOIN (SELECT codigo, COUNT(motivo) AS prorrogas,MAX(fechainicio) AS ultima_fechainicio,
                                    MAX(fechafin) AS ultima_fechafin
                               FROM novedadcontrato
                              GROUP BY codigo) t ON c.codigo = t.codigo
                              WHERE c.codigo IN (SELECT DISTINCT codigo 
                                        FROM contratos 
                                        WHERE motivopro IN (6))
                                        AND c.estado = 2";

$stmt_autoger = $conexion->prepare($sql_autoger);
$stmt_autoger->bind_param("i", $ger);
$stmt_autoger->execute();
$resultado_autoger = $stmt_autoger->get_result();

?>


<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Somos efr</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body { background-color: #f4f6f9; font-family: 'Outfit', sans-serif; }
    .card { border-radius: 1rem; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
    table { font-size: 0.9rem; }
    .icon-btn { cursor: pointer; margin: 0 6px; font-size: 1.3rem; }
  </style>
</head>
<body>
  <nav class="navbar navbar-default navbar-fixed-top">
    <?php include('nav.php');  ?>
  </nav>

  <div class="container py-4">
    <!-- h3 class="text-center mb-4">📋 Reporte de Contratos</h3 -->

    <!-- 🔍 Filtros -->
    <div class="card mb-4">
      <div class="card-body">
        <form method="GET" class="row g-3 align-items-end text-center" id="formFiltros">
          <div class="col-12 mb-1">
            <h5 class="text-secondary mb-3">🗓️ Filtrar por fecha de terminación de prórrogas</h5>
          </div>
          <div class="col-md-4">
            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="<?= $fecha_inicio ?>">
          </div>
          <div class="col-md-4">
            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="<?= $fecha_fin ?>">
          </div>
          <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
              <i class="bi bi-funnel"></i> Filtrar
            </button>
          </div>
          <div class="col-md-2">
            <button type="button" id="btnExportar" class="btn btn-success w-100">
              <i class="bi bi-file-earmark-excel"></i> Descargar
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- 🧩 Tabs -->
    <ul class="nav nav-tabs mb-3" id="reporteTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="vencen-tab" data-bs-toggle="tab" data-bs-target="#vencen" type="button" role="tab">Vencimiento de Contratos</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="auto-tab" data-bs-toggle="tab" data-bs-target="#auto" type="button" role="tab">Prórroga Automática</button>
      </li>
      <?php if ($jef == 0) { ?>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="auto-tab" data-bs-toggle="tab" data-bs-target="#autoger" type="button" role="tab">Autorización Gerencia</button>
        </li>
      <?php } ?>
    </ul>

    <div class="tab-content" id="reporteTabsContent">
      <!-- TAB 1 -->
      <div class="tab-pane fade show active" id="vencen" role="tabpanel">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table id="TablaVencen" class="table table-striped table-bordered align-middle">
                <thead class="table-dark text-center">
                  <tr>
                    <th>Código</th><th>Nombre</th><th>Cargo</th><th>Fecha Inicio Contrato</th><th>Fecha Inicio Últ Pror</th>
                    <th>Fecha Fin Últ pror</th><th>Prórrogas</th>     
                    <th>Punto</th><th>Estado</th><th>Observación</th><th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($fila = $resultado_vencen->fetch_assoc()): $est = $fila['estado']; ?>
                    <tr>
                      <td><?= htmlspecialchars($fila['codigo']) ?></td>
                      <td><?= ucwords(strtolower(htmlspecialchars($fila['nombre']))) ?></td>
                      <td style="font-size:80%;"><?= htmlspecialchars($fila['nomcargo']) ?></td>
                      <td><?= htmlspecialchars($fila['fingreso']) ?></td>
                      <td><?= htmlspecialchars($fila['ultima_fechainicio']) ?></td>
                      <td class="text-danger fw-bold"><?= htmlspecialchars($fila['ultima_fechafin']) ?></td>
                      <td style="text-align:center;"><?= htmlspecialchars($fila['prorrogas']) ?></td>
                      <td><?= ucwords(strtolower(htmlspecialchars($fila['punto']))) ?></td>
                      <td><?= htmlspecialchars($fila['estado']) ?></td>
                      <td><?= ucfirst(strtolower(htmlspecialchars($fila['observacion']))) ?></td>
                      <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                          <?php if ($est == 'Prorrogar') { ?> 
                            <i class="bi bi-hand-thumbs-down-fill text-danger icon-btn accion"
                              title="No continuidad" data-codigo="<?= $fila['codigo'] ?>" data-accion="0"></i>
                          <?php } else if ($est == 'No continuidad') { ?> 
                            <i class="bi bi-hand-thumbs-up-fill text-primary icon-btn accion"
                              title="Prorrogar" data-codigo="<?= $fila['codigo'] ?>" data-accion="1"></i>
                          <?php } else { ?> 
                            <i class="bi bi-hand-thumbs-up-fill text-primary icon-btn accion"
                              title="Prorrogar" data-codigo="<?= $fila['codigo'] ?>" data-accion="1"></i>
                            <i class="bi bi-hand-thumbs-down-fill text-danger icon-btn accion"
                              title="No continuidad" data-codigo="<?= $fila['codigo'] ?>" data-accion="0"></i>
                          <?php } ?>  
                          <i class="bi bi-trash3-fill text-secondary icon-btn borrar"
                          title="Borrar estado y observación" data-codigo="<?= $fila['codigo'] ?>"></i>
                        </div>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2 -->
      <div class="tab-pane fade" id="auto" role="tabpanel">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table id="TablaAuto" class="table table-striped table-bordered align-middle">
                <thead class="table-dark text-center">
                  <tr>
                     <th>Código</th><th>Nombre</th><th>Cargo</th><th>Fecha Inicio Contrato</th><th>Fecha Inicio Últ Pror</th>
                     <th>Fecha Fin Últ pror</th><th>Prórrogas</th>     
                     <th>Punto</th><th>Estado</th><th>Observación</th><th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($fila = $resultado_auto->fetch_assoc()): ?>
                    <tr>
                      <td><?= htmlspecialchars($fila['codigo']) ?></td>
                      <td><?= htmlspecialchars($fila['nombre']) ?></td>
                      <td><?= htmlspecialchars($fila['nomcargo']) ?></td>
                      <td><?= htmlspecialchars($fila['fingreso']) ?></td>
                      <td><?= htmlspecialchars($fila['ultima_fechainicio']) ?></td>
                      <td class="text-danger fw-bold"><?= htmlspecialchars($fila['ultima_fechafin']) ?></td>
                      <td style="text-align:center;"><?= htmlspecialchars($fila['prorrogas']) ?></td>
                      <td><?= htmlspecialchars($fila['punto']) ?></td>
                      <td><?= htmlspecialchars($fila['estado']) ?></td>
                      <td><?= htmlspecialchars($fila['observacion']) ?></td>
                      <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                          <i class="bi bi-hand-thumbs-down-fill text-danger icon-btn accion"
                            title="Terminación" data-codigo="<?= $fila['codigo'] ?>" data-accion="2"></i>
                          <i class="bi bi-trash3-fill text-secondary icon-btn borrar"
                            title="Borrar estado y observación" data-codigo="<?= $fila['codigo'] ?>"></i>
                        </div>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 3 -->
        <?php if ($jef == 0) {  ?>
          <div class="tab-pane fade" id="autoger" role="tabpanel">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="TablaAuto" class="table table-striped table-bordered align-middle">
                    <thead class="table-dark text-center">
                      <tr>
                         <th>Código</th><th>Nombre</th><th>Cargo</th><th>Fecha Inicio Contrato</th><th>Fecha Inicio Últ Pror</th>
                         <th>Fecha Fin Últ pror</th><th>Prórrogas</th>     
                         <th>Punto</th><th>Estado</th><th>Observación</th><th>Acción</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php while ($fila = $resultado_autoger->fetch_assoc()): ?>
                        <tr>
                          <td><?= htmlspecialchars($fila['codigo']) ?></td>
                          <td><?= htmlspecialchars($fila['nombre']) ?></td>
                          <td><?= htmlspecialchars($fila['nomcargo']) ?></td>
                          <td><?= htmlspecialchars($fila['fingreso']) ?></td>
                          <td><?= htmlspecialchars($fila['ultima_fechainicio']) ?></td>
                          <td class="text-danger fw-bold"><?= htmlspecialchars($fila['ultima_fechafin']) ?></td>
                          <td style="text-align:center;"><?= htmlspecialchars($fila['prorrogas']) ?></td>
                          <td><?= htmlspecialchars($fila['punto']) ?></td>
                          <td><?= htmlspecialchars($fila['estado']) ?></td>
                          <td><?= htmlspecialchars($fila['observacion']) ?></td>
                          <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                              <i class="bi bi-hand-thumbs-down-fill text-danger icon-btn accion"
                                title="Terminación" data-codigo="<?= $fila['codigo'] ?>" data-accion="3"></i>
                              <i class="bi bi-hand-thumbs-up-fill text-primary icon-btn accion"
                                  title="Continuar" data-codigo="<?= $fila['codigo'] ?>" data-accion="4"></i>
                              <i class="bi bi-trash3-fill text-secondary icon-btn borrar"
                                title="Borrar estado y observación" data-codigo="<?= $fila['codigo'] ?>"></i>
                            </div>
                          </td>
                        </tr>
                      <?php endwhile; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        <?php }?>
    </div>
  </div>

<!-- 📝 Modal para agregar observación -->
<div class="modal fade" id="modalObservacion" tabindex="-1" aria-labelledby="modalObservacionLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalObservacionLabel">Registrar observación</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="formObservacion">
          <input type="hidden" id="codigoContrato">
          <input type="hidden" id="accionContrato">

          <div class="mb-3">
            <label for="observacion" class="form-label">Observación:</label>
            <textarea id="observacion" class="form-control" rows="3" required></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btnGuardarObservacion">Guardar</button>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

<script>
$(document).ready(function() {
  $('#TablaVencen, #TablaAuto').DataTable();

  // 📤 Exportar según pestaña activa
  $('#btnExportar').on('click', function() {
    const tabActiva = $('.nav-link.active').attr('id');
    const tipo = tabActiva === 'vencen-tab' ? 'vencen' : 'auto';
    const fi = $('#fecha_inicio').val();
    const ff = $('#fecha_fin').val();
    window.location = `exportar_contratos.php?tipo=${tipo}&fecha_inicio=${fi}&fecha_fin=${ff}`;
  });

  let codigoSeleccionado = null;
  let accionSeleccionada = null;

  // 🖱️ Al hacer clic en un botón de acción
  $(document).on('click', '.accion', function() {
    codigoSeleccionado = $(this).data('codigo');
    accionSeleccionada = $(this).data('accion');

    $('#codigoContrato').val(codigoSeleccionado);
    $('#accionContrato').val(accionSeleccionada);
    $('#observacion').val('');

    // 🔠 Cambiar título de la modal
    let textoAccion = '';
    switch (accionSeleccionada) {
      case '1': textoAccion = 'prórroga'; break;
      case '0': textoAccion = 'no continuidad'; break;
      case '2': textoAccion = 'terminación'; break;
      case '3': textoAccion = 'terminación'; break;
      case '4': textoAccion = 'Continuar'; break;
    }
    $('#modalObservacionLabel').text(`Registrar observación de ${textoAccion}`);

    // 🎨 Cambiar color del header
    let colorHeader = 'bg-primary';
    if (accionSeleccionada === 'No continuidad' || accionSeleccionada === 'No continua') colorHeader = 'bg-danger';
    if (accionSeleccionada === 'Terminación') colorHeader = 'bg-warning text-dark';
    $('.modal-header').removeClass('bg-primary bg-danger bg-warning text-dark').addClass(colorHeader);

    $('#modalObservacion').modal('show');
  });

  // 💾 Guardar observación y estado
  $('#btnGuardarObservacion').on('click', function() {
    const codigo = $('#codigoContrato').val();
    const accion = $('#accionContrato').val();
    const observacion = $('#observacion').val().trim();

    if (observacion === '') {
      Swal.fire('Atención', 'Por favor escribe una observación.', 'warning');
      return;
    }

    $.ajax({
      url: 'actualizar_contrato.php',
      type: 'POST',
      dataType: 'json',
      data: { codigo: codigo, accion: accion, observacion: observacion },
      success: function(res) {
        if (res.status === 'ok') {
          Swal.fire({
            icon: 'success',
            title: 'Registro actualizado',
            text: `Estado: ${res.estado}`,
            timer: 1500,
            showConfirmButton: false
          });

          const fila = $(`i[data-codigo="${codigo}"]`).closest('tr');
          fila.find('td:nth-child(8)').text(res.estado);
          fila.find('td:nth-child(9)').text(res.observacion);

          const celdaAccion = fila.find('td:last');
          const tabActiva = $('.nav-link.active').attr('id');
          let nuevosBotones = '';

          // 🔄 Lógica ajustada:
          // Si se guarda Prorrogar o No continuidad → solo mostrar botón de borrar
          if (accion === '1' || accion === '0') {
            nuevosBotones = `
              <div class="d-flex justify-content-center gap-1">
                <i class="bi bi-trash3-fill text-secondary icon-btn borrar"
                  title="Borrar estado y observación" data-codigo="${codigo}"></i>
              </div>`;
          } else if (accion === '2' || accion === '3') {
            // En auto-tab o si es terminación, también solo mostrar borrar
            nuevosBotones = `
              <div class="d-flex justify-content-center gap-1">
                <i class="bi bi-trash3-fill text-secondary icon-btn borrar"
                  title="Borrar estado y observación" data-codigo="${codigo}"></i>
              </div>`;
          }

          celdaAccion.html(nuevosBotones);
          $('#modalObservacion').modal('hide');
        } else {
          Swal.fire('Error', res.message, 'error');
        }
      },
      error: function() {
        Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
      }
    });
  });

  // 🗑️ Borrar estado y observación
  $(document).on('click', '.borrar', function() {
    const codigo = $(this).data('codigo');

    Swal.fire({
      title: '¿Seguro que deseas borrar?',
      text: 'Se eliminarán el estado y la observación.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sí, borrar',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: 'actualizar_contrato.php',
          type: 'POST',
          dataType: 'json',
          data: { codigo: codigo, accion: 'Borrar' },
          success: function(res) {
            if (res.status === 'ok') {
              Swal.fire({
                icon: 'success',
                title: 'Registro borrado',
                timer: 1500,
                showConfirmButton: false
              });

              const fila = $(`i[data-codigo="${codigo}"]`).closest('tr');
              fila.find('td:nth-child(8)').text('');
              fila.find('td:nth-child(9)').text('');

              const tabActiva = $('.nav-link.active').attr('id');
              let nuevosBotones = '';

              // 🔁 Restaurar botones por defecto según pestaña
              if (tabActiva === 'auto-tab') {
                nuevosBotones = `
                  <div class="d-flex justify-content-center gap-1">
                    <i class="bi bi-hand-thumbs-down-fill text-danger icon-btn accion"
                      title="Terminación" data-codigo="${codigo}" data-accion="2"></i>
                    <i class="bi bi-trash3-fill text-secondary icon-btn borrar"
                      title="Borrar estado y observación" data-codigo="${codigo}"></i>
                  </div>`;
              } else {
                nuevosBotones = `
                  <div class="d-flex justify-content-center gap-1">
                    <i class="bi bi-hand-thumbs-up-fill text-primary icon-btn accion"
                      title="Prorrogar" data-codigo="${codigo}" data-accion="1"></i>
                    <i class="bi bi-hand-thumbs-down-fill text-danger icon-btn accion"
                      title="No continuidad" data-codigo="${codigo}" data-accion="0"></i>
                    <i class="bi bi-trash3-fill text-secondary icon-btn borrar"
                      title="Borrar estado y observación" data-codigo="${codigo}"></i>
                  </div>`;
              }

              fila.find('td:last').html(nuevosBotones);
            } else {
              Swal.fire('Error', res.message, 'error');
            }
          },
          error: function() {
            Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
          }
        });
      }
    });
  });
});
</script>


</body>
</html>
<?php
$stmt_vencen->close();
$stmt_auto->close();
$conexion->close();
?>
