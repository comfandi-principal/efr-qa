<?php

include("conecta.php");

$opcion = $_POST["idb"];


$result3 = $conexion ->query("SELECT idb,descripcion
															 FROM beneficios
                              WHERE idb = '$opcion'");

$row3 = $result3->fetch_assoc();

echo $html = $row3 ['descripcion'];




?>
