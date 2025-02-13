<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT DISTINCT(c.cargo),j.descripcion as cargo
								FROM colaboradores c
							   INNER JOIN jeranquia j ON c.cargo = j.idj
							   ORDER BY  descripcion asc");

echo $html = "<option value=''>Seleccione el cargo</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['idj']."'>".$row1 ['cargo']."</option>";
 }


?>
