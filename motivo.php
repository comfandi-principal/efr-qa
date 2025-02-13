<?php

include("conecta.php");

$opcion = $_POST["idb"];


$result2 = $conexion ->query("SELECT idcb,detalle,descripcion
							    FROM combos
                               WHERE idb = '$opcion'
							   ORDER BY  detalle asc");

echo $html = "<option value=''>Seleccione motivo</option>";

while($row2 = $result2->fetch_assoc()){

     echo $html = "<option value='".$row2 ['idb']."'>".$row2 ['detalle']."</option>";
 }


?>
