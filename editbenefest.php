<?php

include("conecta.php");

$opcion = $_POST["idb"];

$resulte = $conexion -> query ("SELECT estado,referencia FROM beneficios WHERE idb = $opcion");
$rowe = $resulte -> fetch_assoc();
$estado = $rowe['estado'];
$ref = $rowe['referencia'];

if ($estado == 'A') {
    $est = 'I';
}
else{
    $est = 'A';
}

$resultup = $conexion -> query ("UPDATE beneficios SET estado = '$est' WHERE idb = $opcion");


$result2 = $conexion ->query("SELECT idb,beneficio,
                                     CASE WHEN estado = 'A' THEN 'Activo'
                                          WHEN estado = 'I' THEN 'Inactivo' END AS estado
								FROM beneficios
                               WHERE referencia = $ref
					           ORDER BY  beneficio asc");


while($row2 = $result2->fetch_assoc()){

    echo $html ="<div class='form-check'>
                 <input class='form-check-input' type='radio' name='beneficio' 
                    id='beneficio' value='{$row2['idb']}'>
                 <label class='form-check-label' style='width: 560px;' for='beneficio'>{$row2['beneficio']}
                 </label>
                 <label class='form-check-label' for='beneficio'>{$row2['estado']}
                 </label>
                 </div>";

 }


?>
