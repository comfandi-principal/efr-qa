<?php
date_default_timezone_set("America/Bogota");
include("conecta.php");
include("csrf.php");

if (!$conexion) {
    die("Error de conexión con la base de datos.");
}

// Función central para limpiar valores
function clean_input($conexion, $value, $default = '') {
    $val = isset($value) && $value !== '' ? $value : $default;
    return mysqli_real_escape_string($conexion, strip_tags($val));
}

$ban = 0;

// Sanitizar entradas
$codigo       = clean_input($conexion, $_POST["codigo"] ?? '');
$nombres      = clean_input($conexion, $_POST["nombres"] ?? '');
$direccion    = clean_input($conexion, $_POST["direccion"] ?? '');
$gerencia     = clean_input($conexion, $_POST["gerencia"] ?? '');
$jefatura     = clean_input($conexion, $_POST["jefatura"] ?? '');
$coordina     = clean_input($conexion, $_POST["coordina"] ?? '');
$grupo        = clean_input($conexion, $_POST["grupo"] ?? '');
$beneficio    = clean_input($conexion, $_POST["beneficio"] ?? '');
$actividad    = clean_input($conexion, $_POST["actividad"] ?? 'No Aplica actividad para este beneficio');
$fecha        = clean_input($conexion, $_POST["fecha"] ?? date("Y-m-d"));
$duracion     = clean_input($conexion, $_POST["duracion"] ?? 0);
$unidadmedida = clean_input($conexion, $_POST["unidadmedida"] ?? '');
$observacion  = clean_input($conexion, $_POST["observacion"] ?? '');
$aprob        = clean_input($conexion, $_POST["cargos"] ?? '');
$tel          = clean_input($conexion, $_POST["telefono"] ?? 'NA');
$fechafin     = clean_input($conexion, $_POST["fechaf"] ?? $fecha);
$tipoc        = clean_input($conexion, $_POST["tipoc"] ?? '');
$monto        = clean_input($conexion, $_POST["monto"] ?? '');
$mod          = clean_input($conexion, $_POST["mod"] ?? '');
$frecia       = clean_input($conexion, $_POST["frecia"] ?? '');
$hora         = clean_input($conexion, $_POST["horab"] ?? '');
$njefe        = clean_input($conexion, $_POST["njefe"] ?? '');
$jefe         = clean_input($conexion, $_POST["jefe"] ?? '');
$flexible     = clean_input($conexion, $_POST["flexible"] ?? '');
$beneficiario = clean_input($conexion, $_POST["nombreben"] ?? '');
$docben       = clean_input($conexion, $_POST["numdocben"] ?? '');
$fechanac     = clean_input($conexion, $_POST["edadben"] ?? '');
$escolaridad  = clean_input($conexion, $_POST["escolaridad"] ?? '');
$parentesco   = clean_input($conexion, $_POST["parentesco"] ?? '');
$opcionper    = clean_input($conexion, $_POST["opcionper"] ?? '');
$jornada      = clean_input($conexion, $_POST["jornada"] ?? '');
$convocatoria = clean_input($conexion, $_POST["convocatoria"] ?? '');
$tiporuta     = clean_input($conexion, $_POST["tiporuta"] ?? '0');
$vehiculo     = clean_input($conexion, $_POST["vehiculo"] ?? '');
$distancia    = clean_input($conexion, $_POST["distancia"] ?? '0');
$origen       = clean_input($conexion, $_POST["origen"] ?? '');
$destino      = clean_input($conexion, $_POST["destino"] ?? '');
$coord_origen = clean_input($conexion, $_POST["coord_origen"] ?? '');
$coord_destino= clean_input($conexion, $_POST["coord_destino"] ?? '');
$cenco        = clean_input($conexion, $_POST["cenco"] ?? '');
$fechareg     = date("Y-m-d H:i");

// Beneficiarios
$beneficiariosArray = [];
if (!empty($_POST['beneficiarios']) && is_array($_POST['beneficiarios'])) {
    foreach ($_POST['beneficiarios'] as $b) {
        $ben = [
            'nombre'          => clean_input($conexion, $b['nombre'] ?? ''),
            'documento'       => clean_input($conexion, $b['documento'] ?? ''),
            'parentesco'      => clean_input($conexion, $b['parentesco'] ?? ''),
            'catSalarial'     => clean_input($conexion, $b['catSalarial'] ?? ''),
            'tipoDocumentoBen'=> clean_input($conexion, $b['tipoDocumentoBen'] ?? '')
        ];
        if ($ben['nombre'] !== '') {
            $beneficiariosArray[] = $ben;
        }
    }
} elseif ($beneficiario !== '') {
    $beneficiariosArray[] = [
        'nombre'          => $beneficiario,
        'documento'       => $docben,
        'parentesco'      => $parentesco,
        'catSalarial'     => clean_input($conexion, $_POST["catSalarial"] ?? ''),
        'tipoDocumentoBen'=> clean_input($conexion, $_POST["tipoDocumentoBen"] ?? '')
    ];
}

// Campos adicionales
$campo_adicional1 = clean_input($conexion, $_POST['campo_adicional1'] ?? '');
$campo_adicional2 = clean_input($conexion, $_POST['campo_adicional2'] ?? '');

