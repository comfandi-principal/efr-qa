<?php

date_default_timezone_set("America/Bogota");


include("conecta.php");
include("csrf.php");

$ban = 0;

// Función para sanitizar y asignar valores por defecto
function safe_value($value)
{
  return isset($value) && !empty($value) ? $value : '';
}

// Sanitizar y asignar valores con manejo de valores vacíos
$codigo = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["codigo"] ?? '')));
$nombres = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["nombres"] ?? '')));
$direccion = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["direccion"] ?? '')));
$gerencia = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["gerencia"] ?? '')));
$jefatura = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["jefatura"] ?? '')));
$coordina = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["coordina"] ?? '')));
$grupo = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["grupo"] ?? '')));
$beneficio = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["beneficio"] ?? '')));
$actividad = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["actividad"] ?? 'No Aplica actividad para este beneficio')));
$fecha = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["fecha"] ?? '')));
$duracion = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["duracion"] ?? '')));
$unidadmedida = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["unidadmedida"] ?? '')));
$observacion = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["observacion"] ?? '')));
$aprob = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["cargos"] ?? '')));
$tel = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["telefono"] ?? '')));
$fechafin = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["fechaf"] ?? '')));
$tipoc = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["tipoc"] ?? '')));
$monto = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["monto"] ?? '')));
$mod = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["mod"] ?? '')));
$frecia = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["frecia"] ?? '')));
$hora = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["horab"] ?? '')));
$njefe = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["njefe"] ?? '')));
$jefe = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["jefe"] ?? '')));
$flexible = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["flexible"] ?? '')));
$beneficiario = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["nombreben"] ?? '')));
$docben = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["numdocben"] ?? '')));
$fechanac = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["edadben"] ?? '')));
$escolaridad = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["escolaridad"] ?? '')));
$parentesco = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["parentesco"] ?? '')));
$opcionper = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["opcionper"] ?? '')));
$jornada = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["jornada"] ?? '')));
$convocatoria = mysqli_real_escape_string($conexion, strip_tags(safe_value($_POST["convocatoria"] ?? '')));
//$recorrido = mysqli_real_escape_string($conexion,(strip_tags($_POST["ruta"],ENT_QUOTES)));
//$vehiculo = mysqli_real_escape_string($conexion,(strip_tags($_POST["vehiculo"],ENT_QUOTES)));
//$cenco = mysqli_real_escape_string($conexion,(strip_tags($_POST["cenco"],ENT_QUOTES)));
$fechareg = date("Y-m-d H:i");

// Procesamiento de beneficiarios
$beneficiariosArray = [];

if (isset($_POST['beneficiarios']) && is_array($_POST['beneficiarios'])) {
  foreach ($_POST['beneficiarios'] as $beneficiario) {
    $ben = [
      'nombre' => safe_value($beneficiario['nombre'] ?? ''),
      'documento' => safe_value($beneficiario['documento'] ?? ''),
      'parentesco' => safe_value($beneficiario['parentesco'] ?? ''),
      'catSalarial' => safe_value($beneficiario['catSalarial'] ?? ''),
      'tipoDocumentoBen' => safe_value($beneficiario['tipoDocumentoBen'] ?? '')
    ];

    // Solo agregar si hay nombre (campo mínimo requerido)
    if (!empty($ben['nombre'])) {
      $beneficiariosArray[] = $ben;
    }
  }
} else {
  // Campos individuales - solo agregar si hay nombre
  $nombre = safe_value($_POST["nombreben"] ?? '');
  if (!empty($nombre)) {
    $beneficiariosArray[] = [
      'nombre' => $nombre,
      'documento' => safe_value($_POST["numdocben"] ?? ''),
      'parentesco' => safe_value($_POST["parentesco"] ?? ''),
      'catSalarial' => safe_value($_POST["catSalarial"] ?? ''),
      'tipoDocumentoBen' => safe_value($_POST["tipoDocumentoBen"] ?? ''),
    ];
  }
}

