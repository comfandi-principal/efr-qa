<?php
error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");

$cli = $_SESSION['cli'];
$rol = $_SESSION['rol'];
$cod = $_SESSION['cod'];

if (!isset($cli)) {
    header("Location: login.php");
    exit();
}

// Consulta de beneficios (si la usas más adelante)

    $f1 = mysqli_real_escape_string($conexion, '2020-01-01');
    $f2 = date("Y-m-d");

$sqlper = "CALL GUINFORPERMISOS('$f1','$f2','T')";
if (!$conexion->query($sqlper)) {
    echo "Error en la consulta: " . $conexion->error;
} 


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">
    <title>Somos EFR</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />

    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/navbar-top-fixed.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">

    <!-- JQuery completo -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DATATABLES -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

    <style>
        .content { margin-top: 80px; }
        thead input {
            width: 100%;
            font-size: 12px;
        }
    </style>

</head>

<body>

<nav class="navbar navbar-default navbar-fixed-top">
    <?php include('nav.php'); ?>
</nav>

<div class="container">
    <div class="content">
        <h2>Solicitudes pendientes de segundo aprobador</h2>
        <br>

        <div class="table-responsive">
            <table id="tablaPermisos" class="table table-striped table-bordered table-condensed">
                <thead>

                <tr>
                    <th class="text-center">Nro</th>
						<th class="text-center">Grupo</th>
						<th class="text-center">Beneficio</th>
						<th class="text-center">Fecha_beneficio</th>
						<th class="text-center">Duración</th>
						<th class="text-center">Observación</th>
						<th class="text-center">Fecha_solicitud</th>
						<th class="text-center"><?php if ($rol >= 2) { echo "SOLICITANTE";?> </th>
						<th class="text-center">Acción</th>
						<?php } else { echo "Estado";} ?> 
                </tr>

                <!-- Filtros por columna -->
                <tr>
                    <th><input type="text" placeholder="Buscar"></th>
                    <th><input type="text" placeholder="Buscar"></th>
                    <th><input type="text" placeholder="Buscar"></th>
                    <th><input type="text" placeholder="Buscar"></th>
                    <th><input type="text" placeholder="Buscar"></th>
                    <th><input type="text" placeholder="Buscar"></th>
                    <th><input type="text" placeholder="Buscar"></th>
                    <th><input type="text" placeholder="Buscar"></th>
                    <th></th>
                </tr>

                </thead>

                <tbody>

                <?php
                $result = $conexion->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,CONCAT(duracion,' - ',
									      								CASE when unidadmedida = 'H' then 'Horas'
										     								 when unidadmedida = 'D' then 'Días'
																		     when unidadmedida = 'M' then 'Meses' end) unidadmedida,
											                            observacion2 as observacion,date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
																		CASE when s.estado = 'P' then 'Pendiente'
																		     when s.estado = 'T' then 'Temporal'
																			 when s.estado = 'A' then 'Aprobado'
																			 when s.estado = 'R' then 'Rechazado' end estado,s.ids,
																		nombres,cedula,s.codigo
																   FROM solicitud s
											        			  INNER JOIN beneficios b ON s.grupo = b.idb
																  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																  INNER JOIN colaboradores c ON s.codigo = c.codigo
                                                                  WHERE s.aprobador = '$cli'
																    AND s.estado IN ('P')
																  UNION
																  SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,CONCAT(duracion,' - ',
																		 CASE when unidadmedida = 'H' then 'Horas'
																			  when unidadmedida = 'D' then 'Días'
																			  when unidadmedida = 'M' then 'Meses' end) unidadmedida,
																		 observacion2 as observacion,date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
																		 CASE when s.estado = 'P' then 'Pendiente'
																			  when s.estado = 'T' then 'Temporal'
																			  when s.estado = 'A' then 'Aprobado'
																			  when s.estado = 'R' then 'Rechazado' end estado,s.ids,
																		 nombres,cedula,s.codigo
																	FROM solicitud s
																   INNER JOIN beneficios b ON s.grupo = b.idb
																   INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																   INNER JOIN colaboradores c ON s.codigo = c.codigo
																   INNER JOIN aprobador ap ON s.beneficio = ap.idb
																   WHERE ap.idc = '$cli'
																	 AND s.estado IN ('T','P')");

                $i = 0;
                while ($row = $result->fetch_assoc()):
                    $i++;
                ?>
                    <tr>
                        <td class="text-center"><?php echo $i; ?></td>
                        <td><?php echo $row['grupo']; ?></td>
                        <td><?php echo $row['beneficio']; ?></td>
                        <td style="font-size:85%;"><?php echo $row['fecha']; ?></td>
                        <td style="font-size:85%;"><?php echo $row['unidadmedida']; ?></td>
                        <td style="font-size:85%;"><?php echo $row['observacion']; ?></td>
                        <td style="font-size:85%;"><?php echo $row['fechasolicitud']; ?></td>
						<td style="font-size:85%;"><?php if ($rol >= 2) 
					                                    {
	                                                       echo ucwords(strtolower($row['nombres']));
														}else {
																	echo $row['estado'];
														      } ?>
					  </td>
                        <td>
                            <div class="row text-center" style="display:flex; justify-content:center; gap:8px;">

                              <form action="veregistroefr.php" method="POST" target="_blank">
                                <div class="form-group">
                                    <input type="hidden" name="sol" value="<?php echo $row['ids']; ?>">
								    <input type="hidden" name="cedula" value="<?php echo $row['codigo']; ?>">
                                    <button type="submit" class="btn btn-link btn-xs" title="Ver solicitud"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>
                                </div>
                              </form>

                                <button type="button" class="btn btn-primary btn-xs"
                                        onclick="modal1('<?php echo $row['ids']; ?>')"
                                        title="Aprobar Solicitud">
                                    <span class="glyphicon glyphicon-ok"></span>
                                </button>

                                <button type="button" class="btn btn-danger btn-xs"
                                        onclick="modal('<?php echo $row['ids']; ?>')"
                                        title="Rechazar Solicitud">
                                    <span class="glyphicon glyphicon-remove"></span>
                                </button>

                            </div>
                        </td>

                       
                    </tr>
                <?php endwhile; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<center>
    <p>gocs © Santiago de Cali - Valle del Cauca - <?php echo date("d M Y"); ?></p>
