<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

session_start();
error_reporting(0);
include("conecta.php");

$conexion->set_charset("utf8mb4");

header("Content-Type: text/html; charset=UTF-8");

$sql = "SELECT c.codigo,c.nombre,c.cencos,
                COUNT(CASE WHEN nc.motivo NOT IN (1,6) THEN 1 END) AS prorrogas,
                MAX(nc.fechainicio) AS ultima_fechainicio,
                MAX(nc.fechafin) AS ultima_fechafin,
                c.codcargo,c.nomcargo,c.tipo_contrato,c.nombre_tipo_contrato,
                c.motivopro,c.motivoprorroga,c.sodcond,c.nomsod,
                c.codjefe,c.jefenom,c.direccion,c.gerencia,c.jefatura,c.coord,c.punto,
                c.dependencia,c.tipoplaza,c.nomplanta,fechavenplanta,
                CONCAT(cb.cedula,'@comfandi.com.co') AS correo
          FROM contratos c
          INNER JOIN novedadcontrato nc ON c.codigo = nc.codigo
          INNER JOIN colaboradores cb ON c.codjefe = cb.codigo
          GROUP BY c.codigo, c.nombre, c.cencos, c.codcargo, c.nomcargo,
         c.tipo_contrato, c.nombre_tipo_contrato, c.motivopro,
         c.motivoprorroga, c.sodcond, c.nomsod, c.codjefe, c.jefenom,
         c.direccion, c.gerencia, c.jefatura, c.coord, c.punto,
         c.dependencia, c.tipoplaza, c.nomplanta, c.fechavenplanta, cb.cedula
        HAVING MAX(nc.fechafin) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 2 MONTH)";

$result = $conexion->query($sql);

// Agrupar resultados por jefe
$jefes = [];
while ($row = $result->fetch_assoc()) {
    $row = array_map(fn($v) => $v !== null ? utf8_encode($v) : $v, $row);

    $codjefe = $row['codjefe'];
    $jefes[$codjefe]['nombre']   = $row['jefenom'];
    $jefes[$codjefe]['correo']   = $row['correo'];
    $jefes[$codjefe]['empleados'][] = $row;
}

if (empty($jefes)) {
    die("No se encontraron contratos próximos a vencer.");
}

setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'spanish');

