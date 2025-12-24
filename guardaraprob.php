<?php
include("conecta.php");

$idc = $_POST['idc'];
$idb = $_POST['idb'];
$ciudad = $_POST['ciudad'];

$sql = "INSERT INTO aprobador (idc, idb, ciudad) VALUES ('$idc','$idb','$ciudad')";
if ($conexion->query($sql)) {
    header("Location: crudaprobadores.php");
} else {
    echo "Error: " . $conexion->error;
}
