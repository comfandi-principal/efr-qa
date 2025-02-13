<?php

include("conecta.php");

$opcion = $_POST["idb"];


$result2 = $conexion ->query("SELECT idb,beneficio,descripcion
								FROM beneficios
                               WHERE referencia = '$opcion'
                                 AND estado = 'A'
							   ORDER BY  beneficio asc");

echo $html = "<option value=''>Seleccione el beneficio</option>";

while($row2 = $result2->fetch_assoc()){

     echo $html = "<option value='".$row2 ['idb']."'>".$row2 ['beneficio']."</option>";
 }


?>
