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
 }


$result1 = $conexion ->query("SELECT idb,beneficio
						        FROM beneficios
							   WHERE referencia = 0
							   ORDER BY idb ASC");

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

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/alertasswee.js"></script>
	<style>
		.content {
			margin-top: 80px;
		}
	</style>
	

</head>

<body>

<?php

		if(isset($_GET['r']))
		{
			$r = mysqli_real_escape_string($conexion,(strip_tags($_GET["r"],ENT_QUOTES)));

			if ($r == 1) {
			?>

				<script>
					Swal.fire(
								'Solicitud de beneficio',
								'guardada correctamente',
								'success'
							)
				</script>
			
			<?php
            }

			elseif ($r == 2)
			{

				?>

					<script>
						Swal.fire(
									'Su solicitud no puede ser creada',
									'usted tiene una solicitud de convocatoria en proceso ..',
									'info'
								)
					</script>
				
				<?php
			}
			elseif ($r == 3)
			{

				?>

					<script>
						Swal.fire(
									'Su solicitud no puedo ser creada',
									'Informe al administrador del sistema ..',
									'error'
								)
					</script>
				
				<?php
			}		

	   }


?>

<nav class="navbar navbar-default navbar-fixed-top">
  <?php  include('nav.php');  ?>
</nav>


		<div class="container">
			<div class="content">
	      <h2>Beneficios pendientes por aprobación</h2>

	      <form class="form-inline" method="GET">
					<div class="form-group">
						<select name="filter" class="form-control" onchange="form.submit()">
	               <?php $filter = (isset($_GET['filter']) ? strtolower($_GET['filter']) : NULL);  ?>
	               <option>Filtrar por grupo</option>
								 <?php while($row1 = $result1->fetch_assoc()){ ?>
								 <option value="<?php echo $row1 ['idb']; ?>"><?php echo $row1 ['beneficio']; ?></option>
								 <?php } ?>
								 <option value="0">VER TODOS</option>
						</select>
					</div>
				</form>
	      <!-- generar export -->

	      <!--  Fin generar export   -->
	      <br />

	      <div class="table-responsive">
	  			<table class="table table-striped table-bordered table-condensed">
	  				<tr>
						<th class="text-center">Nro</th>
						<th class="text-center">Grupo</th>
						<th class="text-center">Beneficio</th>
						<?php if ($rol >= 2) { ?>
						<th class="text-center">SOLICITANTE</th> <?php } ?>
						<th class="text-center">Observación</th>
						<th class="text-center">Fecha_solicitud</th>
						<th class="text-center">Gestión</th>
					</tr>

	          <tbody>

	            <?php



							if($filter > 0){

								if ($rol >= 1) {

									$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
										                                CASE when unidadmedida = 'H' then 'Horas'
																		     when unidadmedida = 'D' then 'Días'
																		     when unidadmedida = 'M' then 'Meses' end unidadmedida,
																		CASE when s.beneficio = '16' then concat(cb.detalle,' - ',substring(s.observacion,5,length(s.observacion))) 
																			 else s.observacion2 end as observacion,
																		CASE when s.beneficio = '33' then j.descripcion else s.escolaridad end as convocatoria,
																		fechasolicitud,
																		CASE when s.estado = 'P' then 'Pendiente'
																		     when s.estado = 'A' then 'Aprobado'
																			 when s.estado = 'C' then 'Proceso'
																			 when s.estado = 'R' then 'Rechazado' end nestado,s.ids,
																		nombres,cedula,s.codigo,telefono,s.aprobador,s.estado
																   FROM solicitud s
																  INNER JOIN beneficios b ON s.grupo = b.idb
																  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																  INNER JOIN colaboradores c ON s.codigo = c.codigo
																  LEFT JOIN combos cb ON s.observacion = cb.idcb and s.beneficio = cb.idb
																  LEFT JOIN jeranquia j ON s.escolaridad = j.idj
								 								  WHERE s.grupo = '$filter'
																	AND s.estado = 'P'
                                                                    AND s.aprobador = '$cli' OR s.codigo = '$cod'
																  ORDER BY ids DESC");



								}else {
									$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
										                                CASE when unidadmedida = 'H' then 'Horas'
																		     when unidadmedida = 'D' then 'Días'
																			 when unidadmedida = 'M' then 'Meses' end unidadmedida,
																	    CASE when s.beneficio = '16' then concat(cb.detalle,' - ',substring(s.observacion,5,length(s.observacion)))  
																			 else s.observacion2 end as observacion,
																		CASE when s.beneficio = '33' then j.descripcion else s.escolaridad end as convocatoria,
																		fechasolicitud,
																		CASE when s.estado = 'P' then 'Pendiente'
																		     when s.estado = 'A' then 'Aprobado'
																			 when s.estado = 'C' then 'Proceso'
																			 when s.estado = 'R' then 'Rechazado' end nestado,s.ids,
																			 s.codigo,telefono,s.aprobador,cedula,s.estado
																   FROM solicitud s
																  INNER JOIN beneficios b ON s.grupo = b.idb
												                  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																  INNER JOIN colaboradores c ON s.codigo = c.codigo
																  LEFT JOIN combos cb ON s.observacion = cb.idcb and s.beneficio = cb.idb
																  LEFT JOIN jeranquia j ON s.escolaridad = j.idj
																  WHERE s.grupo = '$filter'
																    AND s.codigo = '$cod'
																	AND s.estado = 'P'
																  ORDER BY ids DESC");
								}



							}else
								{
											if ($rol >= 1) {
												$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
																					CASE when unidadmedida = 'H' then 'Horas'
																						 when unidadmedida = 'D' then 'Días'
																					     when unidadmedida = 'M' then 'Meses' end unidadmedida,
																					CASE when s.beneficio = '16' then concat(cb.detalle,' - ',substring(s.observacion,5,length(s.observacion))) 
																						      else s.observacion2 end as observacion,
																		            CASE when s.beneficio = '33' then j.descripcion else s.escolaridad end as convocatoria,
																					date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
																					CASE when s.estado = 'P' then 'Pendiente'
																					     when s.estado = 'A' then 'Aprobado'
																						 when s.estado = 'C' then 'Proceso'
																						 when s.estado = 'R' then 'Rechazado' end nestado,s.ids,
																					nombres,cedula,s.codigo,telefono,s.aprobador,cedula,s.estado
																			   FROM solicitud s
																			  INNER JOIN beneficios b ON s.grupo = b.idb
																			  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																			  INNER JOIN colaboradores c ON s.codigo = c.codigo
																			  LEFT JOIN combos cb ON s.observacion = cb.idcb and s.beneficio = cb.idb
																              LEFT JOIN jeranquia j ON s.escolaridad = j.idj
                                                                              WHERE (s.aprobador = '$cli' OR s.codigo = '$cod')
																			    AND s.estado IN ('P','T')
																			  ORDER BY s.grupo,ids DESC");
											}
											else {
												$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
																					CASE when unidadmedida = 'H' then 'Horas'
																					     when unidadmedida = 'D' then 'Días'
																						 when unidadmedida = 'M' then 'Meses' end unidadmedida,
																				    CASE when s.beneficio = '16' then concat(cb.detalle,' - ',substring(s.observacion,5,length(s.observacion))) 
																						      else s.observacion2 end as observacion,
																		            CASE when s.beneficio = '33' then j.descripcion else s.escolaridad end as convocatoria,
																					date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
																					CASE when s.estado = 'P' then 'Pendiente'
																					     when s.estado = 'A' then 'Aprobado'
																						 when s.estado = 'C' then 'Proceso'
																						 when s.estado = 'R' then 'Rechazado' end nestado,s.ids,s.codigo,
																						 telefono,s.aprobador,cedula,s.estado
																			   FROM solicitud s
																			  INNER JOIN beneficios b ON s.grupo = b.idb
																			  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																			  INNER JOIN colaboradores c ON s.codigo = c.codigo
																			  LEFT JOIN combos cb ON s.observacion = cb.idcb and s.beneficio = cb.idb
																              LEFT JOIN jeranquia j ON s.escolaridad = j.idj
																			  WHERE s.codigo = '$cod'
																			    AND s.estado IN ('P','T')
																			  ORDER BY s.grupo,ids DESC");
											}

	               }
	              ?>

	              <?php   while($row = $result->fetch_assoc()){
	              $records[] = $row;
                  $i = $i + 1;

				  $ncliente = $row['nombres'];
				  $cedula = $row['cedula'];
				  $codigo = $row['codigo'];
				  $grupo = $row['grupo'];
				  $beneficio = $row['beneficio'];
				  $codb = $row['codb'];
				  $fechasol = $row['fechasolicitud'];
				  $fecha_actual = date("d-m-Y");
				  $estd = $row['nestado'];	
				  $ids = $row['ids'];
				  $aprobador = $row['aprobador'];

				  if ($codb == 33)
				  {
					$beneficio = $beneficio.' - '.$row['convocatoria'];
				  }
				  

				  /*if ($fechasol == $fecha_actual && $estd == 'Pendiente' && $i == 1 && $rol == 1) {
					?>

                     <script language="javascript">
                        alert('Tu solicitud de beneficio ha sido grabada y esta en proceso de aprobación, debes estar pendiente a la notificación por correo.');
					 </script>

					<?php
				  }*/
	              ?>
	              <tr>
                    <td class="text-center" style="font-size:75%;"><?php echo $i; ?></td>
	                  <td class="text-left" style="font-size:75%;"><?php echo $row['grupo']; ?></td>
	                  <td class="text-left" style="font-size:80%;"><?php echo $beneficio; ?></td>
					  <?php if ($rol >= 2) { ?>
					  <td style="font-size:85%;">
					      <span style="text-transform:capitalize;">
						     <?php echo $row['nombres']; ?>
						  </span>
					  </td>
					  <?php } ?>
	                  <!--<td class="text-left"><?php //echo $row['fecha']; ?></td>
	                  <td><?php //echo $row['duracion']; ?></td> 
	                  <td><?php //echo $row['unidadmedida']; ?></td>-->
	                  <td style="font-size:80%;"><?php if ($codb == 5) {echo "Telefono: ".$row['telefono']." Observacion: ".$row['observacion'];} else {echo $row['observacion'];} ?></td>
	                  <td style="font-size:80%;"><?php echo $fechasol; ?></td>
	                  
							<td>
							            <div class="row">
							                    <div class="col-xs-2">
  							                        <form action="veregistroefr.php" method="POST" target="_blank">
                                                        <div class="form-group">
                                                           <input type="hidden" name="sol" value="<?php echo $ids; ?>">
														   <input type="hidden" name="cedula" value="<?php echo $codigo; ?>">
                                                           <button type="submit" class="btn btn-link btn-xs" title="Ver solicitud"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>
                                                        </div>
                                                    </form>
												</div>
												<div class="col-xs-2">
  							                        <form action="elimsolefr.php" method="POST">
                                                        <div class="form-group">
                                                           <input type="hidden" name="sol" value="<?php echo $ids; ?>">
														   <input type="hidden" name="aprob" value="<?php echo $aprobador; ?>">
                                                           <button type="submit" class="btn btn-link btn-xs" title="Borrar solicitud"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></button>
                                                        </div>
                                                    </form>
												</div>
										<?php if ($rol >= 2 && $codigo <> $cod && $row['estado'] <> 'T') { ?>
	                 
											
												<div class="col-xs-1">
													<form id="aprobar">
														<div class="form-group">
															<button type="button" class="btn btn-primary btn-xs"  onclick="modal1(this.id)" id="<?php echo $ids; ?>" title="Aprobar Solicitud">
														     <span class="glyphicon glyphicon-ok" aria-hidden="true">
													        </button>
														</div>
													</form>
												</div>
												
												<div class="col-xs-2">
												    <form id="rechazar">
														<div class="form-group">
															<button type="button" class="btn btn-danger btn-xs"  onclick="modal(this.id)" id="<?php echo $ids; ?>" title="Rechazar Solicitud">
													         <span class="glyphicon glyphicon-remove" aria-hidden="true">
															</button>
														</div>
													</form>
												</div>
											
										<?php } ?>

										       
											</div>
	                  </td>
									
	                </tr>
	                <?php } ?>
	          </tbody>
	        </table>

	      </div>
	   </div>


	  </div>

  <!-- The Modal Rechazar-->
  <div class="modal" id="myModal">
    <div class="modal-dialog">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Registrar observación de rechazo</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">

			</div>
				<form class="" action="aprobar.php" method="POST">
			<div class="modal-body">
				<textarea name="motivo" id="motivo" rows="5" cols="60" required></textarea>
      </div>


        <!-- Modal footer -->
				<div class="row justify-content-center">
					<div class="col-sm-1 col-sm-offset-1">
				    <div class="form-group">

				  <input type="hidden" id="ids1" name="ids">
                  <input type="hidden" name="tipo" value="R">
				  <button type="submit" class="btn btn-primary"  title="Aprobar Solicitud">Guardar</button>
				</form>
            </div>
					</div>

					<div class="col-sm-1 col-sm-offset-1">
				    <div class="form-group">
          		<button type="button" class="btn btn-danger" onclick="cerrarmodal()">Salir</button>
						</div>
          </div>

      </div>
    </div>
  </div>
</div>

	<!--  Fin modal Rechazar -->

<!-- The Modal Aprobar -->
<div class="modal" id="myModal1">
    <div class="modal-dialog">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Registrar observación de aprobación<noscript></noscript></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">

			</div>
				<form class="" action="aprobar.php" method="POST">
			<div class="modal-body">
				<textarea name="motivo" id="motivo" rows="5" cols="60" required></textarea>
      </div>


        <!-- Modal footer -->
				<div class="row justify-content-center">
					<div class="col-sm-1 col-sm-offset-1">
				    <div class="form-group">

				  <input type="hidden" id="ids2" name="ids">
				  <input type="hidden" name="tipo" value="A">
				  <button type="submit" class="btn btn-primary"  title="Aprobar Solicitud">Guardar</button>                 
				</form>
            </div>
					</div>

					<div class="col-sm-1 col-sm-offset-1">
				    <div class="form-group">
          		<button type="button" class="btn btn-danger" onclick="cerrarmodal1()">Salir</button>
						</div>
          </div>

      </div>
    </div>
  </div>
</div>

	<!--  Fin modal Aprobar -->

	<script>
	    function modal(e) {
	      var ModalEdit = new bootstrap.Modal(myModal, {}).show();
				document.getElementById("ids1").value = e;
	    }

	  </script>

    <script>
	    function modal1(e) {
	      var ModalEdit1 = new bootstrap.Modal(myModal1, {}).show();
				document.getElementById("ids2").value = e;
	    }

	  </script> 
	
		<script>
			function cerrarmodal(){
			$('#myModal').modal('hide');
			}
		</script>

       <script>
			function cerrarmodal1(){
			$('#myModal1').modal('hide');
			}
		</script>

</body>
</html>
