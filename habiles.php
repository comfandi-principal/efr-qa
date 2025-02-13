
<?php


include("conecta.php");
include ("csrf.php");

$fecha = $_POST["fecha"];
$valor_sumar = $_POST["v"];




    // Consulta días festivos
    $result = $conexion->query("SELECT idd,fecha FROM festivos ORDER BY idd asc");

    $festivos = array();

    while($row = $result->fetch_assoc()){ 
      $festivos[] = $row['fecha'];
    }

   
    // Creamos una variable para controlar los días
    $dias = 1;

    // Comprobamos que la fecha suministrada sea válida
    if (checkdate(substr($fecha, 5, 2), substr($fecha, 8, 2), substr($fecha, 0, 4))) {

        // Hacemos un bucle para sumar los días
        while ($dias < $valor_sumar) {

            // Sumamos un día
            $fecha = date('Y-m-d', strtotime($fecha . ' +1 day'));

            // Comprobamos si el día es domingo o festivo
            if (!in_array(date('d-m', strtotime($fecha)), $festivos) && date('w', strtotime($fecha)) != 0 && date('w', strtotime($fecha)) != 6) {
                // Si no es domingo ni festivo aumentamos los días
               
                $dias++;
            }
        }
        echo $html = "<option value='".$fecha."'>".$fecha."</option>";

    }





?>
  