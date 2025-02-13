
<?php


include("conecta.php");
include ("csrf.php");

$fecha_inicial = $_POST["fecha"];
$valor_sumar = $_POST["v"] - 1;


  //$fecha = new DateTime($fecha_inicia);

  $fecha = new DateTime($fecha_inicial);

  // Sumar los días a la fecha
  $fecha->modify('+' . $valor_sumar . ' day');

  $fechafin = $fecha->format('Y-m-d');
   
  echo $html = "<option value='".$fechafin."'>".$fechafin."</option>";







?>
  