<?php

include("conecta.php");

$opcion = $_POST["codigo"];
$e  = $_POST["e"];


if ($e == 1) {
    $result1 = $conexion ->query("SELECT s.codigo,c.nombres,j.descripcion AS ncargo,plazact,salarioact,tipocont,jornadact,cb.req,
                                         j1.descripcion AS ncargon,cb.salarion,cb.jornada,cb.tplaza,cb.motivo,s.estado,tprevio,
                                         concepto,cb.teletrabajo,
                                         CASE WHEN s.estado = 'P' THEN 'Pendiente'
                                              WHEN s.estado = 'T' THEN 'Pendiente'
                                              WHEN s.estado = 'C' THEN 'Proceso'
                                              WHEN s.estado = 'A' THEN 'Aprobado'
                                              WHEN s.estado = 'R' THEN 'Rechazado' END nestado,
                                              CONCAT(c.cedula,'@comfandi.com.co') analistac,s.ids,resfinal
                                   FROM solicitud s 
                                  INNER JOIN colaboradores c ON s.codigo = c.codigo
                                  LEFT JOIN jeranquia j ON c.cargo = j.idj
                                  LEFT JOIN convocatorias cv ON s.ids = cv.ids
                                  LEFT JOIN combos cb ON s.escolaridad = cb.detalle
                                  LEFT JOIN jeranquia j1 ON cb.detalle = j1.idj
                                  WHERE s.ids = '$opcion'");
}
else {


$result1 = $conexion ->query("SELECT s.codigo,c.nombres,c.cargo,j.descripcion AS ncargo,cb.req,cb.salarion,
                                     cb.jornada,cb.tplaza,cb.motivo,cb.teletrabajo,j1.descripcion AS cargon
                                FROM solicitud s
                               INNER JOIN colaboradores c ON s.codigo = c.codigo
                               INNER JOIN jeranquia j ON c.cargo = j.idj
                               INNER JOIN combos cb ON s.escolaridad = cb.detalle
                               INNER JOIN jeranquia j1 ON cb.detalle = j1.idj
                               WHERE s.ids =  '$opcion'");

}

$row1 = $result1 -> num_rows;

$usuario = [];

if ($row1 > 0 ) {
        
    $usuario = $result1->fetch_array();
}

echo json_encode($usuario, JSON_UNESCAPED_UNICODE); 


?>
