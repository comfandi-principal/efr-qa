<?php
error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");

$cli = $_SESSION['cli'];
$rol = $_SESSION['rol'];
$cod = $_SESSION['cod'];
$clv = $_SESSION['clv'];

if (!isset($rol)) {
    header("Location: login.php");
    exit;
}

if(isset($_POST['codigo'])) {
    $codigo = filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_STRING);
    $codigo = mysqli_real_escape_string($conexion, $codigo);

    $cons = "SELECT b.beneficio grupo, s.beneficio codb, b1.beneficio, s.fecha, duracion,
                    CASE when unidadmedida = 'H' then 'Horas'
                        when unidadmedida = 'D' then 'Días'
                        when unidadmedida = 'M' then 'Meses' end unidadmedida,
                    observacion, SUBSTRING(fechasolicitud,1,10) fechasolicitud,
                    CASE when s.estado = 'P' then 'Pendiente'
                        when s.estado = 'A' then 'Aprobado'
                        when s.estado = 'R' then 'Rechazado' end estado,
                    s.ids, s.codigo, telefono, c.nombres
                FROM solicitud s
                INNER JOIN beneficios b ON s.grupo = b.idb
                INNER JOIN beneficios b1 ON s.beneficio = b1.idb
                INNER JOIN colaboradores c ON s.codigo = c.codigo
                WHERE s.codigo = '$codigo'
                ORDER BY s.grupo, ids DESC";

    $result = $conexion->query($cons);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Somos EFR</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/navbar-top-fixed.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="assets/img/logoefr.png">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/alertasswee.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    .content { margin-top: 80px; }
  </style>
  <style>
    .fecha-solicitud {
    height: 28px;      /* Ajusta a la altura que desees */
    padding: 2px 8px;  /* Ajusta el padding interno */
    font-size: 1.3rem; /* Tamaño de letra más pequeño */
     }
  </style>
</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
  <?php include('nav.php'); ?>
</nav>

<div class="container">
    <div class="content">
        <h3>Listar beneficios</h3>

        <form class="form-inline" method="POST">
            <div class="row row-cols-sm-0 row-cols-md-3 g-3 shadow-lg p-3 mb-3 bg-white rounded">
                <div class="col-sm-1 col-sm-offset-1">
                    <div class="form-group">
                        <input type="text" name="codigo" id="codigo" class="form-control form-control-sm" 
                               value="<?php if(isset($codigo)) echo $codigo; ?>" placeholder="Código" onchange="form.submit()">
                    </div>
                </div>
            </div>
        </form>
        <br>
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-condensed">
                <thead>
                    <tr>
                        <th class="text-center">Nro</th>
                        <th class="text-center">Grupo</th>
                        <th class="text-center">Beneficio</th>
                        <th class="text-center">Solicitante</th>
                        <th class="text-center">Fecha_solicitud</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($_POST['codigo'])):
                        $valorAnterior = [];
                        while($row = $result->fetch_assoc()):
                            $ids = $row['ids'];
                            $valorAnterior[$ids] = $row['fechasolicitud']; ?>
                            <tr>
                                <th scope="row"><?php echo $ids; ?></th>
                                <td><?php echo $row['grupo']; ?></td>
                                <td><?php echo $row['beneficio']; ?></td>
                                <td><?php echo $row['nombres']; ?></td>
                                <td>
                                  <?php if($clv == 1): ?>
                                    <input type="date" class="form-control form-control-sm fecha-solicitud" 
                                           value="<?php echo $row['fechasolicitud']; ?>" 
                                           data-id="<?php echo $ids; ?>">
                                  <?php else: ?>
                                    <?php echo $row['fechasolicitud']; ?>
                                  <?php endif; ?>
                                </td>
                                <td><?php echo $row['estado']; ?></td>
                                <td>
                                    <div class="col-xs-1">
                                        <form id="aprobar">
                                            <div class="form-group">
                                                <button type="button" class="btn btn-primary btn-xs" onclick="modal1(<?php echo $ids; ?>)" title="Eliminar Solicitud">
                                                    <span class="glyphicon glyphicon-trash"></span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-xs-2">
                                        <form action="veregistroefr.php" method="POST" target="_blank">
                                            <div class="form-group">
                                                <input type="hidden" name="sol" value="<?php echo $ids; ?>">
                                                <input type="hidden" name="cedula" value="<?php echo $codigo; ?>">
                                                <button type="submit" class="btn btn-link btn-xs" title="Ver solicitud">
                                                    <span class="glyphicon glyphicon-eye-open"></span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Aprobar -->
<div class="modal" id="myModal1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
          <h4 class="modal-title">¿Está segur@ de eliminar la solicitud?</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="elimsolefr.php" method="POST">
          <div class="modal-body">
              <input type="hidden" id="ids" name="ids">
          </div>
          <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Eliminar</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal">Salir</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
function modal1(e){
    $('#ids').val(e);
    $('#myModal1').modal('show');
}
</script>

<script>
$(document).ready(function(){
    let valorAnterior = {};

    $('.fecha-solicitud').on('focus', function(){
        const id = $(this).data('id');
        valorAnterior[id] = $(this).val(); // guardamos valor actual
    });

    $('.fecha-solicitud').on('change', function(){
        const fechaNueva = $(this).val();
        const id = $(this).data('id');
        const fechaOld = valorAnterior[id]; // valor antes del cambio
        const input = $(this);

        Swal.fire({
            title: '¿Está segur@ de cambiar la fecha de solicitud?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, actualizar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if(result.isConfirmed){
                Swal.fire({
                    title: 'Actualizando...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                        $.ajax({
                            url: 'actualizafecha.php',
                            type: 'POST',
                            data: { 
                                ids: id, 
                                fecha: fechaNueva, 
                                fecha_anterior: fechaOld  // <--- enviamos la fecha anterior
                            },
                            success: function(response){
                                if(response.trim() === 'ok'){
                                    Swal.fire('¡Actualizado!', 'La fecha se actualizó correctamente', 'success');
                                    valorAnterior[id] = fechaNueva; // actualizamos valor anterior
                                } else {
                                    Swal.fire('Error', 'No se pudo actualizar la fecha', 'error');
                                    input.val(valorOld); // restauramos
                                }
                            },
                            error: function(){
                                Swal.fire('Error', 'Error al actualizar la fecha', 'error');
                                input.val(fechaOld);
                            }
                        });
                    }
                });
            } else {
                // Si cancela, restauramos valor anterior
                input.val(fechaOld);
            }
        });
    });
});

</script>

</body>
</html>
