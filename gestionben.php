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


    $result = $conexion ->query("SELECT idb,beneficio
                                    FROM beneficios
                                WHERE referencia = 0
                                ORDER BY idb ASC");

$ids = 2;

?>

<!DOCTYPE html>
<html lang="es">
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
  <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>
  
  <script language="javascript">

    $(document).ready(function(){
         $("#grupo").on('change', function () {
             $("#grupo option:selected").each(function () {
                 idb=$(this).val();
                 $.post("editbeneficio.php", { idb: idb }, function(data){
                     $("#benef").html(data);
                 });
             });
        });
    });

    $(document).ready(function(){
        $("#benef").on('change', function () {
        var idbb = $("input[name='beneficio']:checked").val();
        $.post("editbenefest.php", { idb: idbb }, function(data){
                     $("#benef").html(data);
                 });


        });
    });
 

    </script>

    <script>
        function redireccionar() {
          
        }
    </script>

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

<hr class="featurette-divider">
    <div class="row">
      <div class="col-xs-1">
					<form id="aprobar">
						<div class="form-group">
							<button type="button" class="btn btn-primary btn-xs" title="Editar beneficio" onclick="redireccionar()">Editar
							 <span class="glyphicon glyphicon-pencil" aria-hidden="true">
							</button>
						</div>
					</form>
			</div>
    </div>


  <hr class="featurette-divider">
   <h3><strong>Activar o Inactivar beneficios</strong></h3>
    <div class="row">
        <!-- Primera Columna -->
        <div class="col-md-3">
            <h4>Grupo Beneficios</h4>
            <div class="form-group">
            <select class="form-control" name="grupo" id="grupo" >
              <option value="">Seleccione grupo</option>
              <?php while($row = $result->fetch_assoc()){ ?>
              <option value="<?php echo $row['idb']; ?>"><?php echo $row['beneficio']; ?></option>
              <?php } ?>
            </select>
            </div>
        </div>

        <!-- Segunda Columna -->
        <div class="col-md-9">
            <h4>Beneficios</h4>
            <div id='benef'>
            </div>
        </div>
       
    </div>
</div>



</body>
</html>
