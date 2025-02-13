<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT idj,descripcion as cargo
			                    FROM jeranquia
                               WHERE referencia like '$opcion%'
							   ORDER BY cargo asc");

echo $html = "<option value=''>Seleccione el cargo</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['idj']."'>".$row1 ['cargo']."</option>";
 }


?>
