<?php

include("conecta.php");

$opcion = $_POST["codigo"];


$result1 = $conexion ->query("SELECT j.idj,j.descripcion,j.tipo,j.referencia,j1.descripcion nref
                                FROM jeranquia j
                                LEFT JOIN jeranquia j1 ON j.referencia = j1.idj  
                               WHERE j.idj = $opcion");


$row1 = $result1 -> num_rows;

$usuario = [];

if ($row1 > 0 ) {
        
    $usuario = $result1->fetch_array();
}

echo json_encode($usuario, JSON_UNESCAPED_UNICODE); 


?>
