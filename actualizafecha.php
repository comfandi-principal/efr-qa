<?php
include("conecta.php");
session_start(); 

date_default_timezone_set("America/Lima");
$fechaact = date("Y-m-d H:i:s");
$cod = $_SESSION['cod'];

if(isset($_POST['ids']) && isset($_POST['fecha'])){
    $ids = mysqli_real_escape_string($conexion, $_POST['ids']);
    $fechafin = mysqli_real_escape_string($conexion, $_POST['fecha']);
    $fechaini = mysqli_real_escape_string($conexion, $_POST['fecha_anterior']);

    // Actualizar fecha
    $sql = "UPDATE solicitud SET fechasolicitud = '$fechafin' WHERE ids = '$ids'";
    if($conexion->query($sql)){
        // Registrar auditoría
        $sql1 = "INSERT INTO auditoria (ids, campo, valorini, valorfin, usuario, fecha) 
                 VALUES ('$ids', 'fechasolicitud', '$fechaini', '$fechafin', '$cod', '$fechaact')";
        $conexion->query($sql1);

        echo 'ok';
    } else {
        http_response_code(500);
        echo 'error';
    }
}
?>
