<?php

     date_default_timezone_set("America/Lima");
     session_start();

			include("conecta.php");
      $cli = $_SESSION['cli'];
      $rol = $_SESSION['rol'];

      

      

      if (!isset($rol)) {
     	header("Location: login.php");
      }


			  $result = $conexion ->query("SELECT c.codigo,c.cedula,c.nombres,c.cargo,j.idj AS coddir,j.descripcion AS direccion, j1.idj codger ,j1.descripcion AS gerencia,
                                            j2.descripcion AS jefatura, j3.descripcion AS coordinacion,c.cargo,c.jefe,c1.cedula AS ccjefe,c1.nombres as njefe,
                                            round(DATEDIFF(CURDATE(), c.fingreso) / 30.4375,0) AS anti
                                       FROM colaboradores c
                                       LEFT JOIN jeranquia j ON c.direccion = j.idj
                                       LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
                                       LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
                                       LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
                                       LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
                                      WHERE c.cedula = '$cli'");

        $row = $result->fetch_assoc();
        $ger = $row['codger'];

        $_SESSION['cod'] = $row['codigo'];

				$result1 = $conexion ->query("SELECT idb,beneficio
                                       FROM beneficios
																			WHERE referencia = 0
                                        AND estado = 'A'
                                      ORDER BY beneficio ASC");

        
        $result2 = $conexion ->query("SELECT idj,descripcion AS jefatura
                                        FROM jeranquia
                                       WHERE referencia = '$ger'
                                       ORDER BY descripcion ASC");

        $result3 = $conexion ->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '10'
                                       ORDER BY detalle ASC");


        $result4 = $conexion ->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '9'
                                       ORDER BY detalle ASC");

      
        $result5 = $conexion ->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '27'
                                       ORDER BY detalle ASC");

        $result6 = $conexion ->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '31'
                                       ORDER BY detalle ASC");



 ?>
<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8" />
	<link rel="icon" type="image/png" href="assets/img/logoefr.png">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Somos EFR</title>

	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
  <meta name="viewport" content="width=device-width" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<!-- CSS Files -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
	  <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />

    <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>


		<script src="assets/js/validacionpr.js"></script>

     <script language="javascript">
      $(document).ready(function(){
          $("#gerencia").on('change', function () {
              $("#gerencia option:selected").each(function () {
                  idj=$(this).val();
                  $.post("jefatura.php", { idj: idj }, function(data){
                      $("#jefatura").html(data);
                  });
              });
         });
      });

      $(document).ready(function(){
          $("#jefatura").on('change', function () {
              $("#jefatura option:selected").each(function () {
                  idj=$(this).val();
                  $.post("coordinacion.php", { idj: idj }, function(data){
                      $("#coordinacion").html(data);
                  });
              });
         });
      });

      $(document).ready(function(){
          $("#coordinacion").on('change', function () {
              $("#coordinacion option:selected").each(function () {
                  idj=$(this).val();
                  $.post("aprobador.php", { idj: idj }, function(data){
                      $("#cargos").html(data);
                  });
              });
         });
      });
      </script>

      <!-- calcular fecha de acurdo a los dias habiles -->
	  

      <script type="text/javascript">
         $(document).ready(function(){
                  $("#duracion").on('change', function () {
                     
                          var dur = $("#duracion").val();
                          var fi = $("#fecha").val();

                          $.post("habiles.php", { fecha: fi , v : dur}, function(data){
                              $("#fechaf").html(data);
                          });
                     
                });
        });

         $(document).ready(function(){
                  $("#fecha").on('change', function () {
                     
                          var dur = $("#duracion").val();
                          var fi = $("#fecha").val();

                          $.post("habiles.php", { fecha: fi , v : dur}, function(data){
                              $("#fechaf").html(data);
                          });
                     
                });
        });

        

      </script>

      <style type="text/css">
          #telef{
            display : none;
          }
      </style>

		 
	
		 </script>




 <!-- Contador campo observaciones -->
<script>
    function actualizarContador() {
      var texto = document.getElementById("observacion").value;
      var longitudMaxima = 200; 
      var caracteresRestantes = longitudMaxima - texto.length;

      if (caracteresRestantes < 0) {
        document.getElementById("contador").style.color = "red";
      } else {
        document.getElementById("contador").style.color = "black";
      }

      document.getElementById("contador").textContent = caracteresRestantes;
    }
  </script>


</head>

<body>

<nav class="navbar navbar-default navbar-fixed-top">
    <?php   include('nav.php');  ?>
  </nav>



<div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.png')" width="80%" height="90%">

    <!--   Creative Tim Branding   -->


    <!--   Big container   -->
    <div class="container">


        <div class="row">
        <div class="col-sm-8 col-sm-offset-2">


            <!--      Wizard container        -->
            <div class="wizard-container">
                <div class="card wizard-card" data-color="orange" id="wizard">
                <form method="POST" id="formulario" action="guardaregistrospr.php" onsubmit="return enviado()" enctype="multipart/form-data">
                <!--        You can switch ' data-color="green" '  with one of the next bright colors: "blue", "green", "orange", "red"          -->

                    	<div class="wizard-header">
                        <!--	<h3>
														<img class="mb-4" src="assets/img/logoef.png" alt="" width="auto" height="auto">
                        	</h3>  -->
                    	</div>
						<div class="wizard-navigation">
							<ul>
	                <li><a href="#colaborador" data-toggle="tab">Colaborador</a></li>
									<li><a href="#beneficios" data-toggle="tab">Gestión de beneficios</a></li>
	            </ul>
						</div>  

                        <div class="tab-content">
                            <div class="tab-pane" id="colaborador">
                              <div class="row">
                                  <div class="col-sm-5 col-sm-offset-1">
                                      <div class="form-group">
                                        <label>Código</label>
																				<input type="text" class="form-control form-control-sm" name="codigo" id="codigo" value="<?php echo $row['codigo'];  ?>" readonly	>														  </div>
                                      </div>
                                  <div class="col-sm-5">
                                       <div class="form-group">
                                            <label>Documento </label><br>
                                             <input type="number" name="documento" class="form-control form-control-sm" value="<?php echo $row['cedula'];  ?>" readonly>
                                          </div>
                                  </div>
															</div>
															<div class="row">
                                  <div class="col-sm-10 col-sm-offset-1">
                                      <div class="form-group">
                                          <label>Nombres y Apellidos</label>
                                          <input type="text" id="nombres" style="text-transform:uppercase;" name="nombres" class="form-control form-control-sm" value="<?php echo $row['nombres'];  ?>" readonly>
                                      </div>
                                  </div>

                              </div>
															<div class="row">
																<div class="col-sm-5 col-sm-offset-1">
																		<div class="form-group">
																				<label>Dirección</label>
																				<input type="direccion" name="direccion" class="form-control form-control-sm" value="<?php echo $row['direccion'];  ?>" readonly>
																		</div>
																</div>
																<div class="col-sm-5">
																		<div class="form-group">
																				<label>Gerencia</label>
																				<div class="form-group">
																						<input type="gerencia" name="gerencia" class="form-control form-control-sm" value="<?php echo $row['gerencia'];  ?>" readonly>
																				</div>
																		</div>
																</div>
															</div>

															<div class="row">
																<div class="col-sm-5 col-sm-offset-1">
																		<div class="form-group">
																				<label>Jefatura</label>
																				<input type="jefatura" name="jefatura" class="form-control form-control-sm" value="<?php echo $row['jefatura'];  ?>" readonly>
																		</div>
																</div>
																<div class="col-sm-5">
																		<div class="form-group">
																				<label>Coordinación</label>
																				<div class="form-group">
																						<input type="coordina" name="coordina" class="form-control form-control-sm" value="<?php echo $row['coordinacion'];  ?>" readonly>
																				</div>
																		</div>
																</div>
															</div>
														</div>

                            

                            <div class="tab-pane" id="beneficios">
                                <div class="row">
                                    <div class="col-sm-4">
                                      <div class="form-group">
                                          <label>Grupo</label>
																					<select class="form-control" name="grupo" id="grupo" required>
												                    <option value="">Seleccione grupo</option>
												                    <?php while($row1 = $result1->fetch_assoc()){ ?>
												                    <option value="<?php echo $row1 ['idb']; ?>"><?php echo $row1 ['beneficio']; ?></option>
												                    <?php } ?>
												                  </select>
                                      </div>
                                    </div>

																		  <div class="col-sm-7">
                                       <div class="form-group" >
																				 <label>Beneficio</label>
																				 	<select class="form-control" name="beneficio" id="beneficio"  required>
																					</select>
                                       </div>
                                      </div>
                                </div>

																<div class="row" id="detalle" style="display: none">
																	<div class="col-sm-3" id="fec">
																			<div class="form-group">
																					<label>Fecha</label>
																					<input type="date" class="form-control" name="fecha" id="fecha" required>
																			</div>
																	</div>

																	<div class="col-sm-2" id="dur">
																			<div class="form-group">
																					<label>Duración</label>
																					<input type="number" class="form-control" name="duracion" id="duracion" min="0" max="100" value="0">
																			</div>
																	</div>

																	<div class="col-sm-3" id="tiem">
																			<div class="form-group">
																				<label>Tiempo</label>
																				<select class="form-control" name="unidadmedida" id="unidadmedida">
																					<option value="H" selected>Hora(s)</option>
																					<option value="D">Día(s)</option>
																					<option value="M">Mes(es)</option>
																				</select>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="horas">
																			<div class="form-group">
																				<label>Tiempo</label>
                                        <input type="text" class="form-control form-control-sm" value="Horas" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="telef">
																			<div class="form-group" >
																				<label>Teléfono</label>
																				<input type="text" name="telefono" id="telefono" class="form-control form-control-sm" >
																			</div>
																	</div>

                                  <div class="col-sm-3" id="fecf">
																			<div class="form-group">
																					<label>Fecha Fin</label>
																					<select name="fechaf" id="fechaf" class="form-control" disable></select>
																			</div>
																	</div>

                                  <div class="col-sm-4" id="lineacd">
																			<div class="form-group">
																					<label>Motivo</label>
																					<select name="tipoc" id="tipoc" class="form-control">
                                          </select>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="valor">
																			<div class="form-group" >
																				<label>Monto</label>
																				<input type="text" name="monto" id="monto" class="form-control form-control-sm form-range" 
                                        onchange="formatNumber(this)" onkeyup="formatNumber(this)"  value="0">
																			</div>
																	</div>

                                  <div class="col-sm-3" id="modali">
																			<div class="form-group" >
																				<label>Modalidad</label>
                                        <select name="mod" id="mod" class="form-control">
                                          <option value="">Seleccione modalidad</option>
                                          <option value="1">Suplementaria</option>
                                          <option value="2">Autonomo</option>
                                        </select>
																			</div>
																	</div>

                                  <div class="col-sm-4" id="frec">
																			<div class="form-group" >
																				<label>Elije la opción</label>
                                        <select name="frecia" id="frecia" class="form-control"></select>
																			</div>
																	</div>

                                  <div class="col-sm-4" id="flexi">
																			<div class="form-group" >
                                        <select name="flexible" id="flexible" class="form-control">
												                    <?php while($row5 = $result5->fetch_assoc()){ ?>
												                  <option value="<?php echo $row5 ['idcb']; ?>"><?php echo $row5 ['detalle']; ?></option>
												                    <?php } ?>
                                        </select>  
																			</div>
																	</div>

                                  <div class="col-sm-4" id="escol">
																			<div class="form-group" >
                                        <label>Escolaridad</label>
                                        <select name="escolaridad" id="escolaridad" class="form-control">
                                        </select>  
																			</div>
																	</div>

                                  <div class="col-sm-5" id="beneficiario">
																			<div class="form-group" >
																				<label id='lesc' style="display: none">Nombres beneficiario</label>
                                        <label id='ldif' style="display: none">Nombre del familiar fallecido</label>
																				<input type="text" name="nombreben" id="nombreben" class="form-control form-control-sm form-range">
																			</div>
																	</div>

                                  <div class="col-sm-3" id="docben">
																			<div class="form-group" >
																				<label>Doc beneficiario</label>
																				<input type="text" name="numdocben" id="numdocben" class="form-control form-control-sm form-range"
                                        onblur="validabenef()">
																			</div>
																	</div>

                                  <div class="col-sm-4" id="paren">
																			<div class="form-group" >
																				<label>Parentesco</label>
                                        <select name="parentesco" id="parentesco" class="form-control">
                                        <?php while($row6 = $result6->fetch_assoc()){ ?>
                                        <option value="<?php echo $row6['idcb']; ?>"><?php echo $row6['detalle']; ?></option>
                                      <?php } ?>
 
                                        </select>
																			</div>
																	</div>


                                  <div class="col-sm-3" id="edad">
																			<div class="form-group" >
																				<label>Fecha nacimiento</label>
																				<input type="date" name="edadben" id="edadben" class="form-control form-control-sm form-range">
																			</div>
																	</div>

                                  <div class="col-sm-8" id="carga">
																			<div class="form-group" >
																				<label>Subir evidencia <font color="#FC9D14">(Cargar un solo archivo en pdf, con todos los soportes)</font></label>
																				<input type="file" name="imagen" id="imagen" class="form-control form-control-sm"  multiple>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="hora">
																			<div class="form-group" >
																				<label>Hora</label>
																				<input type="datetime" name="horab" id="horab" class="form-control form-control-sm form-range">
																			</div>
																	</div>


															</div>



                              <div class="row">

                                <?php if ($row['jefe'] == 0 ) {  ?>

                                  <div class="col-sm-12">
                                   <label class="col-sm-12 control-label"><font color="#FC9D14"><strong> Los campos que debes completar a continuación son los de tu aprobador</strong></font></label>
                                  </div>

                               
                                  <div class="col-sm-3">
                                    <label class="col-sm-1 control-label">Jefatura</label>
                                      <select class="form-control" name="jefatura" id="jefatura" >
                                        <option value="">Seleccione</option>
                                        <?php while($row2 = $result2->fetch_assoc()){ ?>
                                        <option value="<?php echo $row2['idj']; ?>"><?php echo $row2['jefatura']; ?></option>
                                      <?php } ?>
                                      </select>
                                  </div>

                                  <div class="col-sm-4">
                                    <label class="col-sm-1 control-label">Coordinación</label>
                                      <select class="form-control" name="coordinacion" id="coordinacion" >
                                      </select>
                                  </div>

                                  <div class="col-sm-4">
                                    <label class="col-sm-1 control-label">Aprobador</label>
                                    <select class="form-control" style="text-transform:uppercase;" name="cargos" id="cargos" required>
                                    </select>
                                  </div>

                                <?php } else { ?>  

                                  <div class="col-sm-12">
                                        <!--button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#myModal">
                                          En caso de no ser su aprobador, actualicelo aquí
                                        </button -->
                                        <label class="col-sm-12 control-label"><font color="#FC9D14"><strong> En caso de no ser su aprobador informelo al grupo efr</strong></font></label>
                                  </div>

                                  
                                    <input type="hidden" name="jefe" id="jefe" value="<?php echo $row['ccjefe']; ?>" class="form-control form-control-sm form-range" readonly>

                                  <div class="col-sm-5">
                                    <label class="col-sm-1 control-label">Aprobador</label>
                                    <input type="text" name="njefe" id="njefe" value="<?php echo $row['njefe']; ?>" class="form-control form-control-sm form-range" style="text-transform:uppercase;" readonly>
                                  </div>

                                <?php } ?> 

                              </div>


                              <br>
                              <div class="row" id="obs">
                                   <div class="col-sm-10">
                                     <div class="form-group">
                                         <label>Observación</label>
                                         <textarea class="form-control  text-uppercase" name="observacion"
                                           id="observacion" style="width: 100%" maxlength="200" oninput="actualizarContador();"></textarea>
                                           <p style="font-size: 12px;"><font color="#FC9D14">Caracteres restantes: <span id="contador">200</span></font></p>
                                     </div>
                                   </div>
                               </div>


                            </div>
                        </div>

                        <div class="wizard-footer">

                            	<div class="pull-right" >
                                    <div id="pcaptch"></div>

                                    <input type='button' class='btn btn-next btn-fill btn-warning btn-wd btn-sm' name='next' value='Siguiente' />
                                    <input type='submit' class='btn btn-finish btn-fill btn-warning btn-wd btn-sm' id="finish" name='finish' value='Guardar' style='display:none'>

                                </div>
                                <div class="pull-left">
                                    <input type='button' class='btn btn-previous btn-fill btn-info btn-wd btn-sm' name='previous' value='Anterior' />
                                </div>
                                <div class="clearfix"></div>
                        </div>

                    </form>
                </div>
            </div> <!-- wizard container -->
        </div>
        </div> <!-- row -->
    </div> <!--  big container -->

</div>

<input type="hidden" class="form-control form-control-sm" name="ingreso" id="ingreso" value="<?php echo $row['anti'];  ?>" readonly	>														  </div>                               


<!--  Modal  -->

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="exampleModalLabel">Actualizar aprobador</h4>
      </div>
      <form action="actaprobador.php" method="POST">
      <div class="modal-body">
     
          <div class="form-group">
            <label for="recipient-name" class="control-label">Cédula del aprobador</label>
            <input type="text" class="form-control" name="codaprob" id="codaprob">
          </div>
       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn  btn-sm btn-primary">Guardar</button>
      </div>
    </form>
    </div>
  </div>
</div>

<!-- Fin modal -->

<!-- Modal Ayuda -->

<div class="modal fade" id="modalayu" tabindex="-1" role="dialog" aria-labelledby="Ayuda">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="exampleModalLabel">Auxilio de Lentes</h4>
      </div>
      <div class="modal-body">
      <p>A continuación debe cargar la Formula médica y la factura de venta. En el caso de no presentar
         factura de venta, puede entregar recibo de caja con el logo e información general de la óptica, 
         y con sello de cancelado.
      </p>
      <p>Este auxilio aplica exclusivamente para colaboradores Comfandi y solo aplica una vez por año.</p>
      <p>El archivo debe ser totalmente legible y subirlo con el nombre del colaborador seguido del tipo de auxilio.
         Ejemplo (PEDRO PEREZ - AUXLIO DE LENTES)</p>
       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn  btn-sm btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>

<!-- Fin modal ayuda -->

</body>

	<!--   Core JS Files   -->


	</script>

	<script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
	<script src="assets/js/jquery.bootstrap.wizard.js" type="text/javascript"></script>
	<script src="assets/js/formatonum.js" type="text/javascript"></script>
	<script src="https://www.google.com/recaptcha/api.js"></script>



	<script type="text/javascript">
		var onloadCallback = function() {
			grecaptcha.render('pcaptch', {
				'sitekey' : '6LdUbfocAAAAAOkDrWYRyR-Gz0V3m2NazexyEMV-'
			});
		};
	</script>


	<!--  Plugin for the Wizard -->
	<script src="assets/js/gsdk-bootstrap-wizard.js"></script>

	<!--  More information about jquery.validate here: http://jqueryvalidation.org/	 -->
	<script src="assets/js/jquery.validate.min.js"></script>
  <script src="assets/js/formatonum.js" type="text/javascript"></script>


</html>
