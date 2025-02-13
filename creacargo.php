<?php

date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];


 if (!isset($rol)) {
 header("Location: login.php");
 }



    $result = $conexion ->query("SELECT idj,descripcion as direccion
                                   FROM jeranquia
                                  WHERE TIPO = 1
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
               $.post("gerenciadd.php", { idj: idj }, function(data){
                   $("#gerencia").html(data);
               });
           });
      });
   });

   $(document).ready(function(){
       $("#gerencia").on('change', function () {
           $("#gerencia option:selected").each(function () {
               idj=$(this).val();
               $.post("jefaturadd.php", { idj: idj }, function(data){
                   $("#jefatura").html(data);
               });
           });
      });
   });

   $(document).ready(function(){
       $("#jefatura").on('change', function () {
           $("#jefatura option:selected").each(function () {
               idj=$(this).val();
               $.post("coordinacionad.php", { idj: idj }, function(data){
                   $("#coordinacion").html(data);
               });
           });
      });
   });

   $(document).ready(function(){
       $("#coordinacion").on('change', function () {
           $("#coordinacion option:selected").each(function () {
               idj=$(this).val();
               $.post("cargosad.php", { idj: idj }, function(data){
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
	<div class="container">
		<div class="content">
			<h2>Crear cargos</h2>
			<hr />



<?php


      if(isset($_POST['save']))
      {
        $direccion = mysqli_real_escape_string($conexion,(strip_tags($_POST["direccion"],ENT_QUOTES)));//Escanpando caracteres
        $gerencia = mysqli_real_escape_string($conexion,(strip_tags($_POST["gerencia"],ENT_QUOTES)));//Escanpando caracteres
        $jefatura = mysqli_real_escape_string($conexion,(strip_tags($_POST["jefatura"],ENT_QUOTES)));//Escanpando caracteres
        $coordinacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["coordinacion"],ENT_QUOTES)));//Escanpando caracteres
        $cargo = mysqli_real_escape_string($conexion,(strip_tags($_POST["cargo"],ENT_QUOTES)));//Escanpando caracteres

        if ($coordinacion <> "") {
          $act = "INSERT INTO jeranquia VALUES (NULL, '$cargo', '5', $coordinacion);";
        }
        else if ($jefatura <> "") {
          $act = "INSERT INTO jeranquia VALUES (NULL, '$cargo', '5', $jefatura);";
        }else if ($gerencia <> ""){
         $act = "UPDATE jeranquia SET referencia = $gerencia WHERE idj = $gerencia";
        }
        else if ($direccion <> ""){
          $act = "INSERT INTO jeranquia VALUES (NULL, '$cargo', '5', $direccion);";
        }
      

          if (!$results = $conexion ->query($act))

           {
                     echo ('error proc: (' . $conexion->errno . ') ' . $conexion->error);

           }
           else
           {
                  echo ('<div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Registro creado correctamente ..</div>');

                 ?>

                  <script>window.close();</script>

                 <?php


           }
			    

      }

?>
<form class="form-horizontal" action="" method="POST">

  <div class="row">
      <div class="col-sm-12">
          <div class="form-group">
             <label class="col-sm-1 control-label">Direccion</label>
             <div class="col-sm-5">
             <select class="form-control" name="direccion" id="direccion" required>
                  <option value="<?php echo $row2['idj']; ?>"><?php if (isset($row2['direccion'])) {echo $row2['direccion'];} ?></option>
                  <?php while($row = $result->fetch_assoc()){ ?>
                  <option value="<?php echo $row ['idj']; ?>"><?php echo $row ['direccion']; ?></option>
                <?php } ?>
                </select>
             </div>

             <label class="col-sm-1 control-label">Gerencia</label>
              <div class="col-sm-5">
                <select class="form-control" name="gerencia" id="gerencia" >
                  <option value="<?php echo $row2['idj']; ?>"><?php echo $row2['gerencia']; ?></option>
                </select>
              </div>

          </div>
       </div>
   </div>

  <div class="row">
      <div class="col-sm-12">
          <div class="form-group">
            <label class="col-sm-1 control-label">Jefatura</label>
            <div class="col-sm-5">
            <select class="form-control" name="jefatura" id="jefatura" >
                 <option value="<?php echo $row2['idj']; ?>"><?php if (isset($row2['jefatura'])) {echo $row2['jefatura'];} ?></option>
               </select>
            </div>

            <label class="col-sm-1 control-label">Coordinación</label>
            <div class="col-sm-5">
            <select class="form-control" name="coordinacion" id="coordinacion" >
                <option value="<?php echo $row2['coordinacion']; ?>"><?php if (isset($row2['coordinacion'])) {echo $row2['coordinacion'];} ?></option>
              </select>
            </div>

          </div>
      </div>
   </div>

  <div class="row">
      <div class="col-sm-12 col-sm-offset-0">
          <div class="form-group">
            <label class="col-sm-1 control-label">Cargo</label>
            <div class="col-sm-5">
              <input type="text" class="form-control"  id="cargo" name="cargo" required>
            </div>
          </div>
      </div>
  </div>

  <div class="form-group col text-center">
    <label class="col-sm-3 control-label">&nbsp;</label>
    <div class="col-sm-6">
      <input type="submit" name="save" class="btn btn-sm btn-primary" value="Guardar">
      <a href="registroefr.php" class="btn btn-sm btn-danger">Volver</a>
    </div>
  </div>


</div>
</div>
</form>
</div>
</div>
