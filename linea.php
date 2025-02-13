<?php

include("conecta.php");

$opcion = $_POST["idb"];


    $result1 = $conexion ->query("SELECT idcb,detalle
                                    FROM combos
                                   WHERE idb = '$opcion'
                                     AND estado = 1
                                   ORDER BY detalle ASC");





echo $html = "<option value='0'>Elija Opción</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['idcb']."'>".$row1 ['detalle']."</option>";
    
 }


?>
