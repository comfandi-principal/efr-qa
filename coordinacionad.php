<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT idj, descripcion as coordinacion
		                        FROM jeranquia
                               WHERE referencia = '$opcion'
                                 AND tipo = 4
							   ORDER BY  coordinacion asc");

echo $html = "<option value=''>Seleccione la coordinación</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['idj']."'>".$row1 ['coordinacion']."</option>";
 }


?>
