<?php
// verregistroefr.php
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");

// validar que venga por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acceso inválido.");
}

// Sanear y asegurar que sean enteros (ids)
$sol = isset($_POST['sol']) ? (int) $_POST['sol'] : 0;
$cli = isset($_POST['cedula']) ? (int) $_POST['cedula'] : 0;

if ($cli <= 0) {
    header("Location: login.php");
    exit;
}

// Consultas: uso de enteros evita inyección cuando son ids
// Consulta colaborador
$sql = "SELECT c.codigo,c.cedula,c.nombres,c.cargo,
               j.idj AS coddir, j.descripcion AS direccion,
               j1.idj AS codger, j1.descripcion AS gerencia,
               j2.descripcion AS jefatura, j3.descripcion AS coordinacion,
               c.cargo,c.jefe,c1.cedula AS ccjefe,c1.nombres as njefe
        FROM colaboradores c
        LEFT JOIN jeranquia j ON c.direccion = j.idj
        LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
        LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
        LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
        LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
        WHERE c.codigo = {$cli} LIMIT 1";

$result = $conexion->query($sql);
if (!$result) {
    die("Error en consulta colaborador: " . $conexion->error);
}
$row = $result->fetch_assoc() ?: [];

// Consulta solicitud + joins
$sql1 = "SELECT b.beneficio grupo, b1.beneficio nbeneficio, b1.idb, s.fecha, duracion,
                CASE when s.beneficio = '16' then concat(cb.detalle,' - ',substring(s.observacion,5,length(s.observacion)))
                     else s.observacion end as observacion,
                fechasolicitud, fechaaprob,
                CASE when unidadmedida = 'H' then 'Horas'
                     when unidadmedida = 'D' then 'Días'
                     when unidadmedida = 'M' then 'Meses' 
                     ELSE unidadmedida END AS unidadmedida,
                s.aprobador, autoriza, calificacion, c1.detalle as motivo, telefono, fechafin, s.valor,
                CASE when modalidad = '1' then 'Suplementaria'
                     when modalidad = '2' then 'Autonomo' END AS modalidad,
                c.detalle fcia, evidencia,
                CASE when s.estado = 'P' then 'Pendiente'
                     when s.estado = 'A' then 'Aprobado'
                     when s.estado = 'R' then 'Rechazado' end estado,
                evidencia, c2.detalle nescolaridad,
                beneficiario, docben, c3.detalle nparentesco,
                CASE when evidencia1 = '' then 'Diurno' else 'Nocturno' end as jornada, evidencia1,
                CASE WHEN s.beneficio = 33 THEN (SELECT descripcion FROM jeranquia WHERE idj = s.escolaridad ) END AS convocatoria,
                dp.origen, dp.destino, dp.distancia,
                CASE WHEN dp.tipov = 1 THEN 'Moto' WHEN dp.tipov = 2 THEN 'Automovil' END as tipov, 
                CASE WHEN dp.tiporuta = 1 THEN 'Ida y vuelta' ELSE 'Solo ida' END as ruta,
                dp.corigen, dp.cdestino, dp.cenco
         FROM solicitud s 
         INNER JOIN beneficios b ON s.grupo = b.idb
         INNER JOIN beneficios b1 ON s.beneficio = b1.idb
         LEFT JOIN combos c ON s.frecuencia = c.idcb
         LEFT JOIN combos c1 ON s.motivo = c1.idcb
         LEFT JOIN combos c2 ON s.escolaridad = c2.idcb
         LEFT JOIN combos c3 ON s.parentesco = c3.idcb
         LEFT JOIN combos cb ON s.observacion = cb.idcb and s.beneficio = cb.idb
         LEFT JOIN combos cb1 ON s.escolaridad = cb1.idcb
         LEFT JOIN desplazamiento dp ON s.ids = dp.ids
         WHERE s.ids = {$sol} LIMIT 1";

