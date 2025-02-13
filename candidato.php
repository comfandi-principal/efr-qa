<?php

include("conecta.php");

$opcion = $_POST["codigo"];
$e  = $_POST["e"];


if ($e == 1) {
    $result1 = $conexion ->query("SELECT c.codigo,cedula,nombres,j.descripcion ncargo,
                                         plazact,salarioact,tipocont,jornadact,req,cv.cargo,j1.descripcion ncargon,salarion,
                                         jornada,tplaza,cv.motivo,tprevio,concepto,cv.fecha,c.correo,cv.resfinal,cv.link,
                                         CASE WHEN s.estado = 'P' THEN 'Pendiente'
                                              WHEN s.estado = 'T' THEN 'Pendiente'
                                              WHEN s.estado = 'A' THEN 'Aprobado'
                                              WHEN s.estado = 'R' THEN 'Rechazado' END nestado,retroalimentacion,teletrabajo,
                                              CONCAT(s.analistac,'@comfandi.com.co') analistac
                                    FROM colaboradores c
                                   INNER JOIN jeranquia j ON c.cargo = j.idj
                                   INNER JOIN solicitud s ON c.codigo = s.codigo
                                   INNER JOIN convocatorias cv ON s.ids = cv.ids
                                   INNER JOIN jeranquia j1 ON cv.cargo = j1.idj
                                   WHERE s.ids = '$opcion'");
}
else {


$result1 = $conexion ->query("SELECT codigo,cedula,nombres,cargo,j.descripcion ncargo
                                FROM colaboradores c
                               INNER JOIN jeranquia j ON c.cargo = j.idj
                               WHERE c.codigo = '$opcion'");

}

$row1 = $result1 -> num_rows;

$usuario = [];

if ($row1 > 0 ) {
        
    $usuario = $result1->fetch_array();
}

echo json_encode($usuario, JSON_UNESCAPED_UNICODE); 


?>
