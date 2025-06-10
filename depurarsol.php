<?php
error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];
 $cod = $_SESSION['cod'];

 

 if (!isset($rol)) {
	header("Location: login.php");
 }


 if(isset($_POST['codigo']))
 {
  if ($codigo = filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_STRING)) {
      $codigo = mysqli_real_escape_string($conexion, $codigo);
    }
  

    $cons = "SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,s.fecha,duracion,
                    CASE when unidadmedida = 'H' then 'Horas'
                        when unidadmedida = 'D' then 'Días'
                        when unidadmedida = 'M' then 'Meses' end unidadmedida,
                    observacion,SUBSTRING(fechasolicitud,1,10) fechasolicitud,
                    CASE when s.estado = 'P' then 'Pendiente'
                        when s.estado = 'A' then 'Aprobado'
                        when s.estado = 'R' then 'Rechazado' end estado,s.ids,s.codigo,telefono,c.nombres
                FROM solicitud s
                INNER JOIN beneficios b ON s.grupo = b.idb
                INNER JOIN beneficios b1 ON s.beneficio = b1.idb
                INNER JOIN colaboradores c ON s.codigo = c.codigo
                WHERE s.codigo = '$codigo'
                ORDER BY s.grupo,ids DESC";

    $result =  $conexion ->query($cons);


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
  <?php  include('nav.php');  ?>
</nav>


<div class="container">
	<div class="content">
    <h2>Listado de beneficios</h2>

    <form class="form-inline" method="POST">
      <div class="row row-cols-sm-0 row-cols-md-6 g-3  shadow-lg p-3 mb-3 bg-white rounded">
          <div class="col-sm-2 col-sm-offset-1">
			      <div class="form-group">
                <input type="text" name="codigo" id="codigo" class="form-control form-control-sm" 
                  value="<?php if(isset($codigo)) {echo $codigo;} ?>" placeholder="Código" onchange="form.submit()">
			      </div>
          </div>
      </div>
	</form>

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
          <thead>
          <tbody>
             <?php 

              if(isset($_POST['codigo']))
              {
             
                while($row = $result->fetch_assoc()){ $ids = $row['ids']; ?>
                <tr>
                    <th scope="row"><?php echo $ids; ?></th>
                    <td><?php echo $row['grupo']; ?></td>
                    <td><?php echo $row['beneficio']; ?></td>
                    <td><?php echo $row['nombres']; ?></td>
                    <td><?php echo $row['fechasolicitud']; ?></td>
                    <td><?php echo $row['estado']; ?></td>
                    <td>
                        <div class="col-xs-1">
                            <form id="aprobar">
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary btn-xs"  onclick="modal1(this.id)" id="<?php echo $ids; ?>" title="Eliminar Solicitud">
                                    <span class="glyphicon glyphicon-trash" aria-hidden="true">
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-xs-2">
  							                        <form action="veregistroefr.php" method="POST" target="_blank">
                                                        <div class="form-group">
                                                           <input type="hidden" name="sol" value="<?php echo $ids; ?>">
														                               <input type="hidden" name="cedula" value="<?php echo $codigo; ?>">
                                                           <button type="submit" class="btn btn-link btn-xs" title="Ver solicitud"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>
                                                        </div>
                                                    </form>
												</div>
                    </td>
                            

                </tr>
                <?php } 
              }?>
          </tbody>
	    </table>
	</div>
</div>

												


<!-- The Modal Aprobar -->
<div class="modal" id="myModal1">
    <div class="modal-dialog">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <div class="container">
                 <div class="row justify-content-center">
                     <h4 class="modal-title">Esta segur@ de eliminar la solicitud?<noscript></noscript></h4>
                     <button type="button" class="close" data-dismiss="modal">&times;</button>
                 </div>
            </div>
        </div>

        <!-- Modal body -->
        <div class="modal-body">

			</div>
				<form class="" action="elimsolefr.php" method="POST">
			<div class="modal-body">
      </div>


        <!-- Modal footer -->
				<div class="row justify-content-center">
					<div class="col-sm-1 col-sm-offset-1">
				    <div class="form-group">

				  <input type="hidden" id="ids" name="ids">
				  <button type="submit" class="btn btn-primary"  title="Eliminar Solicitud">Eliminar</button>                 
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
	    function modal1(e) {
	      var ModalEdit1 = new bootstrap.Modal(myModal1, {}).show();
		  document.getElementById("ids").value = e;
	    }

	</script> 
	

    <script>
	  function cerrarmodal1(){
		$('#myModal1').modal('hide');
	  }
	</script>

</body>
</html>
