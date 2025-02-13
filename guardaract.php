<?php

  include("conecta.php");
  include ("csrf.php");

  $idc = mysqli_real_escape_string($conexion,(strip_tags($_POST["despachador"],ENT_QUOTES)));
  $origen = mysqli_real_escape_string($conexion,(strip_tags($_POST["origen"],ENT_QUOTES)));
  $cliente = mysqli_real_escape_string($conexion,(strip_tags($_POST["cliente"],ENT_QUOTES)));
  $destino = mysqli_real_escape_string($conexion,(strip_tags($_POST["destino"],ENT_QUOTES)));
  $transf  = mysqli_real_escape_string($conexion,(strip_tags($_POST["transferencia"],ENT_QUOTES)));
  $albaran = mysqli_real_escape_string($conexion,(strip_tags($_POST["albaran"],ENT_QUOTES)));
  $orden = mysqli_real_escape_string($conexion,(strip_tags($_POST["orden"],ENT_QUOTES)));
  $item = mysqli_real_escape_string($conexion,(strip_tags($_POST["item"],ENT_QUOTES)));
  $unidades = mysqli_real_escape_string($conexion,(strip_tags($_POST["unidades"],ENT_QUOTES)));
  $valor = mysqli_real_escape_string($conexion,(strip_tags($_POST["valor"],ENT_QUOTES)));
  $cajas = mysqli_real_escape_string($conexion,(strip_tags($_POST["cajas"],ENT_QUOTES)));
  $canastillas = mysqli_real_escape_string($conexion,(strip_tags($_POST["canastillas"],ENT_QUOTES)));
  $pacas = mysqli_real_escape_string($conexion,(strip_tags($_POST["pacas"],ENT_QUOTES)));
  $grande = mysqli_real_escape_string($conexion,(strip_tags($_POST["grande"],ENT_QUOTES) ));
  $mediana = mysqli_real_escape_string($conexion,(strip_tags($_POST["mediana"],ENT_QUOTES)));
  $pequena = mysqli_real_escape_string($conexion,(strip_tags($_POST["pequena"],ENT_QUOTES)));
  $gris = mysqli_real_escape_string($conexion,(strip_tags($_POST["gris"],ENT_QUOTES)));
  $ruta = mysqli_real_escape_string($conexion,(strip_tags($_POST["ruta"],ENT_QUOTES)));
  $vehiculo = mysqli_real_escape_string($conexion,(strip_tags($_POST["vehiculo"],ENT_QUOTES)));
  $tipot = mysqli_real_escape_string($conexion,(strip_tags($_POST["tipot"],ENT_QUOTES)));
  $conductor = mysqli_real_escape_string($conexion,(strip_tags($_POST["conductor"],ENT_QUOTES)));
  $fechac = mysqli_real_escape_string($conexion,(strip_tags($_POST["fechac"],ENT_QUOTES)));
  $fechas = mysqli_real_escape_string($conexion,(strip_tags($_POST["fechas"],ENT_QUOTES)));
  $vigilante = mysqli_real_escape_string($conexion,(strip_tags($_POST["vigilante"],ENT_QUOTES)));
  $observacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["observacion"],ENT_QUOTES)));
  $viaje = mysqli_real_escape_string($conexion,(strip_tags($_POST["viaje"],ENT_QUOTES)));


  if (isset($_POST["temppaq"]))
  {
    $temppaq = mysqli_real_escape_string($conexion,(strip_tags($_POST["temppaq"],ENT_QUOTES)));
  }
  else {
         $temppaq = 0;
  }

  if (isset($_POST["tempveh"]))
  {
    $tempveh = mysqli_real_escape_string($conexion,(strip_tags($_POST["tempveh"],ENT_QUOTES)));
  }
  else {
         $tempveh = 0;
  }
  if (isset($_POST["paquetefrio"]))
  {
    $paquetefrio = mysqli_real_escape_string($conexion,(strip_tags($_POST["paquetefrio"],ENT_QUOTES)));
  }
  else {
         $paquetefrio = 0;
  }
  if (!isset($_POST["cliente"])) {
    $cliente = 0;
  }
   
   $act = "CALL CDUPDES('$idc','$origen','$destino','$transf','$albaran','$orden','$item','$unidades','$valor','$cajas','$canastillas',
                        '$pacas','$grande','$mediana','$pequena','$gris','$ruta','$vehiculo','$tipot','$conductor',
                        '$fechac','$fechas','$vigilante','$temppaq','$tempveh','$paquetefrio','$observacion',$viaje,$cliente)";

  if (!$result = $conexion->query($act))
  {
               echo "Error: (" . $conexion->errno . ") " . $conexion->error;
  }
  else {

        echo $_SESSION['msg'] = "Registro guardado correctamente";
  }

  // Cerramos la conexion a la base de datos
  mysqli_close( $conexion );

  // Confirmamos que el registro ha sido insertado con exito

  //header("Location: despacho.php");
  echo "<script>alert(' El despacho ha sido actualizado correctamente  !!'); window.close();</script>";




 ?>
