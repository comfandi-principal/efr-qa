<?php


 include("conecta.php");

$act = "UPDATE combos SET estado = 0 WHERE idb = 33 AND fecha = CURDATE() ";
$results = $conexion ->query($act);




?>