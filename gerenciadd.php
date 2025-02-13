<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT idj,descripcion as gerencia
							    FROM jeranquia
                               WHERE referencia = '$opcion'
                                 AND tipo = 2
							   ORDER BY  gerencia asc");

echo $html = "<option value=''>Seleccione gerencia</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['idj']."'>".$row1 ['gerencia']."</option>";
 }


?>
