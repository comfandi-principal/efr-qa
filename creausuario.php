<?php

date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];

 if (!isset($rol)) {
 header("Location: login.php");
 }

    $result = $conexion ->query("SELECT distinct(direccion) direccion
                                   FROM colaboradores
                                  ORDER BY  direccion asc");
?>

<!DOCTYPE html>
<html lang="es">
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Somos EFR</title>

	<!-- Bootstrap -->
	<link href="assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="assets/css/bootstrap-datepicker.css" rel="stylesheet">
	<link href="assets/css/navbar-top-fixed.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="assets/img/logoefr.png">

  <script languaje="javascript" src="assets/js/jquery-3.6.0.min.js"></script>

  <script language="javascript">
   $(document).ready(function(){
       $("#direccion").on('change', function () {
           $("#direccion option:selected").each(function () {
               idj=$(this).val();
               $.post("gerencia.php", { idj: idj }, function(data){
                   $("#gerencia").html(data);
               });
           });
      });
   });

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
       $("#direccion").on('change', function () {
           $("#direccion option:selected").each(function () {
               idj=$(this).val();
               $.post("cargoscrea.php", { idj: idj }, function(data){
                   $("#cargos").html(data);
               });
           });
      });
   });
   </script>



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
			<h2>Crear usuario efr</h2>
			<hr />

<?php
      error_reporting(0);

      if(isset($_POST['save']))
      {
        $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));//Escanpando caracteres
 	      $documento = mysqli_real_escape_string($conexion,(strip_tags($_POST["documento"],ENT_QUOTES)));//Escanpando caracteres
        $nombres = mysqli_real_escape_string($conexion,(strip_tags($_POST["nombres"],ENT_QUOTES)));//Escanpando caracteres
        /*$direccion = mysqli_real_escape_string($conexion,(strip_tags($_POST["direccion"],ENT_QUOTES)));//Escanpando caracteres
        if (isset($_POST["gerencia"])) {
          $gerencia = mysqli_real_escape_string($conexion,(strip_tags($_POST["gerencia"],ENT_QUOTES)));//Escanpando caracteres
        }
        if (isset($_POST["jefatura"])) {
          $jefatura = mysqli_real_escape_string($conexion,(strip_tags($_POST["jefatura"],ENT_QUOTES)));//Escanpando caracteres
        }
        if (isset($_POST["coordinacion"])) {
          $coordinacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["coordinacion"],ENT_QUOTES)));//Escanpando caracteres
        }
   
        //$cargos = mysqli_real_escape_string($conexion,(strip_tags($_POST["cargos"],ENT_QUOTES)));//Escanpando caracteres
        $clave = mysqli_real_escape_string($conexion,(strip_tags($_POST["clave"],ENT_QUOTES)));//Escanpando caracteres*/
        $clave = md5('NA');
       
         $cons = "CALL GHINSCOL('$codigo','$documento','$nombres','NA','NA','NA','NA','NA','$clave')";

           if (!$result1 = $conexion->query($cons))

           {
                     echo ('error proc: (' . $conexion->errno . ') ' . $conexion->error);

           }
           else
           {
               $row1 = $result1->fetch_assoc();
               $res = $row1['R1'];
              if ($res == 1) {
                  echo ('<div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Usuario creado correctamente ..</div>');
               }elseif ($res == 0) {
                echo ('<div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Error con la creación del usuario por favor informe a TI</div>');
              }
               else {
                 echo ('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Ya existe un usuario creado con ese código.</div>');
               }
			     }

      }

?>
<form class="form-horizontal" action="" method="POST">

  <div class="row">
      <div class="col-sm-12">
          <div class="form-group">
            <label class="col-sm-1 control-label">Código</label>
            <div class="col-sm-3">
              <input type="text" name="codigo"  class="form-control" required>
            </div>

             <label class="col-sm-1 control-label">Cédula</label>
             <div class="col-sm-3">
               <input type="text" name="documento"  class="form-control" required>
             </div>

             <label class="col-sm-1 control-label">Nombres</label>
              <div class="col-sm-3">
                <input style="text-transform:lowercase;" type="text" name="nombres"  class="form-control" required>
              </div>
      </div>
  </div>
</div>

 <!-- <div class="row">
      <div class="col-sm-12">
          <div class="form-group">
            <label class="col-sm-1 control-label">Dirección</label>
            <div class="col-sm-3">
            <select class="form-control" name="direccion" id="direccion" required>
              <option value="">Seleccione dirección</option>
              <?php //while($row = $result->fetch_assoc()){ ?>
              <option value="<?php //echo $row ['direccion']; ?>"><?php //echo $row ['direccion']; ?></option>
            <?php //} ?>
            </select>
            </div>

            <label class="col-sm-1 control-label">Gerencia</label>
            <div class="col-sm-3">
              <select class="form-control" name="gerencia" id="gerencia" >
              </select>
            </div>

            <label class="col-sm-1 control-label">Jefatura</label>
             <div class="col-sm-3">
               <select class="form-control" name="jefatura" id="jefatura" >
               </select>
             </div>

          </div>
      </div>
  </div>

  <div class="row">
      <div class="col-sm-12 col-sm-offset-0">
          <div class="form-group">
            <label class="col-sm-1 control-label">Coordinación</label>
           <div class="col-sm-3">
             <select class="form-control" name="coordinacion" id="coordinacion" >
             </select>
           </div>

            <label class="col-sm-1 control-label">Cargo</label>
           <div class="col-sm-3">
             <select class="form-control" name="cargos" id="cargos" required>
             </select>
           </div> 

            
          </div>
      </div>
  </div>  -->

  <div class="form-group">
    <label class="col-sm-3 control-label">&nbsp;</label>
    <div class="col-sm-6">
      <input type="submit" name="save" class="btn btn-sm btn-primary" value="Guardar">
      <a href="registroefr.php" class="btn btn-sm btn-danger">Volver</a>
    </div>
  </div>

</div>
</div>
</form>
