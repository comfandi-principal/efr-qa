<?php

include("conecta.php");

$opcion = $_POST["idb"];


if ($opcion == '33')
{
    $result1 = $conexion -> query ("SELECT j.idj as c1,j.descripcion as c2
                                      FROM combos c
                                      INNER JOIN jeranquia j ON c.detalle = j.idj
                                      WHERE c.idb = '$opcion'
                                        AND estado = 1
                                      ORDER BY j.descripcion ASC");
}
else if ($opcion == '96'){

  $result1 = $conexion ->query("SELECT idcb as c1,detalle as c2
                                    FROM combos
                                   WHERE idb = 0
                                     AND estado = 1
                                   ORDER BY detalle ASC");

}

else{

    $result1 = $conexion ->query("SELECT idcb as c1,detalle as c2
                                    FROM combos
                                   WHERE idb = '$opcion'
                                     AND estado = 1
                                   ORDER BY detalle ASC");

}

    





echo $html = "<option value='0'>Elija Opción</option>";

while($row1 = $result1->fetch_assoc()){

     echo $html = "<option value='".$row1 ['c1']."'>".$row1 ['c2']."</option>";
    
 }


?>
