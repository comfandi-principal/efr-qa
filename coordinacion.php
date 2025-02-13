<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT distinct(coordinacion) coordinacion
		                        FROM colaboradores
                               WHERE jefatura = '$opcion'
							   ORDER BY  coordinacion asc");

echo $html = "<option value=''>Seleccione la coordinación</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['coordinacion']."'>".$row1 ['coordinacion']."</option>";
 }


?>
