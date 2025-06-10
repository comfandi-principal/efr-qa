<?php

include("conecta.php");

$opcion = $_POST["codigo"];


$result1 = $conexion ->query("SELECT idcb,b.beneficio,c.detalle,c.descripcion,c.estado,c.fecha,analista,analistac
                                FROM combos c
                                LEFT JOIN beneficios b ON c.idb = b.idb
                               WHERE c.idcb = $opcion");


$row1 = $result1 -> num_rows;

$usuario = [];

if ($row1 > 0 ) {
        
    $usuario = $result1->fetch_array();
}

echo json_encode($usuario, JSON_UNESCAPED_UNICODE); 


?>
