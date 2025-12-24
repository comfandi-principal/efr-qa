<?php

include("conecta.php");

$opcion = $_POST["idb"];
$cod = $_POST["cd"];


$result1 = $conexion ->query("SELECT CASE WHEN SUM(duracion) IS null THEN 0 
                                          ELSE SUM(duracion) END AS horas
                                FROM solicitud
                               WHERE beneficio = $opcion
                                 AND codigo = $cod
                                 AND SUBSTRING(fecha,1,7) = SUBSTRING(NOW(),1,7)");


$row1 = $result1->fetch_assoc();

echo $html = $row1 ['horas'];
 


?>
