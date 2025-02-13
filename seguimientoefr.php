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
  <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>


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
						<th class="text-center">Fecha_beneficio</th>
						<th class="text-center" colspan="2">Duración</th>
						<th class="text-center">Observación</th>
						<th class="text-center">Fecha_solicitud</th>
						<th class="text-center"><?php if ($rol >= 2) { echo "SOLICITANTE";?> </th>
						<th class="text-center">Acción</th>
						<?php } else { echo "Estado";} ?> 
					</tr>

	          <tbody>

	            <?php



							if($filter > 0){


									$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
										                                CASE when unidadmedida = 'H' then 'Horas'
																		     when unidadmedida = 'D' then 'Días'
																		     when unidadmedida = 'M' then 'Meses' end unidadmedida,
										                                observacion2 as observacion,fechasolicitud,
																		CASE when s.estado = 'P' then 'Pendiente'
																		     when s.estado = 'T' then 'Pendiente'
																			 when s.estado = 'A' then 'Aprobado'
																			 when s.estado = 'R' then 'Rechazado' end estado,s.ids,
																		nombres,cedula,s.codigo
																   FROM solicitud s
																  INNER JOIN beneficios b ON s.grupo = b.idb
																  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																  INNER JOIN colaboradores c ON s.codigo = c.codigo
								 								  WHERE s.grupo = '$filter'
																	AND s.estado = 'P'
                                                                    AND s.aprobador = '$cli'
																  UNION
																  SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
																		 CASE when unidadmedida = 'H' then 'Horas'
																			  when unidadmedida = 'D' then 'Días'
																			  when unidadmedida = 'M' then 'Meses' end unidadmedida,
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
																     AND s.grupo = '$filter'
																	 AND s.estado IN ('T')");

	             }else
	                  {
									$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
									      								CASE when unidadmedida = 'H' then 'Horas'
										     								 when unidadmedida = 'D' then 'Días'
																		     when unidadmedida = 'M' then 'Meses' end unidadmedida,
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
																  SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
																		 CASE when unidadmedida = 'H' then 'Horas'
																			  when unidadmedida = 'D' then 'Días'
																			  when unidadmedida = 'M' then 'Meses' end unidadmedida,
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
	              ?>
	              <tr>
                    <td class="text-center" style="font-size:75%;"><?php echo $i; ?></td>
	                  <td class="text-left" style="font-size:75%;"><?php echo $row['grupo']; ?></td>
	                  <td class="text-left"><?php echo $beneficio; ?></td>
	                  <td class="text-left"><?php echo $row['fecha']; ?></td>
	                  <td><?php echo $row['duracion']; ?></td>
	                  <td><?php echo $row['unidadmedida']; ?></td>
	                  <td style="font-size:75%;"><?php echo $row['observacion']; ?></td>
	                  <td><?php echo $row['fechasolicitud']; ?></td>
	                  <td style="font-size:75%;"><?php if ($rol >= 2) 
					                                    {
	                                                       echo $row['nombres'];
														}else {
																	echo $row['estado'];
														      } ?>
					  </td>
					<?php if ($rol >= 2 && $codigo <> $cod) { ?>
	                  <td>
										
						<input type="hidden" name="ids" value="<?php echo $row['ids']; ?>">
						<input type="hidden" name="est" value="A">
						<input type="hidden" name="cod" value="<?php echo $cod; ?>">
						<input type="hidden" name="observacion" value="">
						<input type="hidden" name="grupo" value="<?php echo $row['grupo']; ?>">
						<input type="hidden" name="beneficio" value="<?php echo $row['beneficio']; ?>">
						<input type="hidden" name="cliente" value="<?php echo $cli; ?>">
						<input type="hidden" name="ncliente" value="<?php echo $ncliente; ?>">
						<input type="hidden" name="cedula" value="<?php echo $cedula; ?>">
						<input type="hidden" name="tipo" value="A">
						<div class="row">
							<div class="col-xs-2">
  							  <form action="veregistroefr.php" method="POST" target="_blank">
                                 <div class="form-group">
                                    <input type="hidden" name="sol" value="<?php echo $row['ids']; ?>">
							        <input type="hidden" name="cedula" value="<?php echo $cedula; ?>">
                                    <button type="submit" class="btn btn-link btn-xs" title="Ver solicitud"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>
                                 </div>
                              </form>
							</div>
						    <div class="col-xs-1">
    						    <form id="aprobar">
								   <div class="form-group">
										<button type="button" class="btn btn-primary btn-xs" 
										 onclick="modal1(this.id, '<?php echo $codb; ?>')"  
										 id="<?php echo $row['ids']; ?>" title="Aprobar Solicitud">
											<span class="glyphicon glyphicon-ok" aria-hidden="true">
										</button>
					               </div>
						        </form>
					        </div>

							<div class="col-xs-1">
  						        <form id="rechazar">
								  <div class="form-group">
										<button type="button" class="btn btn-danger btn-xs"  onclick="modal(this.id)" id="<?php echo $row['ids'] ?>" title="Rechazar Solicitud">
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




	  </div><center>
	  <p>gocs&copy; Santiago de Cali - Valle del Cauca - <?php echo date("d M Y");?></p
	  </center>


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
		<form class="" action="aprobar.php" method="POST">
        <!-- Modal body -->
        <div class="modal-body">
			  <div class="row justify-content-center" id="lenmon" style="display: none">
				<div class="col-sm-4">
				    <div class="form-group" >
						<label>Valor Lentes</label>
						<input type="text" name="lentes" id="lentes" class="form-control form-control-sm form-range"
						 onchange="formatNumber(this)" onkeyup="formatNumber(this)">
					</div>
				</div>

				<div class="col-sm-4">
				    <div class="form-group" >
						<label>Valor Montura</label>
						<input type="text" name="montura" id="montura" class="form-control form-control-sm form-range"
						 onchange="formatNumber(this)" onkeyup="formatNumber(this)">
					</div>
			    </div>
			  </div>
			</div>
				
			<div class="modal-body">
				<textarea name="motivo" id="motivo" rows="5" cols="60" required></textarea>
      </div>


        <!-- Modal footer -->
				<div class="row justify-content-center">
					<div class="col-sm-1 col-sm-offset-1">
				    <div class="form-group">

				  <input type="hidden" id="ids2" name="ids">
				  <input type="hidden" id="idb" name="idb">
				  <input type="hidden" name="tipo" value="A">
				  <button type="submit" class="btn btn-primary" onclick="validateInput()" title="Aprobar Solicitud">Guardar</button>                 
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
	    function modal(id) {
	      var ModalEdit = new bootstrap.Modal(myModal, {}).show();
				document.getElementById("ids1").value = id;
	    }

	  </script>

    <script>
	    function modal1(id,beneficio) {
	      var ModalEdit1 = new bootstrap.Modal(myModal1, {}).show();
		  document.getElementById("ids2").value = id;
		  document.getElementById("idb").value = beneficio;

		  if (beneficio == 28){
                    document.getElementById('lenmon').style.display = 'block'; 
                  }
                  else{
                    document.getElementById('lenmon').style.display = 'none'; 
                  }
		  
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

		<script>
		    function validateInput() {
			    var inputValue = document.getElementById("valaux").value;
				if (inputValue == 28)
				{
					alert("si");
					document.getElementById('valoraux').style.display = 'block';
				}
				else
				{
					document.getElementById('valoraux').style.display = 'none';
					Alert("No");
				}
		}
		</script>

<script src="assets/js/formatonum.js" type="text/javascript"></script>

</body>
</html>
