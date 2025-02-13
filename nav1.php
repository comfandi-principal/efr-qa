
<?php

include("conecta.php");
include ("csrf.php");

// Consulta días festivos
$result = $conexion->query("SELECT idd,fecha FROM festivos ORDER BY idd asc");

$festivos = array();

while($row = $result->fetch_assoc()){ 
  $festivos[] = $row['fecha'];
}


$d = '20';

// Definimos los días festivos
//$festivos = array('01-01','06-01','19-03','01-05','22-05','12-06','19-06','03-07','20,07','15-08',
//                  '12-10','01-11','06-12','08-12','25-12');


// Definimos la fecha
$fecha = '2023-05-01';

// Definimos el valor a sumar
$valor_sumar = $d;


// Creamos una variable para controlar los días
$dias = 0;

// Comprobamos que la fecha suministrada sea válida
if (checkdate(substr($fecha, 5, 2), substr($fecha, 8, 2), substr($fecha, 0, 4))) {

    // Hacemos un bucle para sumar los días
    while ($dias < $valor_sumar) {

        // Sumamos un día
        $fecha = date('Y-m-d', strtotime($fecha . ' +1 day'));

        // Comprobamos si el día es domingo o festivo
        if (!in_array(date('d-m', strtotime($fecha)), $festivos) && date('w', strtotime($fecha)) != 0 && date('w', strtotime($fecha)) != 6) {
            // Si no es domingo ni festivo aumentamos los días
            echo $fecha;
            echo "<br>";
            $dias++;
        }
    }
    //echo $fecha;
}
?>
  