$result1 = $conexion->query($sql1);
if (!$result1) {
    die("Error en consulta solicitud: " . $conexion->error);
}
$row1 = $result1->fetch_assoc() ?: [];

// Formatear fecha si existe
$fechanw = '';
if (!empty($row1['fecha'])) {
    try {
        $dt = new DateTime($row1['fecha']);
        $fechanw = $dt->format("d/m/Y H:i");
    } catch (Exception $e) {
        $fechanw = htmlspecialchars($row1['fecha']);
    }
}

// función helper para mostrar values con seguridad
function v($arr, $key) {
    return isset($arr[$key]) ? htmlspecialchars($arr[$key]) : '';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Somos EFR</title>

    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- CSS Files -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />

    <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>

    <script>
    window.addEventListener('load', function() {
        var idb = $("#beneficio").val();

        // función corta para ocultar todo (si acaso)
        function hideAll() {
            var ids = ['telef','dur','tiem','fec','fecf','lineacd','valor','modali','frec','carga','hora','flexi','beneficiario','docben','edad','escol','paren','jorn','carga1','convoca','limage','limage1','link','link1','horas','obs','finish','opcionesper','ljefe','tipov','numcenco','ldifc','bmapa','bdistancia','borigen','bdestino','tipor'];
            ids.forEach(function(id){ var el=document.getElementById(id); if(el) el.style.display='none'; });
        }

        // manejar distintos casos (simplificado - mantuve tu lógica)
        if (idb == 5) {
            hideAll();
            document.getElementById('telef').style.display = 'block';
        }
        else if (idb == 7 || idb == 6 || idb == 18) {
            hideAll();
            document.getElementById('dur').style.display = 'block';
            document.getElementById('fec').style.display = 'block';
            document.getElementById('fecf').style.display = 'block';
        }else if (idb == 12) {
            hideAll();
            document.getElementById('fec').style.display = 'block';
        }
        else if (idb == 19) {
            hideAll();
            document.getElementById('dur').style.display = 'block';
            document.getElementById('fec').style.display = 'block';
            document.getElementById('fecf').style.display = 'block';
            document.getElementById('carga').style.display = 'block';
            document.getElementById('beneficiario').style.display = 'block';
            document.getElementById('paren').style.display = 'block';
        }
        else if (idb == 10) {
            hideAll();
            document.getElementById('telef').style.display = 'block';
            document.getElementById('lineacd').style.display = 'block';
            // carga ajax tipoc si existe
            $.post("linea.php", { idb: idb }, function(data){
                $("#tipoc").html(data);
            });
        }
        else if (idb == 9 ) {
            hideAll();
            document.getElementById('telef').style.display = 'block';
            document.getElementById('lineacd').style.display = 'block';
            document.getElementById('valor').style.display = 'block';
            document.getElementById('carga').style.display = 'block';
            $.post("linea.php", { idb: idb }, function(data){
                $("#tipoc").html(data);
            });
        }
        else if (idb == 22 || idb == 16) {
            hideAll();
            document.getElementById('fec').style.display = 'block';
            document.getElementById('fecf').style.display = 'block';
            document.getElementById('carga').style.display = 'block'
            document.getElementById('lineacd').style.display = 'block';
            $.post("linea.php", { idb: idb }, function(data){
                $("#tipoc").html(data);
            });
        }
        else if (idb == 28) {
            hideAll();
            document.getElementById('telef').style.display = 'block';
            document.getElementById('carga').style.display = 'block';
        }
        else if (idb == 33) {
            hideAll();
            document.getElementById('convoca').style.display = 'block';
            document.getElementById('carga').style.display = 'block';
        }
        else {
            // comportamiento por defecto
            hideAll();
            document.getElementById('dur').style.display = 'block';
            document.getElementById('tiem').style.display = 'block';
            document.getElementById('fec').style.display = 'block';
        }
    });
    </script>

</head>

<body>

<div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg');" width="80%" height="90%">

    <div class="container">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2">

                <div class="wizard-container">
                    <div class="card wizard-card" data-color="blue" id="wizard">

                        <div class="wizard-header"></div>

                        <div class="wizard-navigation">
                            <ul>
                                <li><a href="#colaborador" data-toggle="tab">Colaborador</a></li>
                                <li><a href="#beneficios" data-toggle="tab">Gestión de beneficios</a></li>
                            </ul>
                        </div>

                        <div class="tab-content">
                            <div class="tab-pane" id="colaborador">
                                <div class="row">
                                    <div class="col-sm-5 col-sm-offset-1">
                                        <div class="form-group">
                                            <label>Código</label>
                                            <input type="text" class="form-control form-control-sm" name="codigo" value="<?php echo v($row,'codigo'); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <label>Documento </label><br>
                                            <input type="text" name="documento" class="form-control form-control-sm" value="<?php echo v($row,'cedula'); ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-10 col-sm-offset-1">
                                        <div class="form-group">
                                            <label>Nombres y Apellidos</label>
                                            <input type="text" id="nombres" style="text-transform:uppercase;" name="nombres" class="form-control form-control-sm" value="<?php echo v($row,'nombres'); ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-5 col-sm-offset-1">
                                        <div class="form-group">
                                            <label>Dirección</label>
                                            <input type="text" name="direccion" class="form-control form-control-sm" value="<?php echo v($row,'direccion'); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <label>Gerencia</label>
                                            <input type="text" name="gerencia" class="form-control form-control-sm" value="<?php echo v($row,'gerencia'); ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-5 col-sm-offset-1">
                                        <div class="form-group">
                                            <label>Jefatura</label>
                                            <input type="text" name="jefatura" class="form-control form-control-sm" value="<?php echo v($row,'jefatura'); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <label>Coordinación</label>
                                            <input type="text" name="coordina" class="form-control form-control-sm" value="<?php echo v($row,'coordinacion'); ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end colaborador -->

                            <div class="tab-pane" id="beneficios">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Grupo</label>
                                            <input type="text" class="form-control" name="grupo" id="grupo" value="<?php echo v($row1,'grupo'); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <label>Beneficio</label>
                                            <input type="hidden" class="form-control" name="beneficio" id="beneficio" value="<?php echo v($row1,'idb'); ?>" readonly>
                                            <input type="text" class="form-control" name="nbeneficio" id="nbeneficio" value="<?php echo v($row1,'nbeneficio'); ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="detalle">
                                    <div class="col-sm-3" id="fec">
                                        <div class="form-group">
                                            <label>Fecha</label>
                                            <input type="text" class="form-control" name="fecha" id="fecha" value="<?php echo $fechanw; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-2" id="dur">
                                        <div class="form-group">
                                            <label>Duración</label>
                                            <input type="text" class="form-control" name="duracion" id="duracion" value="<?php echo v($row1,'duracion'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="tiem">
                                        <div class="form-group">
                                            <label>Tiempo</label>
                                            <input type="text" class="form-control" name="tiempo" id="tiempo" value="<?php echo v($row1,'unidadmedida'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="telef">
                                        <div class="form-group">
                                            <label>Teléfono</label>
                                            <input type="text" name="telefono" id="telefono" class="form-control form-control-sm" value="<?php echo v($row1,'telefono'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="fecf">
                                        <div class="form-group">
                                            <label>Fecha Fin</label>
                                            <input type="text" name="fechafin" id="fechafin" class="form-control form-control-sm" value="<?php echo v($row1,'fechafin'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-4" id="lineacd">
                                        <div class="form-group">
                                            <label>Motivo</label>
                                            <input type="text" name="motivo" id="motivo" class="form-control form-control-sm" value="<?php echo v($row1,'motivo'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="valor">
                                        <div class="form-group">
                                            <label>Monto</label>
                                            <input type="text" name="monto" id="monto" class="form-control form-control-sm form-range" value="<?php echo v($row1,'valor'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="modali">
                                        <div class="form-group">
                                            <label>Modalidad</label>
                                            <input type="text" name="modalidad" id="modalidad" class="form-control form-control-sm form-range" value="<?php echo v($row1,'modalidad'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-4" id="frec">
                                        <div class="form-group">
                                            <label>Frecuencia</label>
                                            <input type="text" name="fcia" id="fcia" class="form-control form-control-sm form-range" value="<?php echo v($row1,'fcia'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-4" id="flexi">
                                        <div class="form-group">
                                            <input type="text" name="flexible" id="flexible" class="form-control form-control-sm form-range" value="<?php echo v($row1,'fcia'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-4" id="escol">
                                        <div class="form-group">
                                            <label>Escolaridad</label>
                                            <input type="text" name="escolaridad" id="escolaridad" class="form-control form-control-sm form-range" value="<?php echo v($row1,'nescolaridad'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-8" id="convoca" style="display: none">
                                        <div class="form-group">
                                            <label>Convocatoria</label>
                                            <input type="text" name="convocatoria" id="convocatoria" class="form-control form-control-sm form-range" value="<?php echo v($row1,'convocatoria'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-5" id="beneficiario">
                                        <div class="form-group">
                                            <label>Nombres beneficiario</label>
                                            <input type="text" name="beneficiario" id="beneficiario" class="form-control form-control-sm form-range" value="<?php echo v($row1,'beneficiario'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="docben">
                                        <div class="form-group">
                                            <label>Doc beneficiario</label>
                                            <input type="text" name="numdoc" id="numdoc" class="form-control form-control-sm form-range" value="<?php echo v($row1,'docben'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-4" id="paren" style="display: none">
                                        <div class="form-group">
                                            <label>Parentesco</label>
                                            <input type="text" name="parentesco" id="parentesco" class="form-control form-control-sm form-range" value="<?php echo v($row1,'nparentesco'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="tipov" style="display: none">
                                        <div class="form-group">
                                            <label>Tipo vehiculo</label>
                                            <input type="text" name="vehiculo" id="vehiculo" value="<?php echo v($row1,'tipov'); ?>" class="form-control form-control-sm" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="bmapa" style="display: none">
                                        <div class="form-group">
                                            <label>Mostrar</label>
                                            <button type="button" class="btn btn-fill btn-primary btn-wd btn-sm" data-toggle="modal" data-target="#modalMapa">
                                                <span class="glyphicon glyphicon-map-marker"></span>Mapa
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-sm-2" id="bdistancia" style="display: none">
                                        <div class="form-group">
                                            <label for="distancia">Distancia/km</label>
                                            <input type="text" class="form-control form-control-sm" id="distancia" name="distancia" value="<?php echo v($row1,'distancia'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-5" id="borigen" style="display: none">
                                        <div class="form-group">
                                            <label for="origen">Origen</label>
                                            <input type="text" class="form-control form-control-sm" id="origen" name="origen" value="<?php echo v($row1,'origen'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-4" id="bdestino" style="display: none">
                                        <div class="form-group">
                                            <label for="destino">Destino</label>
                                            <input type="text" class="form-control form-control-sm" id="destino" name="destino" value="<?php echo v($row1,'destino'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-2 bg-white rounded" id="tipor" style="display: none">
                                        <div class="form-check" style="white-space: nowrap;">
                                            <label for="tiporuta">Tiporuta</label>
                                            <input type="text" class="form-control form-control-sm" id="tiporuta" name="tiporuta" value="<?php echo v($row1,'ruta'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" style="display: none">
                                        <div class="form-group">
                                            <label for="coord_origen">Coord Origen</label>
                                            <input type="text" class="form-control form-control-sm" id="coord_origen" name="coord_origen" value="<?php echo v($row1,'corigen'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" style="display: none">
                                        <div class="form-group">
                                            <label for="coord_destino">Coord Destino</label>
                                            <input type="text" class="form-control form-control-sm" id="coord_destino" name="coord_destino" value="<?php echo v($row1,'cdestino'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-4" id="numcenco" style="display: none">
                                        <div class="form-group">
                                            <label>Cenco a cargar</label>
                                            <input type="text" name="cenco" id="cenco" maxlength="10" value="<?php echo v($row1,'cenco'); ?>" class="form-control form-control-sm" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="edad">
                                        <div class="form-group">
                                            <label>Edad</label>
                                            <input type="text" name="edadben" id="edadben" class="form-control form-control-sm form-range" value="<?php echo v($row1,'duracion'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="carga">
                                        <div class="form-group">
                                            <label>Soporte</label>
                                            <form action="evidencia.php" method="POST" target="_blank">
                                                <input type="hidden" name="arch" value="<?php echo v($row1,'evidencia'); ?>">
                                                <input type="submit" class="btn btn-previous btn-fill btn-info btn-wd btn-sm" value="Ver Soporte">
                                            </form>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="hora">
                                        <div class="form-group">
                                            <label>Hora</label>
                                            <input type="text" name="horab" id="horab" class="form-control form-control-sm form-range" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-2" id="jorn">
                                        <div class="form-group">
                                            <label>Jornada</label>
                                            <input type="text" name="jornada" id="jornada" class="form-control form-control-sm form-range" value="<?php echo v($row1,'jornada'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="carga1">
                                        <div class="form-group">
                                            <label>Declaración juramentada</label>
                                            <form action="evidencia.php" method="POST" target="_blank">
                                                <input type="hidden" name="arch" value="<?php echo v($row1,'evidencia1'); ?>">
                                                <input type="submit" class="btn btn-previous btn-fill btn-info btn-wd btn-sm" value="Ver evidencia">
                                            </form>
                                        </div>
                                    </div>

                                </div> <!-- end detalle -->

                                <div class="row">
                                    <div class="col-sm-10">
                                        <div class="form-group">
                                            <label>Observación</label>
                                            <textarea class="form-control  text-uppercase" name="observacion" id="observacion" style="width: 100%" readonly><?php echo v($row1,'observacion'); ?></textarea>
                                        </div>
                                    </div>
                                </div>

                            </div> <!-- end beneficios -->
                        </div> <!-- end tab-content -->

                        <div class="wizard-footer">
                            <div class="pull-right">
                                <div id="pcaptch"></div>
                                <input type="button" class="btn btn-next btn-fill btn-primary btn-wd btn-sm" name="next" value="Siguiente" />
                                <input type="button" class="btn btn-finish btn-fill btn-primary btn-wd btn-sm" id="finish" name="finish" value="Salir" style="display:none" onclick="window.close()">
                            </div>
                            <div class="pull-left">
                                <input type="button" class="btn btn-previous btn-fill btn-info btn-wd btn-sm" name="previous" value="Anterior" />
                            </div>
                            <div class="clearfix"></div>
                        </div>

                    </div> <!-- wizard-card -->
                </div> <!-- wizard-container -->
            </div>
        </div>
    </div>

</div>

<!-- JS -->
<script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/js/jquery.bootstrap.wizard.js" type="text/javascript"></script>
<script src="assets/js/formatonum.js" type="text/javascript"></script>
<script src="https://www.google.com/recaptcha/api.js"></script>

<script type="text/javascript">
    var onloadCallback = function() {
        grecaptcha.render('pcaptch', {
            'sitekey' : '6LdUbfocAAAAAOkDrWYRyR-Gz0V3m2NazexyEMV-'
        });
    };
</script>

<script src="assets/js/gsdk-bootstrap-wizard.js"></script>
<script src="assets/js/jquery.validate.min.js"></script>

</body>
</html>
