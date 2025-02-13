<?php

include("conecta.php");

$idb = $_POST["idb"];
$codigo = $_POST["cod"];

if ($idb == 29) {

    $result1 = $conexion ->query("SELECT count(*) AS tot
                                    FROM solicitud
                                WHERE beneficio = $idb
                                    AND codigo = $codigo
                                    AND estado <> 'R'");
}
else if ($idb == 28)
{

    $result1 = $conexion ->query("SELECT TIMESTAMPDIFF(SECOND,DATE_FORMAT(NOW(), '%Y-%m-%d %h:%m:%S'), max(fechasolicitud)) AS tot
                                    FROM solicitud
                                   WHERE beneficio = $idb
                                     AND codigo = $codigo
                                     AND estado <> 'R'
                                     AND TIMESTAMPDIFF(DAY, fechasolicitud, CURDATE()) < 365");
}
else if ($idb == 30 || $idb == 32)
{
    $docben = $_POST["docben"];

    $result1 = $conexion ->query("SELECT IFNULL(ABS(TIMESTAMPDIFF(MINUTE,CURDATE(), fechasolicitud)), 0) AS tot
                                    FROM solicitud
                                   WHERE beneficio = $idb
                                     AND docben = $docben
                                     AND codigo = $codigo
                                     AND estado <> 'R'
                                     AND TIMESTAMPDIFF(DAY, fechasolicitud, CURDATE()) < 365");
}



while($row1 = $result1->fetch_assoc()){

    $tot =  $row1 ['tot'];
    if ($tot > 0 && $tot < 1)
    {
        $tot = 1;
    } 
    echo $html = $tot;
 }


?>
