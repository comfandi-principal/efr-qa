<?php
error_reporting(0);
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");
$cli = $_SESSION['cli'];
$rol = $_SESSION['rol'];
$cod = $_SESSION['cod'];
$clv = $_SESSION['clv'];

if (!isset($cli)) {
    header("Location: login.php");
}

$fecha1 = mysqli_real_escape_string($conexion, (strip_tags($_POST["fecha1"], ENT_QUOTES)));
$fecha2 = mysqli_real_escape_string($conexion, (strip_tags($_POST["fecha2"], ENT_QUOTES)));
$cedula = isset($_POST["cedula"]) ? mysqli_real_escape_string($conexion, (strip_tags($_POST["cedula"], ENT_QUOTES))) : "";
$nombre = isset($_POST["nombre"]) ? mysqli_real_escape_string($conexion, (strip_tags($_POST["nombre"], ENT_QUOTES))) : "";

if ($fecha2 <> "") {

    if ($clv == 2) {
        // Construir la consulta base
        $sql = "SELECT ids,s.codigo,c.cedula,c.nombres,c.direccion,j.descripcion ndireccion,c.gerencia,j1.descripcion ngerencia,c.jefatura,j2.descripcion njefatura,c.coordinacion,j3.descripcion ncoordinacion,c.cargo,j4.descripcion ncargo,b.beneficio grupo,
                  b1.beneficio,s.fecha,'' AS duracion, 
                  CASE when s.beneficio = '16' then concat(cb2.detalle,' - ',substring(s.observacion,5,length(s.observacion)))
                      else limpia(observacion) end as OBSERVACION,fechasolicitud,
                  c2.nombres lider,c1.nombres autoriza,fechaaprob,cb.detalle frecuencia,s.estado,calificacion,limpia(observacion1) AS OBSERVACION1,
                  limpia(observacion2) AS OBSERVACION2,s.docben,s.beneficiario,cb1.detalle,s.duracion AS edad,cd.descripcion AS nciudad,
                  montura,lentes,c.ubicacion
             FROM solicitud s
            INNER JOIN beneficios b ON s.grupo = b.idb
            INNER JOIN beneficios b1 ON s.beneficio = b1.idb
             LEFT JOIN colaboradores c ON s.codigo = c.codigo
             LEFT JOIN ciudad cd ON c.ciudad = cd.idc
             LEFT JOIN jeranquia j ON c.direccion = j.idj
             LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
             LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
             LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
             LEFT JOIN jeranquia j4 ON c.cargo = j4.idj
             LEFT JOIN colaboradores c1 ON s.autoriza = c1.codigo
             LEFT JOIN colaboradores c2 ON s.aprobador = c2.cedula
             LEFT JOIN combos cb ON s.frecuencia = cb.idcb
             LEFT JOIN combos cb1 ON s.escolaridad = cb1.idcb
             LEFT JOIN combos cb2 ON s.observacion = cb2.idcb and s.beneficio = cb2.idb
            WHERE SUBSTRING(s.fechasolicitud,1,10) BETWEEN '$fecha1' AND '$fecha2'
              AND c.ciudad NOT IN (2)
              AND s.beneficio in (28,29,30,31,32)";

        // Añadir filtros opcionales
        if (!empty($cedula)) {
            $sql .= " AND c.cedula LIKE '%$cedula%'";
        }
        if (!empty($nombre)) {
            $sql .= " AND c.nombres LIKE '%$nombre%'";
        }

        $result = $conexion->query($sql);
    } else {
        // Construir la consulta base
        $sql = "SELECT ids,s.codigo,c.cedula,c.nombres,c.direccion,j.descripcion ndireccion,c.gerencia,j1.descripcion ngerencia,c.jefatura,
                   j2.descripcion njefatura,c.coordinacion,j3.descripcion ncoordinacion,c.cargo,j4.descripcion ncargo,b.beneficio grupo,
                   b1.beneficio,s.fecha,
                      CASE WHEN s.beneficio in (28,29,30,31,32) THEN '' ELSE concat(duracion,' ',unidadmedida) END AS duracion,
                      CASE when s.beneficio = '16' then concat(cb2.detalle,' - ',substring(s.observacion,5,length(s.observacion)))
                           else limpia(observacion) end as observacion,fechasolicitud,
                      c2.nombres lider,c1.nombres autoriza,fechaaprob,cb.detalle frecuencia,s.estado,calificacion,limpia(observacion1) AS OBSERVACION1,
                      limpia(observacion2) AS OBSERVACION2,s.docben,s.beneficiario,cb1.detalle,
                      CASE WHEN s.beneficio in (28,29,30,31,32) THEN s.duracion ELSE '' END AS edad,cd.descripcion AS nciudad,montura,lentes,c.ubicacion
                 FROM solicitud s
                INNER JOIN beneficios b ON s.grupo = b.idb
                INNER JOIN beneficios b1 ON s.beneficio = b1.idb
                 LEFT JOIN colaboradores c ON s.codigo = c.codigo
                 LEFT JOIN ciudad cd ON c.ciudad = cd.idc
                 LEFT JOIN jeranquia j ON c.direccion = j.idj
                 LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
                 LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
                 LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
                 LEFT JOIN jeranquia j4 ON c.cargo = j4.idj
                 LEFT JOIN colaboradores c1 ON s.autoriza = c1.codigo
                 LEFT JOIN colaboradores c2 ON s.aprobador = c2.cedula
                 LEFT JOIN combos cb ON s.frecuencia = cb.idcb
                 LEFT JOIN combos cb1 ON s.escolaridad = cb1.idcb
                 LEFT JOIN combos cb2 ON s.observacion = cb2.idcb and s.beneficio = cb2.idb
                WHERE SUBSTRING(s.fechasolicitud,1,10) BETWEEN '$fecha1' AND '$fecha2'";

        // Añadir filtros opcionales
        if (!empty($cedula)) {
            $sql .= " AND c.cedula LIKE '%$cedula%'";
        }
        if (!empty($nombre)) {
            $sql .= " AND c.nombres LIKE '%$nombre%'";
        }

        $result = $conexion->query($sql);
    }

    $arreglo = array();
    while ($row = $result->fetch_assoc()) {
        $arreglo[] = $row;
    }
    $fecha = date('dmY');
    $fechaExport = date('d-m-Y_H-m-s');
    $filename = "reportes/" . $fechaExport . "_beneficios.csv"; //le doy un nombre al archivo

    file_put_contents($filename, ""); //creamos el archivo
    $cab = "IDS;CODIGO;CEDULA;NOMBRES;DIRECCION;NDIRECCION;GERENCIA;NGERENCIA;JEFATURA;NJEFATURA;COORDINACION;NCOORDINACION;CARGO;NCARGO;GRUPO;BENEFICIO;FECHA;DURACION;OBSERVACION;FECHASOLICITUD;LIDER;AUTORIZO;FECHAAPROBACION;FRECUENCIA;ESTADO;CALIFICACION;OBSERVACION1;OBSERVACION2;DOCBENEFICIARIO;BENEFICIARIO;ESCOLARIDAD;EDAD;CIUDAD;MONTURA;LENTES;UBICACION";
    file_put_contents($filename, $cab, FILE_APPEND);
    file_put_contents($filename, PHP_EOL, FILE_APPEND); //agrego un salto de linea
    for ($i = 0; $i < count($arreglo); $i++) {
        file_put_contents($filename, implode(";", $arreglo[$i]), FILE_APPEND); //escribo en el archivo separando el arreglo con comas
        file_put_contents($filename, PHP_EOL, FILE_APPEND); //agrego un salto de linea
    }

    if (file_exists($filename)) { //verifico que el archivo haya sido creado
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($filename));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filename));
        ob_clean();
        flush();
        readfile($filename);
    } else {
        //en caso no se haya creado el archivo, muestro un mensaje
        echo "Hubo un error al momento de crear el archivo, verifique los permisos de las carpetas del servidor.";
    }
} //end if

