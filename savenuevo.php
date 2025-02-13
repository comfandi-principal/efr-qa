<?php

date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];

 if (!isset($rol)) {
 header("Location: login.php");
 }


      error_reporting(0);

      

   
      $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
      $cedula = mysqli_real_escape_string($conexion,(strip_tags($_POST["cedula"],ENT_QUOTES)));
      $nombres = mysqli_real_escape_string($conexion,(strip_tags($_POST["nombres"],ENT_QUOTES)));
      $direccion = mysqli_real_escape_string($conexion,(strip_tags($_POST["direccion"],ENT_QUOTES)));
      $gerencia = mysqli_real_escape_string($conexion,(strip_tags($_POST["gerencia"],ENT_QUOTES)));
      $jefatura = mysqli_real_escape_string($conexion,(strip_tags($_POST["jefatura"],ENT_QUOTES)));
      $coordinacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["coordinacion"],ENT_QUOTES)));
      $cargo = mysqli_real_escape_string($conexion,(strip_tags($_POST["cargo"],ENT_QUOTES)));
      $aprobador = mysqli_real_escape_string($conexion,(strip_tags($_POST["aprobador"],ENT_QUOTES)));
      $admin = mysqli_real_escape_string($conexion,(strip_tags($_POST["admin"],ENT_QUOTES)));
      $aprob = mysqli_real_escape_string($conexion,(strip_tags($_POST["aprob"],ENT_QUOTES)));
     
       
         echo $cons = "CALL GHINSCOL('$codigo','$cedula','$nombres','$cargo','$direccion','$gerencia',
                                '$jefatura','$coordinacion','$admin','$aprob','$aprobador')";

           if (!$result1 = $conexion->query($cons))

           {
                     echo ('error proc: (' . $conexion->errno . ') ' . $conexion->error);

           }
           else
           {

               header('location: editarusuario.php?filter='.$codigo);


           } 

      

?>

