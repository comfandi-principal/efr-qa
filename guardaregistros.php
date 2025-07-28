
<?php

 date_default_timezone_set("America/Bogota");  


  include("conecta.php");
  include ("csrf.php");

  $ban = 0;

  $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
  $nombres = mysqli_real_escape_string($conexion,(strip_tags($_POST["nombres"],ENT_QUOTES)));
  $direccion = mysqli_real_escape_string($conexion,(strip_tags($_POST["direccion"],ENT_QUOTES)));
  $gerencia = mysqli_real_escape_string($conexion,(strip_tags($_POST["gerencia"],ENT_QUOTES)));
  $jefatura = mysqli_real_escape_string($conexion,(strip_tags($_POST["jefatura"],ENT_QUOTES)));
  $coordina = mysqli_real_escape_string($conexion,(strip_tags($_POST["coordina"],ENT_QUOTES)));
  $grupo = mysqli_real_escape_string($conexion,(strip_tags($_POST["grupo"],ENT_QUOTES)));
  $beneficio = mysqli_real_escape_string($conexion,(strip_tags($_POST["beneficio"],ENT_QUOTES)));
  /* ========== Nuevo campo =============== */
  $actividad = mysqli_real_escape_string($conexion,(strip_tags($_POST["actividad"],ENT_QUOTES)));
 /* ========================================== */
  $fecha = mysqli_real_escape_string($conexion,(strip_tags($_POST["fecha"],ENT_QUOTES)));
  $duracion = mysqli_real_escape_string($conexion,(strip_tags($_POST["duracion"],ENT_QUOTES)));
  $unidadmedida = mysqli_real_escape_string($conexion,(strip_tags($_POST["unidadmedida"],ENT_QUOTES)));
  $observacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["observacion"],ENT_QUOTES)));
  $aprob = mysqli_real_escape_string($conexion,(strip_tags($_POST["cargos"],ENT_QUOTES)));
  $tel = mysqli_real_escape_string($conexion,(strip_tags($_POST["telefono"],ENT_QUOTES)));
  $fechafin = mysqli_real_escape_string($conexion,(strip_tags($_POST["fechaf"],ENT_QUOTES)));
  $tipoc = mysqli_real_escape_string($conexion,(strip_tags($_POST["tipoc"],ENT_QUOTES)));
  $monto = mysqli_real_escape_string($conexion,(strip_tags($_POST["monto"],ENT_QUOTES)));
  $mod = mysqli_real_escape_string($conexion,(strip_tags($_POST["mod"],ENT_QUOTES)));
  $frecia = mysqli_real_escape_string($conexion,(strip_tags($_POST["frecia"],ENT_QUOTES)));
  $hora = mysqli_real_escape_string($conexion,(strip_tags($_POST["horab"],ENT_QUOTES)));
  $njefe = mysqli_real_escape_string($conexion,(strip_tags($_POST["njefe"],ENT_QUOTES)));
  $jefe = mysqli_real_escape_string($conexion,(strip_tags($_POST["jefe"],ENT_QUOTES)));
  $flexible = mysqli_real_escape_string($conexion,(strip_tags($_POST["flexible"],ENT_QUOTES)));
  $beneficiario = mysqli_real_escape_string($conexion,(strip_tags($_POST["nombreben"],ENT_QUOTES)));
  $docben = mysqli_real_escape_string($conexion,(strip_tags($_POST["numdocben"],ENT_QUOTES)));
  $fechanac = mysqli_real_escape_string($conexion,(strip_tags($_POST["edadben"],ENT_QUOTES)));
  $escolaridad = mysqli_real_escape_string($conexion,(strip_tags($_POST["escolaridad"],ENT_QUOTES)));
  $parentesco = mysqli_real_escape_string($conexion,(strip_tags($_POST["parentesco"],ENT_QUOTES)));
  $opcionper = mysqli_real_escape_string($conexion,(strip_tags($_POST["opcionper"],ENT_QUOTES)));
  $jornada = mysqli_real_escape_string($conexion,(strip_tags($_POST["jornada"],ENT_QUOTES)));
  $convocatoria = mysqli_real_escape_string($conexion,(strip_tags($_POST["convocatoria"],ENT_QUOTES)));
  //$recorrido = mysqli_real_escape_string($conexion,(strip_tags($_POST["ruta"],ENT_QUOTES)));
  //$vehiculo = mysqli_real_escape_string($conexion,(strip_tags($_POST["vehiculo"],ENT_QUOTES)));
  //$cenco = mysqli_real_escape_string($conexion,(strip_tags($_POST["cenco"],ENT_QUOTES)));
  $fechareg = date("Y-m-d H:i");



  //$nombreimg = $_FILES['image']['name']; //obtiene nombre del archivo
  //$archivo = $_FILES['image']['tmp_name']; //Contiene el Archivo

  $ruta = "reportes";
  //$ruta = $ruta."/".$nombreimg; //   /images.nombre.jpg
  //move_uploaded_file($archivo,$ruta);


  

  if(!isset($tel))
  {
    $tel = "NA";
  }
  if(!isset($fecha))
  {
    $fecha = date("d-m-Y h:i:s");
    
  }

  if (!isset($fechafin)) {
    
      $fechafin = $fecha;     
   
  }
  if($aprob == '')
  {
    $aprob = $jefe;
    
  }

  if ($grupo == 1 && $beneficio == 7) {
    $unidadmedida = 'D';
  }
 
  if ($grupo == 1 && $beneficio == 10) {
     $unidadmedida = $tipoc;
  }

  if ($mod == 2) {
    $frecia = '0';
  }
  if ($beneficio == 27) {
    $frecia = $flexible;
  }
  
  if ($beneficio == 21) {
    $fecha = $fecha." ".$hora;
  }
  if ($beneficio == 16){
     $observacion = $opcionper.' - '.$observacion;
  }
  if ($beneficio == 33){
    $escolaridad = $convocatoria;
    $parentesco = '';
  }
  if ($beneficio == 34){
                      $sqlvv = "SELECT e.valor*v.distancia total
                                        FROM extralegales e
                                      CROSS JOIN vehiculovalor v
                                      WHERE e.idb = $beneficio
                                        AND e.ide = $vehiculo
                                        AND v.idv = $recorrido";
      $resultvr = $conexion -> query ($sqlvv);

      $rowvr = $resultvr->fetch_assoc();

      $totalrec = $rowvr['total'];

      $mod = $vehiculo;
      
      $docben = $cenco;

    
  }

  if ($beneficio == 30 || $beneficio == 32)
  {
     $fechanac =  new DateTime($fechanac); 
     $fecha_actual = new DateTime();
     $diferencia = $fecha_actual->diff($fechanac);
     $duracion = $diferencia->y;
     $unidadmedida = 'A';
  }
  if(!isset($tipoc))
  {
    $tipoc = "";
  }
  if(!isset($frecia))
  {
    $frecia = "";
  }

  if ($beneficio == 24 || $beneficio == 9 || $beneficio == 22 || $beneficio == 20 || $beneficio == 28 || $beneficio == 29 ||
      $beneficio == 30 || $beneficio == 31 || $beneficio == 32 || $beneficio == 33 || $beneficio == 19 ) {
       $archivo_subido = $ruta ."/". basename($_FILES['imagen']['name']);

       $fileTmpPath = $_FILES['imagen']['tmp_name'];
       $fileName = $_FILES['imagen']['name'];
       $fileSize = $_FILES['imagen']['size'];
       $fileType = $_FILES['imagen']['type'];
       $fileNameCmps = explode(".", $fileName);
       $fileExtension = strtolower(end($fileNameCmps));
       $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
       $allowedfileExtensions = array('pdf');
        if (in_array($fileExtension, $allowedfileExtensions)) {
          
            $uploadFileDir = './evidencia/';
            $dest_path = $uploadFileDir . $newFileName;
            move_uploaded_file($fileTmpPath, $dest_path);
        }   
        else{
          $ban = 1;
        }
      
}

