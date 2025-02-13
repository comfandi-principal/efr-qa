<?php
  
date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");

 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];


 if (!isset($rol)) {
 header("Location: login.php");
 }


 $resultdir = $conexion ->query("SELECT idj, descripcion as direccion
                                   FROM jeranquia
                                  WHERE tipo = 1 
                                  ORDER BY  descripcion asc");

$resultjf = $conexion ->query("SELECT DISTINCT(c.jefe) idjf ,CONCAT(c1.codigo,' - ',c1.nombres) as jefe
                                 FROM colaboradores c
                                INNER JOIN colaboradores c1 ON c.jefe = c1.codigo
                                ORDER BY  jefe asc");

$resultcg = $conexion ->query("SELECT j.idj,concat(j.descripcion,' - ', j1.descripcion) AS cargo
                                 FROM jeranquia j
                                INNER JOIN jeranquia j1 ON j.referencia = j1.idj
                                WHERE j.tipo = 5
                                ORDER BY  j.descripcion asc");


if (isset($_POST['guardar'])) {

    $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
    $cedula = mysqli_real_escape_string($conexion,(strip_tags($_POST["documento"],ENT_QUOTES)));
    $nombres = mysqli_real_escape_string($conexion,(strip_tags($_POST["nombres"],ENT_QUOTES)));
    $direccion = mysqli_real_escape_string($conexion,(strip_tags($_POST["direccion"],ENT_QUOTES)));
    $gerencia = mysqli_real_escape_string($conexion,(strip_tags($_POST["gerencia"],ENT_QUOTES)));
    $jefatura = mysqli_real_escape_string($conexion,(strip_tags($_POST["jefatura"],ENT_QUOTES)));
    $coordinacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["coordinacion"],ENT_QUOTES)));
    $cargo = mysqli_real_escape_string($conexion,(strip_tags($_POST["cargo"],ENT_QUOTES)));
    $aprobador = mysqli_real_escape_string($conexion,(strip_tags($_POST["aprobador"],ENT_QUOTES)));
    $admin = mysqli_real_escape_string($conexion,(strip_tags($_POST["adminefr"],ENT_QUOTES)));
    $aprob = mysqli_real_escape_string($conexion,(strip_tags($_POST["aprob"],ENT_QUOTES)));
   
    if ($aprob == '')
    {
         $aprob = 1;
    }
    
    echo $cons = "CALL GHINSCOL('$codigo','$cedula','$nombres','$cargo','$direccion','$gerencia',
                              '$jefatura','$coordinacion','$admin','$aprob','$aprobador')";

         if (!$result1 = $conexion->query($cons))

         {
                   echo ('error proc: (' . $conexion->errno . ') ' . $conexion->error);

         }
                 

             header('location: editarusuario.php?filter='.$codigo);


         


}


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

   </script>



</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
    <?php   include('nav.php');  ?>
</nav>

    

<div class="container">
	<div class="content">
			<h2>Crear usuarios efr</h2>
			<hr />

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">

        <div class="row">

            <div class="col-sm-2">
                <div class="form-group">
                    <label for="codigo" class="col-sm-1 control-label">Código</label>
                        <input type="text" class="form-control form-control-sm" id="codigo" name="codigo" required>
                </div>
            </div>

            <div class="col-sm-2">
                <div class="form-group">
                    <label for="documento" class="col-sm-1 control-label">Cédula</label>
                        <input type="text" class="form-control form-control-sm" id="documento" name="documento" required>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="form-group">
                    <label for="nombres" class="col-sm-1 control-label">Nombres</label>
                        <input type="text" class="form-control form-control-sm" id="nombres" name="nombres" style="text-transform:capitalize;" class="form-control" required>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="form-group">
                    <label for="direccion" class="col-sm-1 control-label">Dirección</label>
                    <select class="form-control" name="direccion" id="direccion" >
                        <option value="">Seleccione la dirección</option>
                         <?php while($row = $resultdir->fetch_assoc()){ ?>
                         <option value="<?php echo $row ['idj']; ?>"><?php echo $row ['direccion']; ?></option>
                         <?php } ?>
                    </select>           
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-sm-4">
                <div class="form-group">
                    <label for="gerencia" class="col-sm-1 control-label">Gerencia</label>
                    <select class="form-control" name="gerencia" id="gerencia"></select>                
                </div>
            </div>


            <div class="col-sm-4">
                <div class="form-group">
                    <label for="jefatura" class="col-sm-1 control-label">Jefatura</label>
                    <select class="form-control" name="jefatura" id="jefatura"></select>                
                </div>
            </div>

            <div class="col-sm-4">
                <div class="form-group">
                    <label for="coordinacion" class="col-sm-1 control-label">Coordinación</label>
                    <select class="form-control" name="coordinacion" id="coordinacion"></select>                
                </div>
            </div>

        </div>

        <div class="row">

        <div class="col-sm-6">
                <div class="form-group">
                   <label for="cargo" class="col-sm-1 control-label">Cargo</label>
                   <select class="form-control" name="cargo" id="cargo">
                        <option value="">Seleccione el cargo</option>
                        <?php while($rowcg = $resultcg->fetch_assoc()){ ?>
                        <option value="<?php echo $rowcg ['idj']; ?>"><?php echo $rowcg ['cargo']; ?></option>
                        <?php } ?>
                    </select> 
                </div>          
            </div> 

            <div class="col-sm-4">
                <div class="form-group">
                   <label for="aprobador" class="col-sm-1 control-label">Aprobador</label>
                   <select class="form-control" name="aprobador" id="aprobador" style="text-transform:capitalize;">
                        <option value="">Seleccione el aprobador</option>
                        <?php while($rowjf = $resultjf->fetch_assoc()){ ?>
                        <option value="<?php echo $rowjf ['idjf']; ?>"><?php echo $rowjf ['jefe']; ?></option>
                        <?php } ?>
                    </select> 
                </div>          
            </div> 
        </div>

        <div class="row">

            <div class="col-sm-3">
                <div class="form-check">
                  <label for="admin" class="form-check-label" >
                    Usuario administrador efr?
                  </label>
                  <input class="form-check-input" type="checkbox" <?php if ($row2['clave'] == 1) { ?> checked <?php }?> value="1" id="adminefr" name="adminefr" readonly>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="form-check">
                  <label for="aprob" class="form-check-label" >
                    Usuario aprobador?
                  </label>
                  <input class="form-check-input" type="checkbox" <?php if ($row2['tipo'] == 2) { ?> checked <?php }?> value="2" id="aprob" name="aprob" readonly>
                </div>
            </div>

        </div>

        <br>

        <div class="row justify-content-center">
            <div class="col-auto">
                <div class="form-group">
                  <input type="submit" class='btn btn-next btn-fill btn-primary btn-wd btn-sm' name="guardar" value="Guardar">
                </div>
            </div>
        </div>

    </form>
   
    </div> 
</div>



 
  <script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
