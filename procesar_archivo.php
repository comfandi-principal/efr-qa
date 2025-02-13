<?php

//error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];
 $cod = $_SESSION['cod'];

 if (!isset($rol)) {
	header("Location: login.php");
 }


// Verificamos si se ha enviado un archivo
if ($_FILES['archivo_csv']['error'] === UPLOAD_ERR_OK) {
    // Ruta temporal del archivo
    $ruta_temporal = $_FILES['archivo_csv']['tmp_name'];

    // Procesamos el archivo CSV
    if (($archivo = fopen($ruta_temporal, "r")) !== false) {
        // Suponiendo que el archivo tiene una estructura sencilla con valores separados por comas (CSV)
        // Puedes adaptar esta parte según el formato específico de tu archivo CSV y tu base de datos.

        // Limpiamos la tabla antes de actualizar para evitar duplicados

        $total_registros = 0;
        $registros_procesados = 0;

        while (($datos = fgetcsv($archivo, 1000, ";")) !== false) {
            $columna1 = $datos[0];
            $columna2 = $datos[1];
            $columna3 = $datos[2];
            $columna4 = $datos[3];
            $columna5 = $datos[4];
            $columna6 = $datos[5];
            $columna7 = $datos[6];
            $columna8 = $datos[7];
            $columna9 = $datos[8];
            $columna10 = $datos[9];
            $columna11 = $datos[10];
            $columna12 = $datos[11];
            $columna13 = $datos[12];
            $columna14 = $datos[13];
            $columna15 = $datos[14];
            $columna16 = $datos[15];
            $columna17 = $datos[16];
            $columna18 = $datos[17];
            $columna19 = $datos[18];

            // Escapamos los valores para evitar problemas de seguridad (asegúrate de limpiar los datos adecuadamente)
            $columna1 = $conexion->real_escape_string($columna1);
            $columna2 = $conexion->real_escape_string($columna2);
            $columna3 = $conexion->real_escape_string($columna3);
            $columna4 = $conexion->real_escape_string($columna4);
            $columna5 = $conexion->real_escape_string($columna5);
            $columna6 = $conexion->real_escape_string($columna6);
            $columna7 = $conexion->real_escape_string($columna7);
            $columna8 = $conexion->real_escape_string($columna8);
            $columna9 = $conexion->real_escape_string($columna9);
            $columna10 = $conexion->real_escape_string($columna10);
            $columna11 = $conexion->real_escape_string($columna11);
            $columna12 = $conexion->real_escape_string($columna12);
            $columna13 = $conexion->real_escape_string($columna13);
            $columna14 = $conexion->real_escape_string($columna14);
            $columna15 = $conexion->real_escape_string($columna15);
            $columna16 = $conexion->real_escape_string($columna16);
            $columna17 = $conexion->real_escape_string($columna17);
            $columna18 = $conexion->real_escape_string($columna18);
            $columna19 = $conexion->real_escape_string($columna19);

            if ($columna1 == 'I' OR $columna1 == 'A') {
                    $sql_actualizar = "UPDATE colaboradores SET estado = '$columna1' where codigo = $columna2";
                    $conexion->query($sql_actualizar);
                }
            elseif ($columna1 >= 1 && $columna3 == ''){
                $sql_actualizar = "UPDATE colaboradores SET jefe = '$columna1' where codigo = $columna2";
                $conexion->query($sql_actualizar);
                }
            elseif ($columna1 >= 1 && $columna3 == 'C'){
                $sql_actualizar = "UPDATE colaboradores SET codigo = '$columna1' where codigo = $columna2";
                $conexion->query($sql_actualizar);

                $sql_actualizar1 = "UPDATE solicitud SET codigo = '$columna1' where codigo = $columna2";
                $conexion->query($sql_actualizar1);
               }
            elseif ($columna13 == 'A' || $columna13 == 'I'){
                echo $sql_insertar = "INSERT INTO colaboradores (codigo, cedula, nombres, cargo, direccion, gerencia, jefatura, 
                                                              coordinacion, clave, tipo, fecha, codcargo, estado, aprobadorefr, 
                                                              jefe, contrasena, ciudad, fingreso, correo) 
                                                      VALUES ('$columna1','$columna2','$columna3','$columna4','$columna5','$columna6',
                                                              '$columna7','$columna8','$columna9','$columna10','$columna11','$columna12',
                                                              '$columna13','$columna14','$columna15','$columna16','$columna17','$columna18',
                                                              '$columna19')";
                $conexion->query($sql_insertar);
                if (!$result = $conexion->query($sql_insertar))
      {
                  echo "Error: (" . $conexion->errno . ") " . $conexion->error;
                  ?>
                    <script>
                        alert('Error');
                    </script>
                    
                  <?php
      }


               }


            $total_registros++;
            $registros_procesados++;

          

            // Agregamos un pequeño retardo para simular el procesamiento
            usleep(100000);
        }

        // Cerramos la conexión y el archivo
        fclose($archivo);
        $conexion->close();


         echo "Archivo cargado y base de datos actualizada correctamente...";      
      

    
    } else {
        echo "Error al abrir el archivo CSV.";
    }
} else {
    echo "Error al subir el archivo.";
}  

?>
