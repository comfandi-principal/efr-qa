<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT distinct(cargo) cargo
			                    FROM colaboradores
                               WHERE direccion like '$opcion%'
							   ORDER BY cargo asc");

echo $html = "<option value=''>Seleccione el cargo</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['cargo']."'>".$row1 ['cargo']."</option>";
 }


?>
