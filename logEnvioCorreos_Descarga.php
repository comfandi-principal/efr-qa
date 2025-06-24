<?php

date_default_timezone_set('America/Bogota'); 
session_start();

$horaActual = date('Y-m-d H:i:s', time()); 

require_once("conecta.php");
require_once('Actions/Crud_EnvioCorreo.php');

$crud = new CrudLogEnvioCorreo($conexion);

$listaIntentos=$crud->listarTodo();

header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
header('Content-Disposition: attachment; filename=Reporte_General_Correos_Enviados_'.$horaActual.'.xls');
$rol = $_SESSION['rol'];

if ($rol == 2) {
?>

<html>
    <body>
        <h1 style="color:rgb(18, 158, 223);">Reporte General correos enviados <?php print($horaActual)?></h1>
   
                        
                                                    <table class="preview-table">
                                                        <tbody>
                                                            <tr>
                                                                <th style="text-align: center !important">codigo</th>
                                                                <th style="text-align: center !important">cedula</th>
                                                                <th style="text-align: center !important">nombres</th>
                                                                <th style="text-align: center !important">cargo</th>
                                                                <th style="text-align: center !important">fecha</th>
                                                                <th style="text-align: center !important">estado</th>
                                                                <th style="text-align: center !important">detalle</th>
                                                            </tr>
                                                        </tbody>
                                                        <?php
                                                        foreach ($listaIntentos as $intentos):
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <?php echo $intentos['codigo'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['cedula'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['nombres'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['cargo'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['fecha_envio'] ?>
                                                            </td>
                                                            <td>
                                                                <?php  echo  $intentos['estado_envio'] == 'Enviado' ?  "<span style='color:green'>Enviado</span>" 
                                                                : "<span style='color:red'>Fallido</span>" 
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['detalle'] ?>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach ?>
                                                    </table>
                                              
    </body>
    </html>
        <?php
} else {
    header('location: login.php');
}
?>