foreach ($jefes as $codjefe => $data) {
    $jefenom   = $data['nombre'];
    $correo    = $data['correo'];
    $empleados = $data['empleados'];

    // --- Obtener meses únicos de ultima_fechafin ---
    $meses = [];
    foreach ($empleados as $row) {
        if (!empty($row['ultima_fechafin'])) {
            $mes = strftime("%B", strtotime($row['ultima_fechafin']));
            $mes = ucfirst($mes);
            if (!in_array($mes, $meses)) {
                $meses[] = $mes;
            }
        }
    }
    $meses_texto = implode(", ", $meses);

    $anio = date("Y");

    // 🔹 Mes actual en español (sin depender de setlocale)
    $meses_array = [
        "01"=>"Enero","02"=>"Febrero","03"=>"Marzo","04"=>"Abril",
        "05"=>"Mayo","06"=>"Junio","07"=>"Julio","08"=>"Agosto",
        "09"=>"Septiembre","10"=>"Octubre","11"=>"Noviembre","12"=>"Diciembre"
    ];
    $mes = $meses_array[date("m")];


    
    // --- Construcción de tabla con diseño ---
    echo $tabla = "
    <table style='border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 13px;'>
        <thead>
            <tr style='background-color: #004080; color: #ffffff; text-align: center;'>
                <th style='border: 1px solid #000; padding: 8px;'>Código</th>
                <th style='border: 1px solid #000; padding: 8px;'>Nombre</th>
                <th style='border: 1px solid #000; padding: 8px;'>Cenco</th>
                <th style='border: 1px solid #000; padding: 8px;' colspan='2'>Cargo</th>
                <th style='border: 1px solid #000; padding: 8px;' colspan='2'>Tipo Contrato</th>
                <th style='border: 1px solid #000; padding: 8px;'>Prórrogas</th>
                <th style='border: 1px solid #000; padding: 8px;'>Última Fecha Inicio</th>
                <th style='border: 1px solid #000; padding: 8px;'>Última Fecha Fin</th>
                <th style='border: 1px solid #000; padding: 8px;' colspan='2'>Sociedad</th>
                <th style='border: 1px solid #000; padding: 8px;'>CodJefe</th>
                <th style='border: 1px solid #000; padding: 8px;'>Jefe</th>
                <th style='border: 1px solid #000; padding: 8px;'>Dirección</th>
                <th style='border: 1px solid #000; padding: 8px;'>Gerencia</th>
                <th style='border: 1px solid #000; padding: 8px;'>Jefatura</th>
                <th style='border: 1px solid #000; padding: 8px;'>Coordinación</th>
                <th style='border: 1px solid #000; padding: 8px;'>Punto</th>
                <th style='border: 1px solid #000; padding: 8px;'>Dependencia</th>
                <th style='border: 1px solid #000; padding: 8px;'>Tipo Plaza</th>
                <th style='border: 1px solid #000; padding: 8px;'>Plaza</th>
                <th style='border: 1px solid #000; padding: 8px;'>Fechaven Planta</th>
            </tr>
        </thead>
        <tbody>
    ";

    foreach ($empleados as $i => $row) {
        $bgcolor = ($i % 2 == 0) ? "#f9f9f9" : "#ffffff"; 
        $tabla .= "
        <tr style='background-color: $bgcolor; text-align: left;'>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['codigo']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['nombre']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['cencos']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['codcargo']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['nomcargo']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['tipo_contrato']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['nombre_tipo_contrato']}</td>
            <td style='padding:6px; border:1px solid #ddd; text-align:center;'>{$row['prorrogas']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['ultima_fechainicio']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['ultima_fechafin']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['sodcond']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['nomsod']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['codjefe']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['jefenom']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['direccion']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['gerencia']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['jefatura']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['coord']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['punto']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['dependencia']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['tipoplaza']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['nomplanta']}</td>
            <td style='padding:6px; border:1px solid #ddd;'>{$row['fechavenplanta']}</td>
        </tr>";
    }

    $tabla .= "</tbody></table>";

    // Mensaje correo
    
    $mensaje = '<img src="assets/img/encabezamail.png" alt="Encabezado" style="width: 100%; max-width: 600px; margin-bottom: 20px;"><br><br>
    <p style="font-family: Arial, sans-serif; font-size: 14px;">
        Cordial saludo, Estimado(a) <b>$jefenom</b>,
    </p>
    <p style="font-family: Arial, sans-serif; font-size: 14px;">
        En atención a la planeación y gestión contractual, nos permitimos remitir el detalle de los contratos cuyo vencimiento se producirá en el(los) mes(es) de <b>$meses_texto</b> 
        con el fin de que se adelanten las gestiones necesarias para la creación de las requisiciones de prórroga correspondientes.
    </p>
    <p style="font-family: Arial, sans-serif; font-size: 14px;">
       De igual manera, se recuerda que, conforme a la normativa vigente, <b>los colaboradores en misión que cumplan un (1) año de antigüedad 
       por empresa temporal deberán ser retirados</b>, tomando como referencia la fecha efectiva de ingreso.
    </p>
    <p style="font-family: Arial, sans-serif; font-size: 14px;">
    Tener presente que la fecha máxima para el reporte de requisiciones es el 15 de $mes de $anio, con el fin de garantizar la notificación oportuna 
    a la empresa temporal o a Nómina Comfandi, según corresponda, y así evitar afectaciones en el pago de los salarios de los colaboradores.
    </p>
    <p style="font-family: Arial, sans-serif; font-size: 14px;">
    Asimismo, les recordamos que las novedades de traslados (ubicación o cargo), promociones, adición de horas, cambios de jornada, doble acción, 
    turnos adicionales, entre otras, que se reporten después de estos vencimientos no serán tramitadas en el mes correspondiente debido al cierre de Nómina.
    </p>
    $tabla
    <br>
    <p style="font-family: Arial, sans-serif; font-size: 14px; color: #555;">
        <b>Tener en cuenta que los datos de la tabla pueden copiarse directamente en Excel para facilitar su manipulación y análisis.</b>
    </p>
    <br>
    <br>
    <p style="font-family: Arial, sans-serif; font-size: 14px;">
    Muchas gracias por su atención y gestión oportuna.
    </p>
    <p style="font-family: Arial, sans-serif; font-size: 12px; color: #555;">
        Este es un correo automático del sistema efr.<br>
        Por favor no responda a este mensaje.
    </p>
    
    <br><br>                                     
    <img src=cid:firma><br><br>';

    //envio de correo

   $mail = new PHPMailer(true);

   try {
        $mail->SMTPDebug = 0;
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host = '10.5.100.18';
        $mail->SMTPAuth = false;
        $mail->Port = 25;
        $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
        $mail->addAddress($correo);
        $mail->addCC('claudiarojas@comfandi.com.co');
        $mail->isHTML(true);
        $mail->Subject = 'Vencimientos contratos';
        $mail->addEmbeddedImage('assets/img/firma.jpg', 'firma');

        $mail->Body = $mensaje;

        $mail->send();
        exit;
   } catch (Exception $e) {
    echo "<p>Error al enviar el correo: {$mail->ErrorInfo}</p>";
   }
}
?>