if (isset($_POST['campo_adicional1']) && $_POST['campo_adicional1'] != '') {
  $campo_adicional1 = $_POST['campo_adicional1'];
} else {
  $campo_adicional1 = '';
}

if (isset($_POST['campo_adicional2']) && $_POST['campo_adicional2'] != '') {
  $campo_adicional2 = $_POST['campo_adicional2'];
} else {
  $campo_adicional2 = '';
}


// Mantener variables originales para el procedimiento almacenado
$nombreBeneficiarios = implode(', ', array_column($beneficiariosArray, 'nombre'));
$documentoBeneficiarios = implode(', ', array_column($beneficiariosArray, 'documento'));
$parentescoBeneficiarios = implode(', ', array_column($beneficiariosArray, 'parentesco'));
$catSalarialBeneficiarios = implode(', ', array_column($beneficiariosArray, 'catSalarial'));
$tipoDocumentoBen = implode(', ', array_column($beneficiariosArray, 'tipoDocumentoBen'));

// Asegurar que todas las variables tengan valor
$dest_path = safe_value($dest_path ?? '');
$dest_path1 = safe_value($dest_path1 ?? '');
$fechasol = safe_value($fechasol ?? date('Y-m-d')); // Valor por defecto para fecha

//$nombreimg = $_FILES['image']['name']; //obtiene nombre del archivo
//$archivo = $_FILES['image']['tmp_name']; //Contiene el Archivo

$ruta = "reportes";
//$ruta = $ruta."/".$nombreimg; //   /images.nombre.jpg
//move_uploaded_file($archivo,$ruta);

$totalrec = 0; // Inicializar

if (!isset($tel)) {
  $tel = "NA";
}
if (!isset($fecha)) {
  $fecha = date("d-m-Y h:i:s");
}

if (!isset($fechafin)) {

  $fechafin = $fecha;
}
if ($aprob == '') {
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
  $fecha = $fecha . " " . $hora;
}
if ($beneficio == 16) {
  $observacion = $opcionper . ' - ' . $observacion;
}
if ($beneficio == 33) {
  $escolaridad = $convocatoria;
  $parentesco = '';
}
if ($beneficio == 34) {
  $sqlvv = "SELECT e.valor*v.distancia total
                                        FROM extralegales e
                                      CROSS JOIN vehiculovalor v
                                      WHERE e.idb = $beneficio
                                        AND e.ide = $vehiculo
                                        AND v.idv = $recorrido";
  $resultvr = $conexion->query($sqlvv);

  $rowvr = $resultvr->fetch_assoc();

  $totalrec = $rowvr['total'];

  $mod = $vehiculo;

  $docben = $cenco;
}

// Calcular edad correctamente
if ($beneficio == 30 || $beneficio == 32) {
  $fechanac = new DateTime($fechanac);
  $hoy = new DateTime();
  $duracion = $hoy->diff($fechanac)->y;
  $unidadmedida = 'A';
}

if (!isset($tipoc)) {
  $tipoc = "";
}
if (!isset($frecia)) {
  $frecia = "";
}

if (
  $beneficio == 24 || $beneficio == 9 || $beneficio == 22 || $beneficio == 20 || $beneficio == 28 || $beneficio == 29 ||
  $beneficio == 30 || $beneficio == 31 || $beneficio == 32 || $beneficio == 33 || $beneficio == 19
) {
  $archivo_subido = $ruta . "/" . basename($_FILES['imagen']['name']);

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
  } else {
    $ban = 1;
  }
}

if ($beneficio == 30 && $jornada == 2) {
  $archivo_subido1 = $ruta . "/" . basename($_FILES['docjura']['name']);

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
  } else {
    $ban = 1;
  }
}

