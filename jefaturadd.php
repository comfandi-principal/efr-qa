<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT idj,descripcion jefatura
								FROM jeranquia
                               WHERE referencia = '$opcion'
                                AND tipo = 3 
							   ORDER BY  jefatura asc");

echo $html = "<option value=''>Seleccione la jefatura</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['idj']."'>".$row1 ['jefatura']."</option>";
 }


?>
