<?php

include("conecta.php");

$opcion = $_POST["idj"];


$result1 = $conexion ->query("SELECT distinct(jefatura) jefatura
								FROM colaboradores
                               WHERE gerencia = '$opcion'
							   ORDER BY  jefatura asc");

echo $html = "<option value=''>Seleccione la jefatura</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['jefatura']."'>".$row1 ['jefatura']."</option>";
 }


?>