if ($beneficio == 30 && $jornada == 2) {
 $archivo_subido1 = $ruta ."/". basename($_FILES['docjura']['name']);

 $fileTmpPath1 = $_FILES['docjura']['tmp_name'];
 $fileName1 = $_FILES['docjura']['name'];
 $fileSize1 = $_FILES['docjura']['size'];
 $fileType1 = $_FILES['docjura']['type'];
 $fileNameCmps1 = explode(".", $fileName1);
 $fileExtension1 = strtolower(end($fileNameCmps1));
 $newFileName1 = md5(time() . $fileName1) . '.' . $fileExtension1;
 $allowedfileExtensions1 = array('pdf');
  if (in_array($fileExtension1, $allowedfileExtensions1)) {
    
      $uploadFileDir = './evidencia/';
      $dest_path1 = $uploadFileDir . $newFileName1;
      move_uploaded_file($fileTmpPath1, $dest_path1);
  }   
  else{
    $ban = 1;
  }

}

if ($ban == 0) {

      if ($beneficio == 28 || $beneficio == 29 || $beneficio == 30 || $beneficio == 31 || $beneficio == 32 || $beneficio == 10)
      {
        $aprob = 0;
      }
  

      $cons = "CALL GHINSSOL('$codigo','$grupo','$beneficio', '$actividad', '$fecha','$duracion','$unidadmedida',
                                  '$observacion','$aprob','$tel','$fechafin','$monto','$mod','$frecia','$dest_path','$tipoc',
                                  '$beneficiario','$docben','$escolaridad','$parentesco','$dest_path1','$totalrec','$fechareg')";

      if (!$result = $conexion->query($cons))
      {
          //echo "Error: (" . $conexion->errno . ") " . $conexion->error;
          $ms = 3;
          header("Location: seguimiento.php?r=".$ms);
          exit;
      }
      else {

        $row = $result->fetch_assoc();
        $aux = $row['valor'];
        $con = $row['contar'];

        if ($con > 0)
        {
          $ms = 2;
          header("Location: seguimiento.php?r=".$ms);
          exit;
        }

        elseif ($aux > 0) {
            $ms = 1;
            $_SESSION['jefe'] = $aprob;
            $_SESSION['nombres'] = $nombres;

            if ($beneficio == 10 || $beneficio == 28 || $beneficio == 29 || $beneficio == 30 || $beneficio == 31 || $beneficio == 32)
            {
              header("Location: seguimiento.php?r=".$ms);
              exit;
            }else {
              header("Location: mailer.php?r=".$ms);
              exit;
            }
        }
        else {
          //echo "Se presento un error al registrar el beneficio";
          $ms = 3;
          header("Location: seguimiento.php?r=".$ms);
          exit;
        }


      }

}
//header("Location: seguimiento.php");
  


  // Cerramos la conexion a la base de datos
  mysqli_close( $conexion );

  // Confirmamos que el registro ha sido insertado con exito






 ?>
<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8" />
	<link rel="icon" type="image/png" href="assets/img/logoefr.png">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Somos EFR</title>
  <link rel="icon" type="image/png" href="assets/img/logoefr.png">

  <body>
  <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.png')" width="80%" height="90%">

  </body>