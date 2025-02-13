<?php

     date_default_timezone_set("America/Lima");
     session_start();

			include("conecta.php");
      $cli = $_SESSION['cli'];
      $rol = $_SESSION['rol'];

      
      if (!isset($rol)) {
        header("Location: login.php");
        }
       
       
             if(isset($_POST['filtro']))
             {
       
               $filtro = $_POST['filtro'];
               $result = $conexion ->query("SELECT c.codigo,c.cedula,c.nombres,c.cargo,j.descripcion AS direccion, j1.descripcion AS gerencia,
                                                   j2.descripcion AS jefatura, j3.descripcion AS coordinacion,c.cargo,c.jefe,c1.cedula AS ccjefe,c1.nombres as njefe
                                              FROM colaboradores c
                                              LEFT JOIN jeranquia j ON c.direccion = j.idj
                                              LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
                                              LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
                                              LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
                                              LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
                                             WHERE c.codigo = '$filtro'");
       
               $row = $result->fetch_assoc();
       
       
             }
       

        $_SESSION['cod'] = $row['codigo'];

        if (isset($_POST['filtro']) AND $_POST['grupo'] <> '') {


          $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["filtro"],ENT_QUOTES)));
          $grupo = mysqli_real_escape_string($conexion,(strip_tags($_POST["grupo"],ENT_QUOTES)));
          $beneficio = mysqli_real_escape_string($conexion,(strip_tags($_POST["beneficio"],ENT_QUOTES)));
          $fecha = mysqli_real_escape_string($conexion,(strip_tags($_POST["fecha"],ENT_QUOTES)));
          $duracion = mysqli_real_escape_string($conexion,(strip_tags($_POST["duracion"],ENT_QUOTES)));
          $unidadmedida = mysqli_real_escape_string($conexion,(strip_tags($_POST["unidadmedida"],ENT_QUOTES)));
          $observacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["observacion"],ENT_QUOTES)));
          $aprob = mysqli_real_escape_string($conexion,(strip_tags($_POST["cargos"],ENT_QUOTES)));
          $tel = mysqli_real_escape_string($conexion,(strip_tags($_POST["telefono"],ENT_QUOTES)));
          $fechafin = mysqli_real_escape_string($conexion,(strip_tags($_POST["fechaf"],ENT_QUOTES)));
          $tipoc = mysqli_real_escape_string($conexion,(strip_tags($_POST["tipoc"],ENT_QUOTES)));
          $monto = mysqli_real_escape_string($conexion,(strip_tags($_POST["monto"],ENT_QUOTES)));
          $mod = mysqli_real_escape_string($conexion,(strip_tags($_POST["mod"],ENT_QUOTES)));
          $frecia = mysqli_real_escape_string($conexion,(strip_tags($_POST["frecia"],ENT_QUOTES)));
          $hora = mysqli_real_escape_string($conexion,(strip_tags($_POST["horab"],ENT_QUOTES)));
          
           //$nombreimg = $_FILES['image']['name']; //obtiene nombre del archivo
            //$archivo = $_FILES['image']['tmp_name']; //Contiene el Archivo

            $ruta = "reportes";
            //$ruta = $ruta."/".$nombreimg; //   /images.nombre.jpg
            //move_uploaded_file($archivo,$ruta);


            

            if(!isset($tel))
            {
              $tel = "NA";
            }
            if(!isset($fecha))
            {
              $fecha = date("d-m-Y h:i:s");
              
            }

            if (!isset($fechafin)) {
              
                $fechafin = $fecha;     
            
            }

            if ($grupo == 1 && $beneficio == 7) {
              $unidadmedida = 'D';
            }
          
            if ($grupo == 1 && $beneficio == 10) {
              $unidadmedida = $tipoc;
            }

            if ($mod == 2) {
              $frecia = '0';
            }
            
            if ($beneficio == 21) {
              $fecha = $fecha." ".$hora;
            }

            if ($beneficio == 24) {
                $archivo_subido = $ruta ."/". basename($_FILES['imagen']['name']);

                $fileTmpPath = $_FILES['imagen']['tmp_name'];
                $fileName = $_FILES['imagen']['name'];
                $fileSize = $_FILES['imagen']['size'];
                $fileType = $_FILES['imagen']['type'];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $allowedfileExtensions = array('pdf');
                  if (in_array($fileExtension, $allowedfileExtensions)) {
                    
                      $uploadFileDir = './evidencia/';
                      $dest_path = $uploadFileDir . $newFileName;
                      move_uploaded_file($fileTmpPath, $dest_path);
                  }   
                  else{
                    $ban = 1;
                    header("Location: registroefr.php");
                  }
                
          }

          if ($ban == 0) {
  

              $cons = "CALL GHINSSOL('$codigo','$grupo','$beneficio','$fecha','$duracion','$unidadmedida',
                                          '$observacion','$aprob','$tel','$fechafin','$monto','$mod','$frecia','$dest_path')";
        
              if (!$result = $conexion->query($cons))
              {
                 echo "Error: (" . $conexion->errno . ") " . $conexion->error;
                 header("Location: seguimiento.php");
              }
              else {
        
                $row = $result->fetch_assoc();
                $aux = $row['valor'];
        
                if ($aux > 0) {
                    $ms = 1;
                    header("Location: seguimiento.php?r=".$ms);
                }
                else {
                  echo "Se presento un error al registrar el beneficio";
                }
        
        
              }
        
        }
        }
  

				$result1 = $conexion ->query("SELECT idb,beneficio
                                       FROM beneficios
																			WHERE referencia = 0
                                      ORDER BY beneficio ASC");

        
        $result3 = $conexion ->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '10'
                                       ORDER BY detalle ASC");


        $result4 = $conexion ->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '9'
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


		<script language="javascript">
     $(document).ready(function(){
         $("#grupo").on('change', function () {
             $("#grupo option:selected").each(function () {
                 idb=$(this).val();
                 $.post("beneficio.php", { idb: idb }, function(data){
                     $("#beneficio").html(data);
                 });
             });
        });

        

     });

		 $(document).ready(function(){
				 $("#beneficio").on('change', function () {
						 $("#beneficio option:selected").each(function () {
								 idb=$(this).val();
								 $.post("descripcionben.php", { idb: idb }, function(data){
                  alert(data);
										 $("#descripcionben").html(data);

                     document.getElementById('detalle').style.display='block';
                     
                     if (idb == 5) {
                      
                      document.getElementById('telef').style.display = 'block';
                      document.getElementById('dur').style.display = 'none';
                      document.getElementById('tiem').style.display = 'none';
                      document.getElementById('fec').style.display = 'none';
                      document.getElementById('fecf').style.display = 'none';
                      document.getElementById('lineacd').style.display = 'none';
                      document.getElementById('valor').style.display = 'none';
                      document.getElementById('modali').style.display = 'none';
                      document.getElementById('frec').style.display = 'none';
                      document.getElementById('carga').style.display = 'none';
                      document.getElementById('hora').style.display = 'none';
                     }
                     else if (idb == 7 || idb == 6 || idb == 19 || idb == 22 || idb == 20 || idb == 18){
                          document.getElementById('dur').style.display = 'block';
                          document.getElementById('fec').style.display = 'block';
                          document.getElementById('fecf').style.display = 'block';                     
                          document.getElementById('telef').style.display = 'none';
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('lineacd').style.display = 'none';
                          document.getElementById('valor').style.display = 'none';
                          document.getElementById('modali').style.display = 'none';
                          document.getElementById('frec').style.display = 'none';
                          document.getElementById('carga').style.display = 'none';
                          document.getElementById('hora').style.display = 'none';
                     }
                     else if(idb == 10)
                     {
                          document.getElementById('telef').style.display = 'block';
                          document.getElementById('lineacd').style.display = 'block';
                          document.getElementById('dur').style.display = 'none';
                          document.getElementById('fec').style.display = 'none';
                          document.getElementById('fecf').style.display = 'none';                     
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('valor').style.display = 'none';
                          document.getElementById('modali').style.display = 'none';
                          document.getElementById('frec').style.display = 'none';
                          document.getElementById('carga').style.display = 'none';
                          document.getElementById('hora').style.display = 'none';
                          $.post("linea.php", { idb: idb }, function(data){
                          
										      $("#tipoc").html(data);
                          })
                     }
                     else if(idb == 9)
                     {
                          document.getElementById('telef').style.display = 'block';
                          document.getElementById('lineacd').style.display = 'block';
                          document.getElementById('dur').style.display = 'none';
                          document.getElementById('fec').style.display = 'none';
                          document.getElementById('fecf').style.display = 'none';                     
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('valor').style.display = 'block';
                          document.getElementById('modali').style.display = 'none';
                          document.getElementById('frec').style.display = 'none';
                          document.getElementById('carga').style.display = 'none';
                          document.getElementById('hora').style.display = 'none';
                          $.post("linea.php", { idb: idb }, function(data){
                          
										      $("#tipoc").html(data);
                          })
                     }
                     else if(idb == 15)
                     {
                          document.getElementById('telef').style.display = 'none';
                          document.getElementById('lineacd').style.display = 'none';
                          document.getElementById('dur').style.display = 'none';
                          document.getElementById('fec').style.display = 'none';
                          document.getElementById('fecf').style.display = 'none';                     
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('valor').style.display = 'none';
                          document.getElementById('modali').style.display = 'block';
                          document.getElementById('carga').style.display = 'none';
                          document.getElementById('hora').style.display = 'none';

                          $("#mod").on('change', function () {
                              $("#mod option:selected").each(function () {
                                  md=$(this).val();
                                  if (md == 1) {
                                     document.getElementById('frec').style.display = 'block';
                                     $.post("linea.php", { idb: idb }, function(data){    
										                 $("#frecia").html(data);
                                      })                                    
                                   }
                                   else{
                                    document.getElementById('frec').style.display = 'none';
                                   }
                                })
                             })
                     }
                     else if (idb == 24){
                          document.getElementById('dur').style.display = 'none';
                          document.getElementById('fec').style.display = 'none';
                          document.getElementById('fecf').style.display = 'none';                     
                          document.getElementById('telef').style.display = 'block';
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('lineacd').style.display = 'none';
                          document.getElementById('valor').style.display = 'none';
                          document.getElementById('modali').style.display = 'none';
                          document.getElementById('frec').style.display = 'none';
                          document.getElementById('carga').style.display = 'block';
                          document.getElementById('hora').style.display = 'none';
                     }
                     else if (idb == 21){
                          document.getElementById('dur').style.display = 'none';
                          document.getElementById('fec').style.display = 'block';
                          document.getElementById('fecf').style.display = 'none';                     
                          document.getElementById('telef').style.display = 'none';
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('lineacd').style.display = 'none';
                          document.getElementById('valor').style.display = 'none';
                          document.getElementById('modali').style.display = 'none';
                          document.getElementById('frec').style.display = 'none';
                          document.getElementById('carga').style.display = 'none';
                          document.getElementById('hora').style.display = 'block';
                     }
                     else if (idb == 12){
                       document.getElementById('telef').style.display = 'none';
                       document.getElementById('fecf').style.display = 'none';
                       document.getElementById('dur').style.display = 'none';
                       document.getElementById('tiem').style.display = 'none';
                       document.getElementById('fec').style.display = 'block';
                       document.getElementById('lineacd').style.display = 'none';
                       document.getElementById('valor').style.display = 'none';
                       document.getElementById('modali').style.display = 'none';
                       document.getElementById('frec').style.display = 'none';
                       document.getElementById('carga').style.display = 'none';
                       document.getElementById('hora').style.display = 'none';
                     }
                      else {
                       document.getElementById('telef').style.display = 'none';
                       document.getElementById('fecf').style.display = 'none';
                       document.getElementById('dur').style.display = 'block';
                       document.getElementById('tiem').style.display = 'block';
                       document.getElementById('fec').style.display = 'block';
                       document.getElementById('lineacd').style.display = 'none';
                       document.getElementById('valor').style.display = 'none';
                       document.getElementById('modali').style.display = 'none';
                       document.getElementById('frec').style.display = 'none';
                       document.getElementById('carga').style.display = 'none';
                       document.getElementById('hora').style.display = 'none';
                     }
								 });
						 });
				});
		 });
     </script>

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

     <script language="javascript">
        var cuenta=0;
        var car = $("#cargos").val();
        function enviado() {
          if (cuenta == 0 && car <> '')
            {
              cuenta++;
              return true;
            }
          else
              {
                alert("La solictud esta en proceso, por favor espere un momento ...");
                return false;
              }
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
                                        <form class="form-inline" method="POST">
                                            <label>Buscar código </label><br>
                                            <input type="text" class="form-control " name="filtro"  placeholder="Buscar por Código" value="<?php if(isset($row['codigo'])){echo $row['codigo'];} ?>" required>
                                            <button type="submit" class="btn btn-primary btn-sm"  title="Buscar Usuario"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></button>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label>Documento </label><br>
                                        <input type="number" name="documento" class="form-control form-control-sm" value="<?php if(isset($row['cedula'])){echo $row['cedula'];}  ?>" readonly required>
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
                              
                                  <div class="col-sm-9" id="carga">
																			<div class="form-group" >
																				<label>Subir evidencia <font color="#FC9D14">(Cargar un solo archivo en pdf con todas las evidencias)</font></label>
																				<input type="file" name="imagen" id="imagen" class="form-control form-control-sm"  multiple>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="hora">
																			<div class="form-group" >
																				<label>Hora</label>
																				<input type="time" name="horab" id="horab" class="form-control form-control-sm form-range">
																			</div>
																	</div>


															</div>

                              <br>
                              <div class="row">
                                   <div class="col-sm-10">
                                     <div class="form-group">
                                         <label>Observación</label>
                                         <textarea class="form-control  text-uppercase" name="observacion"
                                           id="observacion" style="width: 100%"></textarea>
                                     </div>
                                   </div>
                               </div>


                            </div>
                        </div>

                        <div class="wizard-footer">

                            	<div class="pull-right" >
                                    <div id="pcaptch"></div>

                                    <input type='button' class='btn btn-next btn-fill btn-warning btn-wd btn-sm' name='next' value='Siguiente' />
                                    <input type='submit' class='btn btn-finish btn-fill btn-warning btn-wd btn-sm' id="finish" name='finish' value='Guardar' style='display:none' onclick="disableSubmitButton();">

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
