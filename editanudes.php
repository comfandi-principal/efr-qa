<?php

session_start();

error_reporting(0);

$asesor = $_SESSION['colaborador'];
$rol = $_SESSION['rol'];


if (isset($asesor)) {

     include ('conecta.php');

     if ($_POST['filter'] <> '') {
      $filter = mysqli_real_escape_string($conexion,(strip_tags($_POST["filter"],ENT_QUOTES)));  
    }else {
      $filter = '%';
    }
    
    if ($_POST['filter1'] <> '') {
      $filter1 = mysqli_real_escape_string($conexion,(strip_tags($_POST["filter1"],ENT_QUOTES)));  
    }else {
      $filter1 = '%';
    }    

    if ($_POST['filter2'] <> '') {
      $filter2 = mysqli_real_escape_string($conexion,(strip_tags($_POST["filter2"],ENT_QUOTES)));  
    }else {
      $filter2 = '%';
    }    

     $result1 = $conexion ->query("SELECT DISTINCT(idv) idv,concat(placa,' ',tipo) vehiculo
                                     FROM vehiculos v
                                    INNER JOIN despachos d ON v.idv = d.idvehiculo
                                    INNER JOIN tipovehiculo tv ON v.tipov = tv.idtv
                                    ORDER BY vehiculo ASC");

     $result5 = $conexion ->query("SELECT idv,concat(placa,' ',tipo) vehiculo
                                     FROM vehiculos v
                                     INNER JOIN despachos d ON v.idv = d.idvehiculo
                                     INNER JOIN tipovehiculo tv ON v.tipov = tv.idtv
                                    WHERE idv like '$filter'");  
     
     $row5 = $result5->fetch_assoc();

      $result4 = $conexion ->query("SELECT DISTINCT(ida) ida,concat(codigo,' ',detalle) as almacen
                                      FROM almacen a
                                     INNER JOIN despachos d ON a.ida = d.origen AND d.idvehiculo like '$filter'
                                     ORDER BY 2 ASC");


      $result6 = $conexion ->query("SELECT DISTINCT(substring(horasalida,1,10)) fecha
                                      FROM despachos d
                                     WHERE idvehiculo like '$filter'
                                     ORDER BY 1 ASC");


      

      
      

} else {
    header("Location: login.php");
}

$result3 = $conexion ->query("SELECT idc,nombres
                                FROM colaborador
                               WHERE rol = '5'
                               ORDER BY 2 ASC");




?>
<!DOCTYPE html>
<html lang="es">
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>despacho</title>

	<!-- Bootstrap -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="assets/img/logo.png">
  <link href="assets/css/sticky-footer-navbar.css" rel="stylesheet">


  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>


  <link href="assets/css/style_nav.css" rel="stylesheet">

  <!--<script src="assets/js/jquery-3.6.0.min.js"></script>  -->
  <script src="assets/js/bootstrap.min.js"></script>


	<style>
		.content {
			margin-top: 80px;
		}
	</style>

  <?php
     date_default_timezone_set("America/Lima");
     $fechaactual = date('d-m-Y h:i:s A', time());

  ?>

</head>
<body>
	<nav class="navbar navbar-default navbar-fixed-top">
		<?php include('menu.php');
    ?>
	</nav>
	<div class="container">
		<div class="content">
      <h2>Ordenes de despacho</h2>

      <form class="form-inline" method="POST">

      <div class="row">
        <div class="col-sm-3 col-sm-offset-0">
          <div class="form-group">
              <select name="filter" class="form-control form-control-sm" onchange="form.submit()">
                  <option value="<?php echo $row5['idv']; ?>"><?php echo $row5['vehiculo']; ?></option>
                  <?php while($row1 = $result1->fetch_assoc()) { ?>
                    <option value="<?php echo $row1['idv']; ?>" <?php if($filter == 'Tetap'){ echo 'selected'; } ?>><?php echo $row1['vehiculo']; ?></option>
                  <?php } ?>
              </select>
            </div>
        </div>
          
        <div class="col-sm-3 col-sm-offset-0">
            <div class="form-group">
                <select class="form-control form-control-sm" name="filter1" onchange="form.submit()">
                  <option value="">Seleccione bodega origen</option>
                  <option value="%">Ver todo</option>
                  <?php while($row4 = $result4->fetch_assoc()){ ?>
                  <option value="<?php echo $row4 ['ida']; ?>"><?php echo $row4 ['almacen']; ?></option>
                  <?php } ?>
                </select>
            </div>
        </div>

        <div class="col-sm-3 col-sm-offset-0">
            <div class="form-group">
                <select class="form-control form-control-sm" name="filter2" onchange="form.submit()">
                  <option value="">Seleccione fecha</option>
                  <option value="%">Ver todo</option>
                  <?php while($row6 = $result6->fetch_assoc()){ ?>
                  <option value="<?php echo $row6 ['fecha']; ?>"><?php echo $row6 ['fecha']; ?></option>
                  <?php } ?>
                </select>
            </div>
        </div>


        </div>
      </div>
      
			</form>
      <!-- generar export -->

      <!--  Fin generar export   -->
      <br />

      <div class="table-responsive">
  			<table class="table table-striped table-bordered table-condensed">
  				<tr>
            <th class="text-center">Placa</th>
  					<th class="text-center">Origen</th>
  					<th class="text-center">Destino</th>
            <th class="text-center">Albaran</th>
            <th class="text-center">Orden</th>
  					<th class="text-center">Ruta</th>
  					<th class="text-center">Fecha Salida</th>
            <th class="text-center">Estado</th>
            <th class="text-center">Motivo Anula</th>
            <th colspan="2" class="text-center">Acciones</th>


  				</tr>

          <tbody>

            <?php if($filter > 1){

            

              $result = $conexion ->query("SELECT idd,v.placa,concat(a.codigo,' ',a.detalle) origen,concat(a1.cencosap,' ',a1.nomcenco,' ',a1.descripcion) destino,
                                                  albaran,orden,r.ruta,REPLACE(horasalida,'T',' ') salida,
                                                  CASE WHEN d.estado = 'I' THEN 'Anulado' END AS estado,motivo
                                             FROM despachos d
                                            INNER JOIN vehiculos v ON d.idvehiculo = v.idv
                                            INNER JOIN almacen a ON d.origen = a.ida
                                            INNER JOIN almacendespacho a1 ON d.destino = a1.idad
                                            INNER JOIN rutas r ON d.ruta = r.idr
                                            WHERE idv = '$filter'
                                              AND a.ida like '$filter1'
                                              AND SUBSTRING(d.horasalida,1,10) LIKE '$filter2'");

             }
             
               ?>

              <?php   while($row = $result->fetch_assoc()){
                $records[] = $row;

                $estado = $row['estado'];
              ?>
              <tr>
                  <td class="text-right" style="font-size:75%;"><?php echo $row['placa']; ?></td>
                  <td class="text-right" style="font-size:75%;"><?php echo $row['origen']; ?></td>
                  <td style="font-size:75%;"><?php echo $row['destino']; ?></td>
                  <td class="text-right" style="font-size:75%;"><?php echo $row['albaran']; ?></td>
                  <td style="font-size:75%;"><?php echo $row['orden']; ?></td>
                  <td style="font-size:75%;"><?php echo $row['ruta']; ?></td>
                  <td style="font-size:75%;"><?php echo $row['salida']; ?></td>
                  <td style="font-size:75%;"><?php echo $estado; ?></td>
                  <td style="font-size:75%;"><?php echo $row['motivo']; ?></td>
                  <td style="font-size:75%;">
                    <?php if($estado == '') { ?>
                      <div class="row">
                         <div class="col-sm-1 col-sm-offset-0">
                           <form id="rechazar">
                              <div class="form-group">
                                <button type="button" class="btn btn-info btn-sm"  onclick="modal(this.id)" id="<?php echo $row['idd'] ?>" title="Calificar">
                                  Anular
                                </button>
                              </div>
                            </form>
                          </div>
                      </div>
                      <?php }?>
                  </td>
                  <td style="font-size:75%;">
                      <div class="row">    
                            <div class="col-sm-1 col-sm-offset-0">
                               <form action="editdespacho.php" method="POST" target="_blank">
                                  <div class="form-group">
                                    <input type="hidden" name="idd" value="<?php echo $row['idd']; ?>">
                                    <button type="submit" class="btn btn-primary btn-sm" title="Editar">Editar</button>
                                  </div>
                                </form>
                              </div>
                          </div>
                  </td>
                </tr>
                <?php } ?>
          </tbody>
        </table>

      </div>
   </div>

   <!-- The Modal -->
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

   <div class="modal" id="myModal">
     <div class="modal-dialog">
       <div class="modal-content">

         <!-- Modal Header -->
         <div class="modal-header">
           <h4 class="modal-title">Registrar motivo de anulación</h4>
           <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>

         <!-- Modal body -->
         <div class="modal-body">

      </div>
        <form class="" action="anular.php" method="POST">
      <div class="modal-body">
        <div class="row">
           <div class="col-sm-12 col-sm-offset-1">
              <div class="form-outline">
                 <label class="form-label" for="observacion">Observación</label>
                 <textarea class="form-control" id="observacion" name="observacion" rows="4" cols="80" minlength="10" required></textarea>              
              </div>
           </div>
        </div>
        
       </div>
       <br>


         <!-- Modal footer -->
        <div class="row justify-content-center">
          <div class="col-sm-1 col-sm-offset-1">
            <div class="form-group">
                  <input type="hidden" id="ids" name="id">
                  <button type="submit" class="btn btn-primary btn-sm"  title="Guardar">Guardar</button>
            </div>
          </div>
       </div>
      </div>

     </form>
     </div>
   </div>
 </div>

  <!--  Fin modal  -->

  <script>
	    function modal(e) {
	      var ModalEdit = new bootstrap.Modal(myModal, {}).show();
				document.getElementById("ids").value = e;
	    }

	  </script>

		<script>
			function cerrarmodal(){
			alert("si");
			$('#miModal').modal('hide');
			}
		</script>

  </div><center>
  <p>GOCS &copy; Santiago de Cali - Valle del Cauca <?php echo $fechaactual;?></p
  </center>
 

  </body>
  </html>
