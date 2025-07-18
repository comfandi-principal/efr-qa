<?php
date_default_timezone_set("America/Bogota");

include("conecta.php");
include("csrf.php");

session_start();

$ban = 0;
$dest_path = '';
$dest_path1 = '';
$totalrec = 0;

function limpiar($campo, $conexion) {
  return mysqli_real_escape_string($conexion, strip_tags(trim($campo), ENT_QUOTES));
}

// Sanitizar entradas POST
foreach ($_POST as $key => $value) {
  $_POST[$key] = limpiar($value, $conexion);
}

extract($_POST);
$fechareg = date("Y-m-d H:i");

if (!isset($telefono)) $telefono = "NA";
if (!isset($fecha)) $fecha = date("d-m-Y h:i:s");
if (!isset($fechaf)) $fechaf = $fecha;
if (empty($cargos)) $cargos = $jefe;
if ($grupo == 1 && $beneficio == 7) $unidadmedida = 'D';
if ($grupo == 1 && $beneficio == 10) $unidadmedida = $tipoc;
if ($mod == 2) $frecia = '0';
if ($beneficio == 27) $frecia = $flexible;
if (in_array($beneficio, [21, 34])) $fecha = "$fecha $horab";
if ($beneficio == 16) $observacion = "$opcionper - $observacion";
if ($beneficio == 33) {
  $escolaridad = $convocatoria;
  $parentesco = '';
}
if (in_array($beneficio, [30, 32])) {
  $fechanac = new DateTime($edadben);
  $fecha_actual = new DateTime();
  $diferencia = $fecha_actual->diff($fechanac);
  $duracion = $diferencia->y;
  $unidadmedida = 'A';
}

if (!isset($tipoc)) $tipoc = "";
if (!isset($frecia)) $frecia = "";

// Subida de archivos
if (in_array($beneficio, [24, 9, 22, 20, 28, 29, 30, 31, 32, 33, 19])) {
  if (isset($_FILES['imagen']['name']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['imagen']['tmp_name'];
    $fileName = $_FILES['imagen']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
    if ($fileExtension === 'pdf') {
      $uploadFileDir = './evidencia/';
      $dest_path = $uploadFileDir . $newFileName;
      move_uploaded_file($fileTmpPath, $dest_path);
    } else {
      $ban = 1;
    }
  }
}

if ($beneficio == 30 && $jornada == 2) {
  if (isset($_FILES['docjura']['name']) && $_FILES['docjura']['error'] == UPLOAD_ERR_OK) {
    $fileTmpPath1 = $_FILES['docjura']['tmp_name'];
    $fileName1 = $_FILES['docjura']['name'];
    $fileExtension1 = strtolower(pathinfo($fileName1, PATHINFO_EXTENSION));
    $newFileName1 = md5(time() . $fileName1) . '.' . $fileExtension1;
    if ($fileExtension1 === 'pdf') {
      $uploadFileDir = './evidencia/';
      $dest_path1 = $uploadFileDir . $newFileName1;
      move_uploaded_file($fileTmpPath1, $dest_path1);
    } else {
      $ban = 1;
    }
  }
}

// Cálculo totalrec si beneficio == 34
if ($beneficio == 34) {
  if ($tiporuta == 1) {
    $distancia *= 2;
  }
  $distancia = floatval($distancia);
  $sqlvv = "SELECT ROUND($distancia * c.descripcion, 0) as total FROM combos c WHERE c.idb = 34 AND c.detalle = '$vehiculo'";
  $resultvr = $conexion->query($sqlvv);
  if ($resultvr) {
    $rowvr = $resultvr->fetch_assoc();
    $totalrec = $rowvr['total'];
  }
}

if ($ban == 0) {
  if (in_array($beneficio, [10, 28, 29, 30, 31, 32])) $cargos = 0;

  $cons = "CALL GHINSSOL('$codigo','$grupo','$beneficio','$fecha','$duracion','$unidadmedida','$observacion','$cargos','$telefono','$fechaf','$monto','$mod','$frecia','$dest_path','$tipoc','$nombreben','$numdocben','$escolaridad','$parentesco','$dest_path1','$totalrec','$fechareg')";
  $result = $conexion->query($cons);

  if (!$result) {
    header("Location: seguimiento.php?r=3");
    exit;
  }

  $row = $result->fetch_assoc();
  $conexion->next_result();
  $aux = $row['valor'];
  $con = $row['contar'];

  // Si beneficio 34, guarda desplazamiento
  if ($beneficio == 34) {
    if (!isset($tiporuta)) $tiporuta = "0";
    $desp = "CALL GHINSDESP('$aux','$origen','$coord_origen','$destino','$coord_destino','$distancia','$vehiculo','$tiporuta','$totalrec','$cenco')";
    $conexion->query($desp);
    $conexion->next_result();
  }

  // Si ya existe
  if ($con > 0) {
    header("Location: seguimiento.php?r=2");
    exit;
  }

  // Registro nuevo insertado correctamente
  if ($aux > 0) {
    $_SESSION['jefe'] = $cargos;
    $_SESSION['nombres'] = $nombres;

    // 🔁 Si el beneficio es 10, ir a mailer.php con r=30
    if ($beneficio == 10) {
      $ms = 30;
      header("Location: mailer.php?r=$ms");
      exit;
    }

    // Otros beneficios
    $ms = 1;
    if (in_array($beneficio, [28, 29, 30, 31, 32])) {
      header("Location: seguimiento.php?r=$ms");
    } else {
      header("Location: mailer.php?r=$ms");
    }
    exit;
  }

  // Si nada funcionó
  header("Location: seguimiento.php?r=3");
  exit;
}

mysqli_close($conexion);
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <link rel="icon" type="image/png" href="assets/img/logoefr.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>Somos EFR</title>
</head>
<body>
  <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.png')" width="80%" height="90%">
  </div>
</body>
</html>
