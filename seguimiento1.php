<?php

date_default_timezone_set("America/Lima");

 include("conecta.php");
 include ("csrf.php");
 $cli = $_SESSION['cli'];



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

	<style>
		.content {
			margin-top: 80px;
		}
	</style>

</head>


<body>

  <nav class="navbar navbar-default navbar-fixed-top">
  <?php  include('nav.php');  ?>
  </nav>


		<div class="container">
			<div class="content">
	      <h2>Beneficios Solicitados</h2>

	      <form class="form-inline" method="get">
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
	            <th class="text-center">GRUPO</th>
	  					<th class="text-center">BENEFICIO</th>
	  					<th class="text-center">FECHA_BEN</th>
	            <th class="text-center" colspan="2">DURACION</th>
	  					<th class="text-center">OBSERVACION</th>
	            <th class="text-center">FECHA_SOL</th>
	            <th class="text-center"><?php if ($rol > 0) {
	            	                               echo "SOLICITANTE";
																						 }else {
																						 	echo "ESTADO";
																						 } ?>
							</th>
	            <th class="text-center">ACCIÓN</th>
	  				</tr>

	          <tbody>

	            <?php



							if($filter > 0){

								if ($rol > 0) {

									$result = $conexion ->query("SELECT b.beneficio grupo,b1.beneficio,s.fecha,duracion,
										                                  CASE when unidadmedida = 'H' then 'Horas'
																											     when unidadmedida = 'D' then 'Días'
																											     when unidadmedida = 'M' then 'Meses' end unidadmedida,
										                                  observacion,fechasolicitud,
																											CASE when estado = 'P' then 'Pendiente'
																											     when estado = 'A' then 'Aprobado'
																													 when estado = 'R' then 'Rechazado' end estado,s.ids,
																											nombres
																								 FROM solicitud s
																								INNER JOIN beneficios b ON s.grupo = b.idb
																								INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																								INNER JOIN colaboradores c ON s.codigo = c.codigo
																								WHERE s.grupo = '$filter'
																									AND estado = 'P'
																								ORDER BY ids ASC");


								}else {
									$result = $conexion ->query("SELECT b.beneficio grupo,b1.beneficio,fecha,duracion,
										                                  CASE when unidadmedida = 'H' then 'Horas'
																											     when unidadmedida = 'D' then 'Días'
																											     when unidadmedida = 'M' then 'Meses' end unidadmedida,
										                                  observacion,fechasolicitud,
																											CASE when estado = 'P' then 'Pendiente'
																											     when estado = 'A' then 'Aprobado'
																													 when estado = 'R' then 'Rechazado' end estado,s.ids
																								 FROM solicitud s
																								INNER JOIN beneficios b ON s.grupo = b.idb
																								INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																								WHERE s.grupo = '$filter'
																								  AND s.codigo = '$cod'
																									AND estado = 'P'
																								ORDER BY ids ASC");
								}



	             }else
	                  {
											if ($rol > 0) {
												$result = $conexion ->query("SELECT b.beneficio grupo,b1.beneficio,s.fecha,duracion,
																														CASE when unidadmedida = 'H' then 'Horas'
																																 when unidadmedida = 'D' then 'Días'
																																 when unidadmedida = 'M' then 'Meses' end unidadmedida,
													                                  observacion,date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
																														CASE when estado = 'P' then 'Pendiente'
																														     when estado = 'A' then 'Aprobado'
																																 when estado = 'R' then 'Rechazado' end estado,s.ids,
																																 nombres
																											 FROM solicitud s
																											INNER JOIN beneficios b ON s.grupo = b.idb
																											INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																											INNER JOIN colaboradores c ON s.codigo = c.codigo

																											  AND estado = 'P'
																											ORDER BY s.grupo,ids DESC");
											}
											else {
												$result = $conexion ->query("SELECT b.beneficio grupo,b1.beneficio,fecha,duracion,
																														CASE when unidadmedida = 'H' then 'Horas'
																																 when unidadmedida = 'D' then 'Días'
																																 when unidadmedida = 'M' then 'Meses' end unidadmedida,
													                                  observacion,date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
																														CASE when estado = 'P' then 'Pendiente'
																														     when estado = 'A' then 'Aprobado'
																																 when estado = 'R' then 'Rechazado' end estado,s.ids
																											 FROM solicitud s
																											INNER JOIN beneficios b ON s.grupo = b.idb
																											INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																											WHERE s.codigo = '$cod'
																											  AND estado = 'P'
																											ORDER BY s.grupo,ids DESC");
											}

	               }
	              ?>

	              <?php   while($row = $result->fetch_assoc()){
	                $records[] = $row;
	              ?>
	              <tr>

	                  <td class="text-left"><?php echo $row['grupo']; ?></td>
	                  <td class="text-left"><?php echo $row['beneficio']; ?></td>
	                  <td class="text-left"><?php echo $row['fecha']; ?></td>
	                  <td><?php echo $row['duracion']; ?></td>
	                  <td><?php echo $row['unidadmedida']; ?></td>
	                  <td><?php echo $row['observacion']; ?></td>
	                  <td><?php echo $row['fechasolicitud']; ?></td>
	                  <td><?php if ($rol > 0) {
	                                echo $row['nombres'];
																}else {
																	echo $row['estado'];
																} ?>
										</td>
										<?php if ($rol > 0) { ?>
	                  <td>
											<div class="row">
												 <div class="col-sm-1 col-sm-offset-1">
															<form id="aprobar" method="POST" action="aprobar.php">
																	<div class="form-group">
																		 <input type="hidden" name="ids" value="<?php echo $row['ids']; ?>">
																		 <input type="hidden" name="est" value="A">
																		 <input type="hidden" name="cod" value="<?php echo $cod; ?>">
																		 <input type="hidden" name="observacion" value="">
																		 <button type="submit" class="btn btn-primary btn-sm"  title="Aprobar Solicitud"><span class="glyphicon glyphicon-ok" aria-hidden="true"></span></button>
																	</div>
															</form>
													</div>
														<div class="col-sm-2 col-sm-offset-1">
															 <form id="rechazar">
																	<div class="form-group">
																		<button type="button" class="btn btn-danger btn-sm"  onclick="modal(this.id)" id="<?php echo $row['ids'] ?>" title="Rechazar Solicitud">
																	    <span class="glyphicon glyphicon-remove" aria-hidden="true">
																	  </button>
																	</div>
																</form>
															</div>
													</div>
	                  </td>
									<?php } ?>
	                </tr>
	                <?php } ?>
	          </tbody>
	        </table>

	      </div>
	   </div>

	 <!--Modal -->


	  </div><center>
	  <p>gocs&copy; Santiago de Cali - Valle del Cauca - <?php echo date("d M Y");?></p
	  </center>


  <!-- The Modal -->
  <div class="modal" id="myModal">
    <div class="modal-dialog">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Registrar Observacion de Rechazo</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">

			</div>
				<form class="" action="aprobar.php" method="POST">
			<div class="modal-body">
				<textarea name="observacion" id="observacion" rows="5" cols="60" required></textarea>
      </div>


        <!-- Modal footer -->
				<div class="row justify-content-center">
					<div class="col-sm-1 col-sm-offset-1">
				    <div class="form-group">

									<input type="hidden" id="ids1" name="ids">
									<input type="hidden" name="est" value="R">
									<input type="hidden" name="cod" value="<?php echo $cod; ?>">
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

	<!--  Fin modal  -->

	<script>
	    function modal(e) {
	      var ModalEdit = new bootstrap.Modal(myModal, {}).show();
				document.getElementById("ids1").value = e;
	    }

	  </script>

		<script>
			function cerrarmodal(){
			alert("si");
			$('#miModal').modal('hide');
			}
		</script>

</body>
</html>
