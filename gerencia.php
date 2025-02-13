<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT distinct(gerencia) gerencia
							    FROM colaboradores
                               WHERE direccion = '$opcion'
							   ORDER BY  gerencia asc");

echo $html = "<option value=''>Seleccione gerencia</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['gerencia']."'>".$row1 ['gerencia']."</option>";
 }


?>
