<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT cedula,nombres
						        FROM colaboradores c
							   WHERE coordinacion = '$opcion'
								 AND tipo >= 2
								 AND estado = 'A'
							   ORDER BY nombres asc");

echo $html = "<option value=''>Seleccione el cargo</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['cedula']."'>".$row1 ['nombres']."</option>";
 }


?>