// Ajustes de variables según condiciones del beneficio
if ($aprob === '') $aprob = $jefe;
if ($grupo == 1 && $beneficio == 7) $unidadmedida = 'D';
if ($grupo == 1 && $beneficio == 10) $unidadmedida = $tipoc;
if ($mod == 2) $frecia = '0';
if ($beneficio == 7 && $duracion <= 30) $lnr = 0;
if ($beneficio == 7 && $duracion > 30) $lnr = 1;
if ($beneficio == 27) $frecia = $flexible;
if ($beneficio == 21) $fecha .= " " . $hora;
if ($beneficio == 16) $observacion = $opcionper . ' - ' . $observacion;
if ($beneficio == 33) { $escolaridad = $convocatoria; $parentesco = ''; }
if ($beneficio == 34) $fecha = $hora;

if (in_array($beneficio, [30, 32]) && $fechanac !== '') {
    try {
        $fechaNacObj = new DateTime($fechanac);
        $diferencia = (new DateTime())->diff($fechaNacObj);
        $duracion = $diferencia->y;
        $unidadmedida = 'A';
    } catch (Exception $e) {
        $duracion = 0;
    }
}

// Subida de archivos PDF si aplica
$dest_path = '';
$dest_path1 = '';
function upload_pdf($file, $folder='./evidencia/') {
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) return '';
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($ext !== 'pdf') return false;
    $new_name = $folder . md5(time().$file['name']) . '.pdf';
    return move_uploaded_file($file['tmp_name'], $new_name) ? $new_name : '';
}

if (in_array($beneficio, [16,24,9,22,20,28,29,30,31,32,33,19])) {
    $dest_path = upload_pdf($_FILES['imagen'] ?? []);
    if ($dest_path === false) $ban = 1;
}
if ($beneficio == 30 && $jornada == 2) {
    $dest_path1 = upload_pdf($_FILES['docjura'] ?? []);
    if ($dest_path1 === false) $ban = 1;
}

if ($ban === 0) {
    if (in_array($beneficio, [28,29,30,31,32,10])) $aprob = 0;

    $nombreBeneficiarios       = implode(', ', array_column($beneficiariosArray, 'nombre'));
    $documentoBeneficiarios    = implode(', ', array_column($beneficiariosArray, 'documento'));
    $parentescoBeneficiarios   = implode(', ', array_column($beneficiariosArray, 'parentesco'));
    $catSalarialBeneficiarios  = implode(', ', array_column($beneficiariosArray, 'catSalarial'));
    $tipoDocumentoBen          = implode(', ', array_column($beneficiariosArray, 'tipoDocumentoBen'));

    if ($beneficio == 16 && $opcionper == 96) $parentescoBeneficiarios = $parentesco;


    $cons = "CALL GHINSSOL_2('$codigo','$grupo','$beneficio','$actividad','$fecha','$duracion','$unidadmedida',
        '$observacion','$fechareg','$aprob','$tel','$fechafin','$monto','$mod','$frecia','$dest_path',
        '$tipoc','$nombreBeneficiarios','$documentoBeneficiarios','$escolaridad','$parentescoBeneficiarios',
        '$dest_path1','$campo_adicional1','$campo_adicional2')";


    if ($result = $conexion->query($cons)) {
        $row = $result->fetch_assoc() ?? [];
        $aux = $row['valor'] ?? 0;
        $con = $row['contar'] ?? 0;
        $result->free();
        while ($conexion->more_results()) { $conexion->next_result(); if ($r=$conexion->store_result()) $r->free(); }

        if ($beneficio == 34) {
            $distancia = floatval($distancia);
            if ($tiporuta == 1) $distancia *= 2;
            $sqlvr = "SELECT ROUND($distancia*c.descripcion,0) AS total FROM combos c WHERE c.idb=34 AND c.detalle='$vehiculo'";
            $resultvr = $conexion->query($sqlvr);
            $totalrec = ($resultvr && $rowvr=$resultvr->fetch_assoc()) ? $rowvr['total'] : 0;
            if ($resultvr) $resultvr->free();
            $sql = "CALL GHINSDESP('$aux','$origen','$coord_origen','$destino','$coord_destino','$distancia','$vehiculo','$tiporuta','$totalrec','$cenco')";
            $conexion->query($sql);
            $conexion->next_result();
        }

        if ($con > 0) {
            header("Location: seguimiento.php?r=2");
            exit;
        } elseif ($aux > 0) {
            foreach ($beneficiariosArray as $b) {
                $sqlBenef = "INSERT INTO beneficiarios
                    (solicitud_id, tipo_documento, numero_documento, nombres, parentezco, categoria_salarial)
                    VALUES
                    ('{$aux}', '{$b['tipoDocumentoBen']}', '{$b['documento']}', '{$b['nombre']}', '{$b['parentesco']}', '{$b['catSalarial']}')";
                $conexion->query($sqlBenef);
            }
            $_SESSION['jefe']=$aprob;
            $_SESSION['nombres']=$nombres;
            $redirect = in_array($beneficio,[10,28,29,30,31,32]) ? "seguimiento.php" : "mailer.php";
            header("Location: {$redirect}?r=1");
            exit;
        } else {
            header("Location: seguimiento.php?r=3");
            exit;
        }
    }
}
header("Location: seguimiento.php");
mysqli_close($conexion);
?>
