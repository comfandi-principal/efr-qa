<?php
include("conecta.php");

$ida = $_GET['ida'];
$sql = "DELETE FROM aprobador WHERE ida=$ida";

if ($conexion->query($sql)) {
    header("Location: crudaprobadores.php");
    exit;
} else {
    echo "Error: " . $conexion->error;
}
