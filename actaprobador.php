<?php
include("conecta.php");

$ida = $_POST['ida'];
$idc = $_POST['idc'];
$idb = $_POST['idb'];
$ciudad = $_POST['ciudad'];

$sql = "UPDATE aprobador SET idc='$idc', idb='$idb', ciudad='$ciudad' WHERE ida=$ida";
if ($conexion->query($sql)) {
    header("Location: crudaprobadores.php");
} else {
    echo "Error: " . $conexion->error;
}
