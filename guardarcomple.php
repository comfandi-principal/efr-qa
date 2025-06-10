<?php


   date_default_timezone_set('America/Bogota'); 
   include ('conecta.php');
   include('csrf.php');
   error_reporting(0);
   //session_start();

   $cliente = $_SESSION['cli'];
   $cod = $_SESSION['cod'];
   $p = $_SESSION['p'];
   $fechact = date('Y-m-d H:i:s'); 



   $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
   $ids = mysqli_real_escape_string($conexion,(strip_tags($_POST["ids"],ENT_QUOTES)));
   $plazact = mysqli_real_escape_string($conexion,(strip_tags($_POST["plazact"],ENT_QUOTES)));
   $salarioact = mysqli_real_escape_string($conexion,(strip_tags($_POST["salarioact"],ENT_QUOTES)));
   $tipocont = mysqli_real_escape_string($conexion,(strip_tags($_POST["tipocont"],ENT_QUOTES)));
   $jornadact = mysqli_real_escape_string($conexion,(strip_tags($_POST["jornadact"],ENT_QUOTES)));
   $req = mysqli_real_escape_string($conexion,(strip_tags($_POST["req"],ENT_QUOTES)));
   $cargo = mysqli_real_escape_string($conexion,(strip_tags($_POST["idcn"],ENT_QUOTES)));
   $salarion = mysqli_real_escape_string($conexion,(strip_tags($_POST["salarion"],ENT_QUOTES)));
   $jornada = mysqli_real_escape_string($conexion,(strip_tags($_POST["jornada"],ENT_QUOTES)));
   $tplaza = mysqli_real_escape_string($conexion,(strip_tags($_POST["tplaza"],ENT_QUOTES)));
   $motivo = mysqli_real_escape_string($conexion,(strip_tags($_POST["motivo"],ENT_QUOTES)));
   $tprevio = mysqli_real_escape_string($conexion,(strip_tags($_POST["tprevio"],ENT_QUOTES)));
   $concepto = mysqli_real_escape_string($conexion,(strip_tags($_POST["concepto"],ENT_QUOTES)));
   $teletra = mysqli_real_escape_string($conexion,(strip_tags($_POST["teletra"],ENT_QUOTES)));
   $estado = mysqli_real_escape_string($conexion,(strip_tags($_POST["estado"],ENT_QUOTES)));
   $ids1 = mysqli_real_escape_string($conexion,(strip_tags($_POST["ids1"],ENT_QUOTES)));
   
   if ($ids1 <> '')
   {
     $sqld1 = "UPDATE solicitud SET estado = '$estado' WHERE ids = $ids1";
      $resultado1 = mysqli_query($conexion, $sqld1);

      $result1 = $conexion -> query("CALL GHINSAU($ids,'$estado',$cod,'$fechact')"); 

     header("Location: seguimientoconv.php");
   }
   else 
   {
    
      $teletra = isset($_POST['teletra']) ? $_POST['teletra'] : 0;
  
      $query = "INSERT INTO convocatorias (ids,plazact,salarioact,tipocont,jornadact,req,
                                        cargo,salarion,jornada,tplaza, motivo,tprevio,concepto,fecha,teletrabajo)
                  VALUES ($ids,'$plazact','$salarioact','$tipocont','$jornadact','$req',
                  '$cargo','$salarion','$jornada','$tplaza','$motivo','$tprevio','$concepto',now(),'$teletra')";
      $resultado = mysqli_query($conexion, $query);

      $sqlest = "UPDATE solicitud SET estado = '$estado' WHERE ids = $ids";
      $resultado1 = mysqli_query($conexion, $sqlest);

      $result1 = $conexion -> query("CALL GHINSAU($ids,'$estado',$cod,'$fechact')"); 


      if ($resultado) {
      header("Location: seguimientoconv.php");

      } else {
      die("Error Registrando  " . mysqli_error($conexion));
      header("Location: seguimientoconv.php");
      }
   }

   


?>