if ($ban == 0) {

  if ($beneficio == 28 || $beneficio == 29 || $beneficio == 30 || $beneficio == 31 || $beneficio == 32 || $beneficio == 10) {
    $aprob = 0;
  }

  /* if ($grupo == 3 && $beneficio == 30 ) {
    $cons = "CALL GHINSSOL_2('$codigo','$grupo','$beneficio','$actividad','$fecha','$duracion','$unidadmedida',
    '$observacion', '$fechareg','$aprob','$tel', '$fechafin', '$monto', '$mod', '$frecia','$dest_path'
    ,'$tipoc','$nombreBeneficiarios','$documentoBeneficiarios','$escolaridad','$parentescoBeneficiarios', '$dest_path1','$campo_adicional1','$campo_adicional2')";
  } else {
    $cons = "CALL GHINSSOL_2('$codigo','$grupo','$beneficio','$actividad','$fecha','$duracion','$unidadmedida',
    '$observacion', '$fechareg','$aprob','$tel', '$fechafin', '$monto', '$mod', '$frecia','$dest_path'
    ,'','','','','', '$dest_path1','$campo_adicional1','$campo_adicional2')";
  }
 */

  $cons = "CALL GHINSSOL_2('$codigo','$grupo','$beneficio','$actividad','$fecha','$duracion','$unidadmedida',
    '$observacion', '$fechareg','$aprob','$tel', '$fechafin', '$monto', '$mod', '$frecia','$dest_path'
    ,'$tipoc','$nombreBeneficiarios','$documentoBeneficiarios','$escolaridad','$parentescoBeneficiarios', '$dest_path1','$campo_adicional1','$campo_adicional2')";
    

  if (!$result = $conexion->query($cons)) {
    echo "Error: (" . $conexion->errno . ") " . $conexion->error;
    $ms = 3;
    header("Location: seguimiento.php?r=" . $ms);
    exit;
  } else {

    $row = $result->fetch_assoc();
    $aux = $row['valor'];
    $con = $row['contar'];

    // Liberar el resultado  - IMPORTANTE!
    $result->free();

    while ($conexion->more_results()) {
      $conexion->next_result();
      if ($result = $conexion->store_result()) {
        $result->free();
      }
    }

    if ($con > 0) {
      $ms = 2;
      header("Location: seguimiento.php?r=" . $ms);
      exit;
    } elseif ($aux > 0) {

      // INSERTAR BENEFICIARIOS EN NUEVA TABLA
      if (!empty($beneficiariosArray)) {
        foreach ($beneficiariosArray as $beneficiario) {
          $nombre = mysqli_real_escape_string($conexion, $beneficiario['nombre']);
          $doc = mysqli_real_escape_string($conexion, $beneficiario['documento']);
          $parent = mysqli_real_escape_string($conexion, $beneficiario['parentesco']);
          $catSalarial = mysqli_real_escape_string($conexion, $beneficiario['catSalarial'] ?? '');
          $tipoDocumentoBen = mysqli_real_escape_string($conexion, $beneficiario['tipoDocumentoBen'] ?? '');

          $sqlBenef = "INSERT INTO beneficiarios 
                                (solicitud_id, tipo_documento, numero_documento, nombres, parentezco, categoria_salarial)
                                VALUES
                                ('$aux', '$tipoDocumentoBen', '$doc', '$nombre', '$parent', '$catSalarial')";

          $conexion->query($sqlBenef);
        }
      }

      $ms = 1;
      $_SESSION['jefe'] = $aprob;
      $_SESSION['nombres'] = $nombres;

      if ($beneficio == 10 || $beneficio == 28 || $beneficio == 29 || $beneficio == 30 || $beneficio == 31 || $beneficio == 32) {
        header("Location: seguimiento.php?r=" . $ms);
        exit;
      } else {
        header("Location: mailer.php?r=" . $ms);
        exit;
      }
    } else {
      echo "Se presento un error al registrar el beneficio";
      $ms = 3;
      header("Location: seguimiento.php?r=" . $ms);
      exit;
    }
  }
}
//header("Location: seguimiento.php");



// Cerramos la conexion a la base de datos
mysqli_close($conexion);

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