?>
<!DOCTYPE html>
<html lang="es" dir="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Exportar gestión efr</title>

    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/navbar-top-fixed.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

    <canvas class="my-4 w-100" width="900" height="100"></canvas>

    <style media="screen">
        footer {
            position: fixed;
            height: 100px;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-default navbar-fixed-top">
    <?php include('nav.php'); ?>
</nav>

<h2 class="text-center">Gestión de beneficios efr</h2>
<br>

<form class="form-inline" method="POST">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-2 col-sm-offset-1">
                <label>Fecha inicial</label>
                <input name="fecha1" type="date" class="form-control form-control-sm"
                       value="<?php if (isset($fecha1)) {
                           echo $fecha1;
                       } ?>" required>
            </div>

            <div class="col-sm-2 col-sm-offset-1">
                <label>Fecha final</label>
                <input name="fecha2" type="date" class="form-control form-control-sm"
                       value="<?php if (isset($fecha2)) {
                           echo $fecha2;
                       } ?>" required>
            </div>
        </div>
        <br>
        
        <div class="row justify-content-center">
            <div class="col-sm-2 col-sm-offset-1">
                <label>Cédula</label>
                <input name="cedula" type="text" class="form-control form-control-sm"
                       placeholder="Buscar por cédula"
                       value="<?php if (isset($cedula)) {
                           echo $cedula;
                       } ?>">
            </div>

            <div class="col-sm-2 col-sm-offset-1">
                <label>Nombre</label>
                <input name="nombre" type="text" class="form-control form-control-sm"
                       placeholder="Buscar por nombre"
                       value="<?php if (isset($nombre)) {
                           echo $nombre;
                       } ?>">
            </div>
        </div>
        <br>

        <div class="row justify-content-center">
            <div class="col-sm-6 col-sm-offset-1 align-items-center">
                <button type="submit" class="btn btn-primary btn-sm" title="Generar reporte">
                    <span class="glyphicon glyphicon-download-alt" aria-hidden="true"> Descargar</span></button>
            </div>
        </div>
    </div>
</form>
<br>

<footer>
    <center>
        <p>gocs&copy; Santiago de Cali - Valle del Cauca - <?php echo date("d M Y"); ?></p>
    </center>
</footer>
</body>
</html>