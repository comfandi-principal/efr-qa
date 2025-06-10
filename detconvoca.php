<?php

include("conecta.php");

$opcion = $_POST["det"];


    $result1 = $conexion ->query("SELECT descripcion
                                    FROM combos
                                   WHERE detalle = '$opcion'");






while($row1 = $result1->fetch_assoc()){

     echo $html = $row1 ['descripcion'];
    
 }


?>
