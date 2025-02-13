<?php


 include("conecta.php");

 $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
 $direccion = mysqli_real_escape_string($conexion,(strip_tags($_POST["direccion"],ENT_QUOTES)));
 $gerencia = mysqli_real_escape_string($conexion,(strip_tags($_POST["gerencia"],ENT_QUOTES)));
 $jefatura = mysqli_real_escape_string($conexion,(strip_tags($_POST["jefatura"],ENT_QUOTES)));
 $coordinacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["coordinacion"],ENT_QUOTES)));

 if ($coordinacion <> "") {
    $act = "UPDATE jeranquia SET referencia = $coordinacion WHERE idj = $codigo";
 }
 else if ($jefatura <> "") {
    $act = "UPDATE jeranquia SET referencia = $jefatura WHERE idj = $codigo";
}else if ($gerencia <> ""){
   $act = "UPDATE jeranquia SET referencia = $gerencia WHERE idj = $codigo";
}

 $results = $conexion ->query($act);

 header('location: editarcargo.php?ref='.$codigo);


?>