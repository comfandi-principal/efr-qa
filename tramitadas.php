<?php
error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];
 $cod = $_SESSION['cod'];
 echo $clv = $_SESSION['clv'];

 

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

<nav class="navbar navbar-default navbar-fixed-top">
<?php include('nav.php');     ?>
</nav>



		<div class="container">
			<div class="content">
	      <h2>Beneficios solicitados</h2>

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
						<th class="text-center">Beneficio</th>
						<?php if ($rol >= 2) { ?>
						<th class="text-center">Solicitante</th> <?php } ?>
						<th class="text-center">Fecha solicitud</th>
                        <th class="text-center">Fecha beneficio</th>
                        <th class="text-center">Fecha Aprobación</th>
						<th class="text-center">Observación</th>
                        <th class="text-center">Estado</th>
						<th class="text-center">Gestión</th>
                        <th class="text-center">Calificar</th>
					</tr>

	          <tbody>

	            <?php



							if($filter > 0){

								if ($rol >= 1) {
									 /* ============================ ❗Importante ❗==================================
									 ============== Se modificó esta consulta para mostrar ========================= 
									 ===== el estado ('P' Pendiente, 'A' Aprobado, 'T' Tramitado (solicitado)) ===== */

									$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
										                                CASE when unidadmedida = 'H' then 'Horas'
																		     when unidadmedida = 'D' then 'Días'
																		     when unidadmedida = 'M' then 'Meses' end unidadmedida,
										                                observacion2 as observacion,fechasolicitud,
																		CASE when s.estado = 'P' then 'Pendiente'
																		     when s.estado = 'A' then 'Aprobado'
																			 when s.estado = 'R' then 'Rechazado'
																			 when s.estado = 'T' then 'Tramitado (Solicitado)' end estado,s.ids,
																		nombres,cedula,s.codigo,telefono,fechaaprob,calificacion
																   FROM solicitud s
																  INNER JOIN beneficios b ON s.grupo = b.idb
																  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																  INNER JOIN colaboradores c ON s.codigo = c.codigo
								 								  WHERE s.grupo = '$filter'
																	AND s.estado IN ('A','R')
                                                                    AND s.aprobador = '$cli' OR s.codigo = '$cod'
																  ORDER BY ids DESC");



								}else {
									$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,fecha,duracion,
										                                CASE when unidadmedida = 'H' then 'Horas'
																		     when unidadmedida = 'D' then 'Días'
																			 when unidadmedida = 'M' then 'Meses' end unidadmedida,
										                                observacion2 as observacion,fechasolicitud,
																		CASE when s.estado = 'P' then 'Pendiente'
																		     when s.estado = 'A' then 'Aprobado'
																			 when s.estado = 'R' then 'Rechazado' end estado,s.ids,s.codigo,telefono,fechaaprob,calificacion
																   FROM solicitud s
																  INNER JOIN beneficios b ON s.grupo = b.idb
												                  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																  WHERE s.grupo = '$filter'
																    AND s.codigo = '$cod'
																	AND s.estado IN ('A','R')
																  ORDER BY ids DESC");
								}



	             }else
	                  {
											if ($rol >= 1) {
												$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
																					CASE when unidadmedida = 'H' then 'Horas'
																						 when unidadmedida = 'D' then 'Días'
																					     when unidadmedida = 'M' then 'Meses' end unidadmedida,
													                                observacion2 as observacion,date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
																					CASE when s.estado = 'P' then 'Pendiente'
																					     when s.estado = 'A' then 'Aprobado'
																						 when s.estado = 'R' then 'Rechazado' end estado,s.ids,
																					nombres,cedula,s.codigo,telefono,fechaaprob,calificacion
																			   FROM solicitud s
																			  INNER JOIN beneficios b ON s.grupo = b.idb
																			  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																			  INNER JOIN colaboradores c ON s.codigo = c.codigo
                                                                              WHERE (s.aprobador = '$cli' OR s.codigo = '$cod')
																			    AND s.estado IN ('A','R')
																			  ORDER BY s.grupo,ids DESC");
											}
											else {
												$result = $conexion ->query("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,fecha,duracion,
																					CASE when unidadmedida = 'H' then 'Horas'
																					     when unidadmedida = 'D' then 'Días'
																						 when unidadmedida = 'M' then 'Meses' end unidadmedida,
													                                observacion2 as observacion,date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
																					CASE when s.estado = 'P' then 'Pendiente'
																					     when s.estado = 'A' then 'Aprobado'
																						 when s.estado = 'R' then 'Rechazado' end estado,s.ids,s.codigo,telefono,fechaaprob,calificacion
																			   FROM solicitud s
																			  INNER JOIN beneficios b ON s.grupo = b.idb
																			  INNER JOIN beneficios b1 ON s.beneficio = b1.idb
																			  WHERE s.codigo = '$cod'
																			    AND s.estado IN ('A','R')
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
				  $beneficio = $row['beneficio'];
				  $codb = $row['codb'];
				  $fechasol = $row['fechasolicitud'];
				  $fecha_actual = date("d-m-Y");
				  $estd = $row['estado'];	
				  $ids = $row['ids'];
				  
	              ?>
	              <tr>
                    <td class="text-center" style="font-size:75%;"><?php echo $i; ?></td>
	                  <td class="text-center" class="text-left"><?php echo $beneficio; ?></td>
                      <?php if ($rol >= 2) { ?>
					  <td style="font-size:85%;">
					      <span style="text-transform:capitalize;">
						     <?php echo $ncliente; ?>
						  </span>
					  </td>
                      <?php } ?>
	                  <td class="text-center" style="font-size:75%;"><?php echo $row['fecha']; ?></td>
	                  <td class="text-center" style="font-size:75%;"><?php echo $fechasol; ?></td> 
	                  <td class="text-center" style="font-size:75%;"><?php echo $row['fechaaprob']; ?></td>
	                  <td class="text-center" style="font-size:75%;"><?php echo $row['observacion']; ?></td>
                      <td><?php echo $estd; ?></td>
                      <td>
					      <div class="row">
						    <div class="col-xs-1">
  						       <form action="veregistroefr.php" method="POST" target="_blank">
                                    <div class="form-group">
                                        <input type="hidden" name="sol" value="<?php echo $ids; ?>">
						                <input type="hidden" name="cedula" value="<?php echo $codigo; ?>">
                                        <button type="submit" class="btn btn-link btn-xs" title="Ver solicitud"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>
                                    </div>
                                </form>
							</div>
							<?php if ($rol >= 2 && $codigo <> $cod) { ?>
	                 
											
							<div class="col-xs-1 ">
							  <form id="aprobar">
							    <div class="form-group">
								  <button type="button" class="btn btn-primary btn-xs"  onclick="modal1(this.id)" id="<?php echo $ids; ?>" title="Aprobar Solicitud">
									 <span class="glyphicon glyphicon-ok" aria-hidden="true">
								  </button>
								</div>
							  </form>
							</div>
												
							<div class="col-xs-1">
							  <form id="rechazar">
								<div class="form-group">
							       <button type="button" class="btn btn-danger btn-xs"  onclick="modal(this.id)" id="<?php echo $ids; ?>" title="Rechazar Solicitud">
									  <span class="glyphicon glyphicon-remove" aria-hidden="true">
                                   </button>
								</div>
							  </form>
							</div>
							<?php } ?>
							<?php if ($clv == 1 ) { ?>
								<div class="col-xs-2">
								<form action="elimsolefrjf.php" method="POST">
									<div class="form-group">
										<input type="hidden" name="sol" value="<?php echo $ids; ?>">
										<button type="submit" class="btn btn-link btn-xs" title="Borrar solicitud"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></button>
									</div>
								</form>
								</div>
							<?php } ?>				


                          </div>
	                    </td>
                        <td class="text-sm-right">  <!-- Calificacion -->
                            <div class="col-sm-2 col-sm-offset-1">
                                <?php if ($row['calificacion'] > 0) 
                                    { 
                                        switch ($row['calificacion']) 
                                        {
                                            case 1: echo "    <font size='3'>★</font>"; break;
                                            case 2: echo "    <font size='3'>★★</font>"; break;
                                            case 3: echo "    <font size='3'>★★★</font>"; break;
                                            case 4: echo "    <font size='3'>★★★★</font>"; break;
                                            case 5: echo "    <font size='3'>★★★★★</font>"; break;                                                
                                        }   
                                        } else {?>
                            </div>  
                            <div class="col-sm-1 col-sm-offset-0">
                                <form id="calificar">
                                    <div class="form-group">
                                      <button type="button" class="btn btn-info btn-xs"  onclick="modal2(this.id)" id="<?php echo $ids; ?>" title="Calificar">
                                         <span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>
                                      </button>
                                    </div>
                                </form>
                            </div>
                            <?php } ?>
                        </td>


                        </td> <!-- Cierra Calificacion -->
									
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

   <!-- The Modal calificar-->
   <style media="screen">
     label{ color:grey;}
     input[type = "radio"]{ display:none;}
     .clasificacion{
      direction: rtl;/* right to left */
      unicode-bidi: bidi-override;/* bidi de bidireccional */
      }
      label:hover{color:orange;}
      label:hover ~ label{color:orange;}
      input[type = "radio"]:checked ~ label{color:orange;}

   </style>

   <div class="modal" id="myModal2">
     <div class="modal-dialog">
       <div class="modal-content">

         <!-- Modal Header -->
         <div class="modal-header">
           <h4 class="modal-title">Califique de 1 a 5 su nivel de satisfacción con el acceso a este beneficio efr.</h4>
           <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>

         <!-- Modal body -->
         <div class="modal-body">

         </div>
        <form class="" action="calificar.php" method="POST">
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-7 col-sm-offset-1">
                  <p class="clasificacion">
                  <input id="radio1" type="radio" name="estrellas" value="5" required>
                    <label for="radio1"><font size="8">★</font></label>
                  <input id="radio2" type="radio" name="estrellas" value="4" required>
                    <label for="radio2"><font size="8">★</font></label>
                  <input id="radio3" type="radio" name="estrellas" value="3" required>
                    <label for="radio3"><font size="8">★</font></label>
                  <input id="radio4" type="radio" name="estrellas" value="2" required>
                    <label for="radio4"><font size="8">★</font></label>
                  <input id="radio5" type="radio" name="estrellas" value="1" required>
                    <label for="radio5"><font size="8">★</font></label>
                </p>
              </div>
            </div>
          </div>


          <!-- Modal footer -->
          <div class="row justify-content-center">
            <div class="col-sm-1 col-sm-offset-1">
              <div class="form-group">
                    <input type="hidden" id="ids" name="id">
                    <button type="submit" class="btn btn-primary btn-sm"  title="Calificar">Guardar</button>
              </div>
            </div>
          </div>

        </form>
       </div>
     </div>
    </div>

  <!--  Fin modal  calificar -->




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
	    function modal2(e) {
	      var ModalEdit1 = new bootstrap.Modal(myModal2, {}).show();
				document.getElementById("ids").value = e;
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
			function cerrarmodal2(){
			$('#myModal2').modal('hide');
			}
		</script>


</body>
</html>
