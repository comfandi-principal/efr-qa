<?php
session_start();

$cod = $_SESSION['cod'];

/*  $asesor = $_SESSION['asesor'];
  $rol = $_SESSION['rol'];

  if (isset($asesor)) {
   include ('conecta.php');
 } else {
     header("Location: login.php");
 } */
?>
<!DOCTYPE html>
<html lang="es">
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Datos de Interesado</title>

	<!-- Bootstrap -->
	<link href="assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="assets/css/bootstrap-datepicker.css" rel="stylesheet">
	<link href="assets/css/navbar-top-fixed.css" rel="stylesheet">
	<style>
		.content {
			margin-top: 80px;
		}
	</style>


</head>
<body>
	<nav class="navbar navbar-default navbar-fixed-top">
		<?php include("nav.php");?>
	</nav>
	<div class="container">
		<div class="content">
			<h2>Novedades Solicitud</h2>
			<hr />

			<?php

      include ('conecta.php');
      $sol = mysqli_real_escape_string($conexion,(strip_tags($_POST["solicitud"],ENT_QUOTES)));

			//$nik = mysqli_real_escape_string($conexion,(strip_tags($_GET["nik"],ENT_QUOTES)));
			$result = $conexion ->query("SELECT codigo,cedula,nombres,cargo,direccion,gerencia,jafatura,coordinacion,regional
                                     FROM colaboradores
                                    WHERE codigo = '$cod'");

      $row = $result->fetch_assoc();

      $result1 = $conexion ->query("SELECT b.beneficio grupo,b1.beneficio,fecha,duracion,
                                          CASE when unidadmedida = 'H' then 'Horas'
                                               when unidadmedida = 'D' then 'Días'
                                               when unidadmedida = 'M' then 'Meses' end unidadmedida,
                                          observacion,date_format(fechasolicitud, '%d-%m-%Y') fechasolicitud,
                                          CASE when estado = 'P' then 'Pendiente' when estado = 'A' then 'Aprobado' end estado,s.ids
                                     FROM solicitud s
                                    INNER JOIN beneficios b ON s.grupo = b.idb
                                    INNER JOIN beneficios b1 ON s.beneficio = b1.idb
                                    WHERE s.ids = '$sol'
                                    ORDER BY s.grupo,ids DESC");

      /* $row_cnt = $result->num_rows;



       $result1 = $conexion ->query("SELECT so.idsolicitud,so.idobservacion,so.observacion,so.terminada,so.fecha,i.idcliente
                                      FROM interesado i
                                      JOIN condiciones c ON i.IDCLIENTE = c.IDCLIENTE
                                      JOIN solicitudvi s ON i.IDCLIENTE = s.idcliente
                                      JOIN proyectos p ON s.idproyecto = p.idproy
                                      LEFT JOIN solitudobservacion so ON s.idsolicitud = so.idsolicitud
                                     WHERE i.IDCLIENTE = '$nik'");

      if($row_cnt == 0){
				header("Location: seguimiento.php");
			}else{
				$row = $result->fetch_assoc();
        $nik1 = $row['idsolicitud'];
			}
			if(isset($_POST['save'])){

        		header("Location: addnovedad.php?nik=$nik&nik1=$nik1");

        }


			if(isset($_GET['pesan']) == 'sukses'){
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Los datos han sido guardados con éxito.</div>';
			}*/


			?>
			<form class="form-horizontal" action="" method="post">

        <div class="row">
            <div class="col-sm-12 col-sm-offset-1">
              <div class="form-group">
      					<label class="col-sm-2 control-label">Nombres</label>
      					<div class="col-sm-6">
      						<input type="text" name="codigo" value="<?php echo $row ['nombres']; ?>" class="form-control" readonly>
      					</div>
      				</div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12 col-sm-offset-1">
                <div class="form-group">
  					       <label class="col-sm-2 control-label">Documento</label>
  					       <div class="col-sm-2">
  						       <input type="text" name="documento" value="<?php echo $row ['cedula']; ?>" class="form-control" readonly>
  					       </div>

                   <label class="col-sm-1 control-label">Código</label>
                    <div class="col-sm-3">
                      <input type="text" name="nombres" value="<?php echo $row ['codigo']; ?>" class="form-control" readonly>
                    </div>
				        </div>

            </div>
        </div>

        <div class="row">
            <div class="col-sm-12 col-sm-offset-1">
                <div class="form-group">
					        <label class="col-sm-2 control-label">Cargo</label>
  					      <div class="col-sm-6">
  						      <input type="text" name="correo" value="<?php echo $row ['cargo']; ?>" class="form-control" readonly>
  					      </div>
                </div>
            </div>
         </div>

         <div class="row">
             <div class="col-sm-12 col-sm-offset-1">
               <div class="form-group">
				         <label class="col-sm-2 control-label">Dirección</label>
					         <div class="col-sm-6">
						        <input type="text" name="celular" value="<?php echo $row ['direccion']; ?>" class="form-control" readonly>
					         </div>
				        </div>
            </div>
        </div>

      <!-- novedades  -->

      <div class="form-group">
        <label class="col-sm-3 control-label">&nbsp;</label>
        <div class="col-sm-6">
          <input type="submit" name="save" class="btn btn-sm btn-primary" value="Add Novedad">
          <a href="seguimiento.php" class="btn btn-sm btn-danger">Volver</a>
        </div>
      </div>

      <!-- --------   -->




                      <td>
                        <a href="borragestion.php?aksi=<?php echo $row1['idsolicitud']; ?>&nik=<?php echo $row1['idobservacion']; ?>&nik1=<?php echo $row1['idcliente']; ?>" title="Eliminar" onclick="return confirm(\'Esta seguro de borrar los datos '.$row['nombres'].'?\')" class="btn btn-danger btn-sm"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a>
                      </td>



			</form>
		</div>
	</div>

  <!-- MODAL  -->

  <div class="modal fade" id="modalcrud" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="staticBackdropLabel">Registrar Gestión</h5>

        </div>
        <form id="formpersona">
          <div class="modal-body">
            <div class="form-group">
              <label for="id" class="col-form-label">ID</label>
              <input type="text" class="form-control" id="id" disabled>
            </div>
            <div class="form-group">
              <label for="observacion" class="col-form-label">OBSERVACION</label>
              <textarea class="form-control" id="observacion"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" id="btnCerrar" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" id="btnGuardar" class="btn btn-primary">Guardar</button>
          </div>

            <!--<?php if (isset($SESSION['message'])) {?>-->
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <!--<?php $SESSION['message'] ?> -->
                <strong>Holy guacamole!</strong> You should check in on some of those fields below.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <!--<?php } ?> -->


        </form>
      </div>
    </div>
  </div>

  <!--  FIN MODAL  -->

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/js/bootstrap-datepicker.js"></script>
	<script>
	$('.date').datepicker({
		format: 'dd-mm-yyyy',
	})
	</script>
</body>
</html>
