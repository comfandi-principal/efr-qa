<?php

include("conecta.php");

$opcion = $_POST["codigo"];


$result1 = $conexion ->query("SELECT c.codigo, c.cedula,c.nombres,j4.idj AS idcar,
                                     j3.idj AS idcor,
                                     j2.idj AS idjef,
                                     j1.idj AS idger,
                                     j.idj AS iddir,
                                     c.estado,c.clave,c.tipo, 
                                     c1.nombres AS njefe,c.jefe,c.contrasena,
                                     cd.idc,c.correo,c.fingreso,c.aprobadorefr,c.menu
                                FROM colaboradores c 
                                LEFT JOIN jeranquia j ON c.direccion = j.idj
                                LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
                                LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
                                LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
                                LEFT JOIN jeranquia j4 ON c.codcargo = j4.idj
                                LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
                                LEFT JOIN ciudad cd ON c.ciudad = cd.idc
                               WHERE c.codigo = '$opcion'");


$row1 = $result1 -> num_rows;

$usuario = [];

if ($row1 > 0 ) {
        
    $usuario = $result1->fetch_array();
}

echo json_encode($usuario, JSON_UNESCAPED_UNICODE); 


?>