</center>

<!-- MODAL RECHAZAR -->
<div class="modal" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Registrar observación de rechazo</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form action="aprobarper.php" method="POST">
                <div class="modal-body">
                    <textarea name="motivo" id="motivoR" rows="5" cols="60" required></textarea>
                </div>

                <div class="modal-footer">
                    <input type="hidden" id="ids1" name="ids">
                    <input type="hidden" name="tipo" value="R">

                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-danger" onclick="cerrarmodal()">Salir</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- MODAL APROBAR -->
<div class="modal" id="myModal1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Registrar observación de aprobación</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form action="aprobarper.php" method="POST">

                <div class="modal-body">

                    <textarea name="motivo" id="motivo" rows="5" cols="60" required></textarea>

                </div>

                <div class="modal-footer">
                    <input type="hidden" id="ids2" name="ids">
                    <input type="hidden" name="tipo" value="A">

                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-danger" onclick="cerrarmodal1()">Salir</button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- SCRIPTS -->
<script>
function modal(id) {
    $('#ids1').val(id);
    $('#myModal').modal('show');
}

function modal1(id) {
    $('#ids2').val(id);
    $('#myModal1').modal('show');
}

function cerrarmodal() {
    $('#myModal').modal('hide');
}

function cerrarmodal1() {
    $('#myModal1').modal('hide');
}

// Activar DataTables con filtros por columna
$(document).ready(function () {
    var tabla = $('#tablaPermisos').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        pageLength: 25,
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
        }
    });

    $('#tablaPermisos thead tr:eq(1) th').each(function (i) {
        $('input', this).on('keyup change', function () {
            if (tabla.column(i).search() !== this.value) {
                tabla.column(i).search(this.value).draw();
            }
        });
    });

});
</script>

</body>
</html>
