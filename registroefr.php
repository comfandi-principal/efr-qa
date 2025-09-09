<?php

date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");
$cli = $_SESSION['cli'];
// echo $cli;
$tipo = $_SESSION['tipo'];
$rol = $_SESSION['rol'];

if (!isset($cli)) {
  header("Location: login.php");
}

$result = $conexion->query("SELECT c.codigo,c.cedula,c.nombres,c.cargo,j.idj AS coddir,j.descripcion AS direccion, j1.idj codger ,j1.descripcion AS gerencia,
                                            j2.descripcion AS jefatura, j3.descripcion AS coordinacion,c.cargo,c.jefe,c1.cedula AS ccjefe,c1.nombres as njefe,
                                            round(DATEDIFF(CURDATE(), c.fingreso) / 30.4375,0) AS anti
                                       FROM colaboradores c
                                       LEFT JOIN jeranquia j ON c.direccion = j.idj
                                       LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
                                       LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
                                       LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
                                       LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
                                      WHERE c.cedula = '$cli'");

$row = $result->fetch_assoc();

$_SESSION['cod'] = $row['codigo'];
$ger = $row['codger'];

$result1 = $conexion->query("SELECT idb,beneficio
                                       FROM beneficios
                                       WHERE referencia = 0
                                        AND estado = 'A'
                                      ORDER BY beneficio ASC");

$result2 = $conexion->query("SELECT idj,descripcion AS jefatura
                                        FROM jeranquia
                                       WHERE referencia = '$ger'
                                       ORDER BY descripcion ASC");

$result3 = $conexion->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '10'
                                       ORDER BY detalle ASC");

$result4 = $conexion->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '9'
                                       ORDER BY detalle ASC");

$result5 = $conexion->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '27'
                                       ORDER BY detalle ASC");

$result6 = $conexion->query("SELECT idcb,detalle
                                        FROM combos
                                       WHERE idb = '31'
                                       ORDER BY detalle ASC");

$actividades = [];
$resultAct = $conexion->query("SELECT id, nombre, grupo, beneficio, beneficiarios, campos_adicionales, idCombo FROM actividades");
if ($resultAct && $resultAct->num_rows > 0) {
  while ($rowAct = $resultAct->fetch_assoc()) {
    $beneficio = $rowAct['beneficio'];
    if (!isset($actividades[$beneficio])) {
      $actividades[$beneficio] = [];
    }
    $actividades[$beneficio][] = [
      'id' => $rowAct['id'],
      'nombre' => $rowAct['nombre'],
      'beneficiarios' => $rowAct['beneficiarios'],
      'campos_adicionales' => $rowAct['campos_adicionales'],
      'idCombo' => $rowAct['idCombo']
    ];
  }
}

$combos = [];
$resultCombos = $conexion->query("SELECT idb, idcb, detalle FROM combos");
while ($rowCombo = $resultCombos->fetch_assoc()) {
  $combos[$rowCombo['idb']][] = $rowCombo;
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
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">


  <!-- CSS Files -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
  <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />

  <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>
  <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
  <script src="assets/js/alertasswee.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@panzoom/panzoom@9.4.0/dist/panzoom.min.js"></script>

  <script>
    $(document).ready(function() {
      $("#grupo").on('change', function() {
        $("#grupo option:selected").each(function() {
          idb = $(this).val();
          $.post("beneficio.php", {
            idb: idb
          }, function(data) {
            $("#beneficio").html(data);
          });
        });
      });

    });

    let combosData = <?php echo json_encode($combos); ?>;

    $(document).ready(function() {

      $("#actividad").on('change', function() {
        const selectedId = $(this).val();
        const selectedOption = $(this).find('option:selected');
        const idCombo = selectedOption.data('idcombo');
        const comboSelect = $("#comboSelect");
        const permiteBeneficiarios = selectedOption.data('beneficiarios') === 'Si';
        const requiereCamposAdicionales = selectedOption.data('campos-adicionales') == 1;

        // Contenedores
        const comboContainer = $("#comboContainer");
        const camposContainer = $("#camposAdicionalesContainer");
        const wsContainer = $("#ws-response");
        const noBenefMsg = $("#no-beneficiaries-msg");

        // Mostrar/ocultar según requiereCamposAdicionales
        if (requiereCamposAdicionales) {
          camposContainer.show();
        }

        // Mostrar/ocultar sección de beneficiarios
        if (permiteBeneficiarios) {
          wsContainer.show();
          noBenefMsg.hide();
        } else {
          wsContainer.hide();
          noBenefMsg.show();
          $("#selected-beneficiaries-container").hide();
        }
        comboSelect.empty().append('<option value="">Seleccione una opción</option>');
        $("#campo_adicional1").val('');
        $("#campo_adicional2").val('');

        // Mostrar/ocultar sección de beneficiarios
        /* if (permiteBeneficiarios) {
          $("#ws-response").show();
          $("#no-beneficiaries-msg").hide();
        } else {
          $("#ws-response").hide();
          $("#no-beneficiaries-msg").show();
          $("#selected-beneficiaries-container").hide();
        } */

        // Ocultar/resetear combo
        comboContainer.hide();
        comboSelect.empty().append('<option value="">Seleccione una opción</option>');

        if (idCombo > 0 && combosData[idCombo]) {
          // Llenar el combo con opciones
          combosData[idCombo].forEach(item => {
            comboSelect.append(
              $('<option></option>')
              .val(item.idcb)
              .text(item.detalle)
            );
          });

          // Mostrar el contenedor
          comboContainer.show();

          // Actualizar etiqueta según el tipo de combo
          const comboTypeLabels = {
            27: "Tipo de flexible",
            31: "Modalidad de trabajo",
            9: "Tipo de ayuda"
          };
          // $("#comboLabel").text(comboTypeLabels[idCombo] || "Opciones Adicionales");
        }
      });

      $("#beneficio").on('change', function() {
        $("#beneficio option:selected").each(function() {
          idb = $(this).val();
          // Cargar actividades según beneficio seleccionado
          // Ocultar todas las opciones primero
          $(".act-option").hide();

          // Mostrar solo las del beneficio seleccionado
          $(`.act-option[data-idb="${idb}"]`).show();

          // Resetear selección
          $("#actividad").val('');

          // Mostrar/ocultar contenedor
          const tieneActividades = $(`.act-option[data-idb="${idb}"]`).length > 0;
          $("#divActividad").toggle(tieneActividades);
          $.post("descripcionben.php", {
            idb: idb
          }, function(data) {
            Swal.fire({
              title: "Somor efr",
              html: "<div style='text-align: justify;; font-size: 15px;'>" + data + "</div>",
              width: 700,
              padding: "3em",
              color: "#0e076b"
            });
            $("#descripcionben").html(data);

            document.getElementById('detalle').style.display = 'block';

            var anti = document.getElementById("ingreso").value;
            var cod = document.getElementById("codigo").value;


            if ((anti < 6 && idb == 28) || (anti < 6 && idb == 30) || (anti < 6 && idb == 31) || anti < 6 && idb == 32) {
              alert("Para solicitar este beneficio minimo debe haber estado vinculado a Comfandi 6 meses ...");
              document.getElementById('telef').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('link').style.display = 'none';
              document.getElementById('link1').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'none';
              document.getElementById('finish').style.display = 'none';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'none';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 29 && anti < 36) {
              alert("Para solicitar este beneficio minimo debe haber estado vinculado a Comfandi 3 años ...");
              document.getElementById('telef').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'none';
              document.getElementById('finish').style.display = 'none';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'none';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
              document.getElementById('convocatoria').removeAttribute('required');
            } else if (idb == 5) {
              document.getElementById('telef').style.display = 'block';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 16) {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('dur').style.display = 'block';
              document.getElementById('tiem').style.display = 'block';
              document.getElementById('fec').style.display = 'block';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'block';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
              $.post("linea.php", {
                idb: idb
              }, function(data) {

                $("#opcionper").html(data);
              })

            } else if (idb == 7 || idb == 6 || idb == 18) {
              document.getElementById('dur').style.display = 'block';
              document.getElementById('fec').style.display = 'block';
              document.getElementById('fecf').style.display = 'block';
              document.getElementById('telef').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 19) {
              document.getElementById('dur').style.display = 'block';
              document.getElementById('fec').style.display = 'block';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('telef').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'block';
              document.getElementById('limage').style.display = 'block';
              document.getElementById('limage1').style.display = 'block';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'block';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'block';
              document.getElementById('obs').style.display = 'none';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldif').style.display = 'none';
              document.getElementById('link').style.display = 'none';
              document.getElementById('ldifc').style.display = 'block';
              $.post("linea.php", {
                idb: idb
              }, function(data) {
                $("#parentesco").html(data);
              })
            } else if (idb == 10) {
              document.getElementById('telef').style.display = 'block';
              document.getElementById('lineacd').style.display = 'block';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'none';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
              $.post("linea.php", {
                idb: idb
              }, function(data) {

                $("#tipoc").html(data);
              })
            } else if (idb == 9) {
              document.getElementById('telef').style.display = 'block';
              document.getElementById('lineacd').style.display = 'block';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('valor').style.display = 'block';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'block';
              document.getElementById('limage').style.display = 'block';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
              $.post("linea.php", {
                idb: idb
              }, function(data) {

                $("#tipoc").html(data);
              })
            } else if (idb == 15) {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'block';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
              $("#mod").on('change', function() {
                $("#mod option:selected").each(function() {
                  md = $(this).val();
                  if (md == 1) {
                    document.getElementById('frec').style.display = 'block';
                    $.post("linea.php", {
                      idb: idb
                    }, function(data) {
                      $("#frecia").html(data);
                    })
                  } else {
                    document.getElementById('frec').style.display = 'none';
                  }
                })
              })
            } else if (idb == 24 || idb == 9) {
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('telef').style.display = 'block';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'block';
              document.getElementById('limage').style.display = 'block';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('link').style.display = 'none';
              document.getElementById('link1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 28 || idb == 29) {
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('telef').style.display = 'block';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'block';
              document.getElementById('limage').style.display = 'block';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('link').style.display = 'none';
              document.getElementById('link1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'none';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'none';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
              $.post("valida.php", {
                idb: idb,
                cod: cod
              }, function(data) {
                if (data > 0 && idb == 29) {
                  alert("Usted ya ha solicitado este beneficio, no es posible solicitarlo mas de una vez ..")
                  document.getElementById('finish').style.display = 'none';
                } else if (data > 0 && data < 31536000 && idb == 28) {
                  alert("Este beneficio se puede solicitar una sola vez en el año...")
                  document.getElementById('finish').style.display = 'none';

                } else {
                  document.getElementById('finish').style.display = 'block';
                }

              })


            } else if (idb == 20 || idb == 22) {
              document.getElementById('dur').style.display = 'block';
              document.getElementById('fec').style.display = 'block';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('telef').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'block';
              document.getElementById('limage').style.display = 'block';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('link').style.display = 'none';
              document.getElementById('link1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 21) {
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'block';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('telef').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'block';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 12) {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('fec').style.display = 'block';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 27) {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'block';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 11) {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('dur').style.display = 'block';
              document.getElementById('fec').style.display = 'block';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('horas').style.display = 'block';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('link').style.display = 'none';
              document.getElementById('link1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            } else if (idb == 30 || idb == 32) {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'block';
              document.getElementById('limage').style.display = 'block';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('link').style.display = 'none';
              document.getElementById('link1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'block';
              document.getElementById('docben').style.display = 'block';
              document.getElementById('edad').style.display = 'block';
              document.getElementById('escol').style.display = 'block';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('lesc').style.display = 'block';
              document.getElementById('ldif').style.display = 'none';
              document.getElementById('obs').style.display = 'none';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('ljefe').style.display = 'none';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';

              $.post("linea.php", {
                idb: idb
              }, function(data) {
                $("#escolaridad").html(data);

                $("#escolaridad").on('change', function() {
                  $("#escolaridad option:selected").each(function() {
                    esc = $(this).val();
                    if (esc == 20) {
                      document.getElementById('jorn').style.display = 'block';
                      $("#jornada").on('change', function() {
                        $("#jornada option:selected").each(function() {
                          jd = $(this).val();
                          if (jd == 2) {
                            document.getElementById('carga1').style.display = 'block';
                            $('#carga1').attr('required', 'required');
                          } else {
                            document.getElementById('carga1').style.display = 'none';
                          }
                        })
                      })
                    }

                  })
                })

              })



            } else if (idb == 31) {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'block';
              document.getElementById('limage').style.display = 'block';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('link').style.display = 'none';
              document.getElementById('link1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'block';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'block';
              document.getElementById('lesc').style.display = 'none';
              document.getElementById('ldif').style.display = 'block';
              document.getElementById('obs').style.display = 'none';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'none';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
              $.post("linea.php", {
                idb: idb
              }, function(data) {
                $("#parentesco").html(data);
              })
            } else if (idb == 33) {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('dur').style.display = 'none';
              document.getElementById('fec').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('tiem').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'block';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'block';
              document.getElementById('link').style.display = 'block';
              document.getElementById('link1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('lesc').style.display = 'none';
              document.getElementById('ldif').style.display = 'none';
              document.getElementById('obs').style.display = 'none';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('jefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'block';
              document.getElementById('convocatoria').setAttribute('required', 'required');
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
              $.post("linea.php", {
                idb: idb
              }, function(data) {
                
                $("#convocatoria").html(data);

                $("#convocatoria").on('change', function() {
                  $("#convocatoria option:selected").each(function() {

                    det = $(this).val();
                    $.post("detconvoca.php", {
                      det: det
                    }, function(data) {

                      Swal.fire({
                        title: "Convocatoria",
                        html: '<iframe src="' + data + '" width="100%" height="600px"></iframe>',
                        showConfirmButton: true,
                        confirmButtonText: "Aceptar",
                        width: '80%', // Ajusta el ancho del modal
                        heightAuto: false,
                        customClass: 'swal-wide', // Clase personalizada para ajustar ancho
                      });

                    })

                  })
                })

              })
            } else if(idb == 34)
                  {
                         document.getElementById('telef').style.display = 'none';
                         document.getElementById('lineacd').style.display = 'none';
                         document.getElementById('dur').style.display = 'none';
                         document.getElementById('fec').style.display = 'none';
                         document.getElementById('fecf').style.display = 'none';                     
                         document.getElementById('tiem').style.display = 'none';
                         document.getElementById('horas').style.display = 'none';
                         document.getElementById('valor').style.display = 'none';
                         document.getElementById('modali').style.display = 'none';
                         document.getElementById('frec').style.display = 'none';
                         document.getElementById('carga').style.display = 'none';
                         document.getElementById('limage').style.display = 'none';
                         document.getElementById('limage1').style.display = 'none';
                         document.getElementById('link').style.display = 'none';
                         document.getElementById('link1').style.display = 'none';
                         document.getElementById('hora').style.display = 'block';
                         document.getElementById('flexi').style.display = 'none';
                         document.getElementById('beneficiario').style.display = 'none';
                         document.getElementById('docben').style.display = 'none';
                         document.getElementById('edad').style.display = 'none';
                         document.getElementById('escol').style.display = 'none';
                         document.getElementById('paren').style.display = 'none';
                         document.getElementById('lesc').style.display = 'none';
                         document.getElementById('ldif').style.display = 'none'; 
                         document.getElementById('obs').style.display = 'block'; 
                         document.getElementById('finish').style.display = 'block'; 
                         document.getElementById('opcionesper').style.display = 'none';
                         document.getElementById('jorn').style.display = 'none';
                         document.getElementById('carga1').style.display = 'none';
                         document.getElementById('ljefe').style.display = 'block';
                         document.getElementById('convoca').style.display = 'none';
                         document.getElementById('ldifc').style.display = 'none';
                         document.getElementById('tipov').style.display = 'block';
                         document.getElementById('bmapa').style.display = 'block';
                         document.getElementById('bdistancia').style.display = 'block';
                         document.getElementById('borigen').style.display = 'block';
                         document.getElementById('bdestino').style.display = 'block';
                         document.getElementById('tipor').style.display = 'block';
                         document.getElementById('numcenco').style.display = 'block';
                       
                         
                  } else {
              document.getElementById('telef').style.display = 'none';
              document.getElementById('fecf').style.display = 'none';
              document.getElementById('dur').style.display = 'block';
              document.getElementById('tiem').style.display = 'block';
              document.getElementById('fec').style.display = 'block';
              document.getElementById('lineacd').style.display = 'none';
              document.getElementById('valor').style.display = 'none';
              document.getElementById('modali').style.display = 'none';
              document.getElementById('frec').style.display = 'none';
              document.getElementById('carga').style.display = 'none';
              document.getElementById('limage').style.display = 'none';
              document.getElementById('limage1').style.display = 'none';
              document.getElementById('hora').style.display = 'none';
              document.getElementById('flexi').style.display = 'none';
              document.getElementById('horas').style.display = 'none';
              document.getElementById('beneficiario').style.display = 'none';
              document.getElementById('docben').style.display = 'none';
              document.getElementById('edad').style.display = 'none';
              document.getElementById('escol').style.display = 'none';
              document.getElementById('paren').style.display = 'none';
              document.getElementById('obs').style.display = 'block';
              document.getElementById('finish').style.display = 'block';
              document.getElementById('opcionesper').style.display = 'none';
              document.getElementById('jorn').style.display = 'none';
              document.getElementById('carga1').style.display = 'none';
              document.getElementById('ljefe').style.display = 'block';
              document.getElementById('convoca').style.display = 'none';
              document.getElementById('tipov').style.display = 'none';
              document.getElementById('numcenco').style.display = 'none';
              document.getElementById('ldifc').style.display = 'none';
            }
          });
        });
      });
    });


    //################### VALIDA BENEFICIO 30 Y 32 ########################//

    function validabenef() {
      var valcod = $("#codigo").val();
      var valben = $("#beneficio").val();
      var valdoc = $("#numdocben").val();
      var valesc = $("#escolaridad").val();


      return new Promise(function(resolve, reject) {
        $.ajax({
          type: "POST",
          url: "valida.php",
          data: {
            idb: valben,
            cod: valcod,
            docben: valdoc,
            esc: valesc
          },
          success: function(data) {

            if ((data > 0 && data < 525960) && valesc < 20) {
              alert("Este beneficio se puede solicitar una sola vez en el año por cada beneficiario...");
              $("#finish").hide();
              resolve(false); // La solicitud no es válida

            } else if ((data > 0 && data < 262800) && valesc == 20) {
              alert("Este beneficio se puede solicitar una sola vez semestral por cada beneficiario...");
              $("#finish").hide();
              resolve(false); // La solicitud no es válida

            } else {
              $("#finish").show();
              resolve(true); // La solicitud es válida
            }
          },
          error: function(xhr, status, error) {
            reject(error); // Manejar errores de la solicitud AJAX
          }
        });
      });
    }

    //#################### VALIDA ANTES DE GUARDAR #######################//

    function enviado() {

      $("#finish").prop("disabled", true);
      $("#finish").text("Enviando...");

      var valcod = $("#codigo").val();
      var valben = $("#beneficio").val();
      var valdur = $("#duracion").val();
      var valtel = $('#telefono').val().trim();
      var valima = $("#imagen").val();
      var valdoc = $("#numdocben").val();
      var valnom = $("#nombreben").val();
      var valedad = $("#edadben").val();
      var docben = $("#numdocben").val();
      var docjur = $("#docjura").val();
      var conv = $("#convocatoria").val();

      var solicitudCompleta = true;
      var resultadoFinal = false;

      $.ajax({
        type: "POST",
        url: "permiso.php",
        data: {
          idb: idb,
          cd: valcod
        },
        async: false,
        success: function(data) {
          var valact = data;

          switch (valben) {
            case '5':
              if (valtel === "") {
                alert("El número de celular es obligatorio, por favor ingréselo.");
                solicitudCompleta = false;
                return;
              }
              break;

            case '11':
              if (valdur > 6) {
                alert("Este beneficio solo permite solicitar máximo 6 horas mensuales, por favor rectifique...");
                solicitudCompleta = false;
                return;
              } else if ((parseInt(valact) + parseInt(valdur)) > 6) {
                alert("El permiso que está solicitando supera la cantidad de horas por mes. Hasta la fecha ha solicitado " + valact + " horas.");
                solicitudCompleta = false;
                return;
              }
              break;

            case '20':
            case '22':
            case '24':
              if (valima === '') {
                alert("El campo soporte es requerido, por favor ingréselo.");
                solicitudCompleta = false;
                return;
              }
              break;

            case '28':
            case '29':
              if (valtel === '' || valima === '') {
                alert("Los campos teléfono y soporte son requeridos, por favor ingréselos.");
                solicitudCompleta = false;
                return;
              }
              break;

            case '30':
              var hoy = new Date();
              var fechan = new Date(valedad);
              var edad = hoy.getFullYear() - fechan.getFullYear();
              const mes = hoy.getMonth() - fechan.getMonth();

              if (edad >= 3 && edad <= 24) {
                if (esc != 20) {
                  if (valdoc === '' || valnom === '' || valedad === '' || valima === '') {
                    alert("Los campos documento, nombres, fecha de nacimiento y soportes son requeridos, por favor ingréselos.");
                    solicitudCompleta = false;
                    return;
                  }
                } else if (esc == 20 && jd == 2) {
                  if (valdoc === '' || valnom === '' || valedad === '' || valima === '' || docjur === '') {
                    alert("Los campos documento, nombres, fecha de nacimiento y soportes son requeridos, por favor ingréselos.");
                    solicitudCompleta = false;
                    return;
                  }
                } else {
                  if (valdoc === '' || valnom === '' || valedad === '' || valima === '') {
                    alert("Los campos documento, nombres, fecha de nacimiento y soportes son requeridos, por favor ingréselos.");
                    solicitudCompleta = false;
                    return;
                  }
                }
              } else {
                alert("La Edad del beneficiario no está en el rango autorizado para el beneficio, que es desde los 3 años hasta los 23 años cumplidos.");
                solicitudCompleta = false;
                return;
              }
              break;

            case '31':
              if (valnom === '' || valima === '') {
                alert("Los campos nombres y soportes son requeridos, por favor ingréselos.");
                solicitudCompleta = false;
                return;
              }
              break;

            case '32':
              if (valdoc === '' || valnom === '' || valedad === '' || valima === '') {
                alert("Los campos documento, nombres, fecha de nacimiento y soportes son requeridos, por favor ingréselos.");
                solicitudCompleta = false;
                return;
              } else {
                var hoy = new Date();
                var fechan = new Date(valedad);
                var diferencia = hoy.getTime() - fechan.getTime();
                var edad = Math.abs(diferencia / (1000 * 3600 * 24 * 30 * 12));

                if (!(edad >= 3 && edad < 31)) {
                  alert("La Edad del beneficiario no está en el rango autorizado para el beneficio, que es desde los 3 años hasta los 30 años cumplidos.");
                  solicitudCompleta = false;
                  return;
                }
              }
              break;

            case '33':
              if (conv === '0' || valima === '') {
                alert("Debe seleccionar la convocatoria y adjuntar el soporte...");
                solicitudCompleta = false;
                return;
              }
              break;

            default:
              break;
          }

          if (solicitudCompleta) {
            resultadoFinal = true;
          } else {
            // Si no es válido, re-habilito el botón para que se pueda corregir el formulario
            $("#finish").prop("disabled", false);
            $("#finish").text("Guardar");
            resultadoFinal = false;
          }
        },
        error: function() {
          alert("Error consultando permisos. Intente nuevamente.");
          $("#finish").prop("disabled", false);
          $("#finish").text("Guardar");
          resultadoFinal = false;
        }
      });

      return resultadoFinal;
    }



    //############################# FIN FUNCION #########################// 

    $(document).ready(function() {
      $("#imagen").on('change', function() {
        var fileInput = document.getElementById('imagen');
        var filePath = fileInput.value;
        var allowedExtensions = /(\.pdf)$/i;
        if (!allowedExtensions.exec(filePath)) {
          Swal.fire({
            icon: 'error',
            title: 'Formato incorrecto',
            text: 'Solo esta permitido subir archivos en formato PDF.'
          });
          fileInput.value = '';
          return false;
        }
      });
    });

    $(document).ready(function() {
      $("#docjura").on('change', function() {
        var fileInput = document.getElementById('docjura');
        var filePath = fileInput.value;
        var allowedExtensions = /(\.pdf)$/i;
        if (!allowedExtensions.exec(filePath)) {
          Swal.fire({
            icon: 'error',
            title: 'Formato incorrecto',
            text: 'Solo esta permitido subir archivos en formato PDF.'
          });
          fileInput.value = '';
          return false;
        }
      });
    });


    // contar caracteres de observaciones
    function actualizarContador() {
      var texto = document.getElementById("observacion").value;
      var longitudMaxima = 200;
      var caracteresRestantes = longitudMaxima - texto.length;

      if (caracteresRestantes < 0) {
        document.getElementById("contador").style.color = "red";
      } else {
        document.getElementById("contador").style.color = "black";
      }

      document.getElementById("contador").textContent = caracteresRestantes;
    }

    //calcular fecha de acuerdo a los dias habiles -->
    $(document).ready(function() {
      $("#duracion").on('change', function() {
        var dur = $("#duracion").val();
        var fi = $("#fecha").val();
        var valben = $("#beneficio").val();

        if (valben == 20 && dur > 4) {
          alert("Este beneficio contempla un máximo de 4 días de permiso. Le agradecemos que revise su solicitud ");
          document.getElementById("duracion").value = 4;
        } else if (valben == 19 || valben == 7) {
          document.getElementById('fecf').style.display = 'block';
          $.post("diascal.php", {
            fecha: fi,
            v: dur
          }, function(data) {
            $("#fechaf").html(data);
          });

        } else if (valben == 6 || valben == 18 || valben == 20 || valben == 22) {
          document.getElementById('fecf').style.display = 'block';
          $.post("habiles.php", {
            fecha: fi,
            v: dur
          }, function(data) {
            $("#fechaf").html(data);
          });
        } else {
          document.getElementById('fecf').style.display = 'none';
        }



      });
    });

    $(document).ready(function() {
      $("#fecha").on('change', function() {

        var dur = $("#duracion").val();
        var fi = $("#fecha").val();



      });
    });


    $(document).ready(function() {
      $("#gerencia").on('change', function() {
        $("#gerencia option:selected").each(function() {
          idj = $(this).val();
          $.post("jefatura.php", {
            idj: idj
          }, function(data) {
            $("#jefatura").html(data);
          });
        });
      });
    });

    $(document).ready(function() {
      $("#jefatura").on('change', function() {
        $("#jefatura option:selected").each(function() {
          idj = $(this).val();
          $.post("coordinacion.php", {
            idj: idj
          }, function(data) {
            $("#coordinacion").html(data);
          });
        });
      });
    });

    $(document).ready(function() {
      $("#coordinacion").on('change', function() {
        $("#coordinacion option:selected").each(function() {
          idj = $(this).val();
          $.post("aprobador.php", {
            idj: idj
          }, function(data) {
            $("#cargos").html(data);
          });
        });
      });
    });
  </script>
  <style>
    body {
      font-family: 'Outfit', sans-serif;
    }

    #ws-response,
    #selected-beneficiaries-container {
      background-color: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: 5px;
      padding: 15px;
      margin-top: 15px;
    }

    .selected-beneficiary {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #e9f7ef;
      padding: 8px 12px;
    }

    .select-beneficiary {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #c9e6f3ff;
      padding: 3px 3px;
      border-radius: 4px;
      border: 1px solid #bdd6f0ff;
    }

    .remove-beneficiary {
      font-size: 1.2rem;
      line-height: 1;
      padding: 0 6px;
    }
  </style>


  <style type="text/css">
    #telef {
      display: none;
    }
  </style>



</head>

<body>

  <nav class="navbar navbar-default navbar-fixed-top">
    <?php include('nav.php');  ?>
  </nav>

  <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg')" width="100%" height="100%">

    <!--   Creative Tim Branding   -->


    <!--   Big container   -->
    <div class="container">


      <div class="row">
        <div class="col-sm-8 col-sm-offset-2">


          <!--      Wizard container        -->
          <div class="wizard-container">
            <div class="card wizard-card" data-color="blue" id="wizard">
              <form method="POST" id="formulario" action="guardaregistros.php" onsubmit="return enviado()" enctype="multipart/form-data">
                <!-- <form method="POST" id="formulario" action="testForm.php" onsubmit="return enviado()" enctype="multipart/form-data"> -->

                <!--        You can switch ' data-color="green" '  with one of the next bright colors: "blue", "green", "orange", "red"          -->

                <div class="wizard-header">
                  <!--	<h3>
														<img class="mb-4" src="assets/img/logoef.png" alt="" width="auto" height="auto">
                        	</h3>  -->
                </div>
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
                          <input type="text" class="form-control form-control-sm" name="codigo" id="codigo" value="<?php echo $row['codigo'];  ?>" readonly>
                        </div>
                      </div>
                      <div class="col-sm-5">
                        <div class="form-group">
                          <label>Documento </label><br>
                          <input type="number" name="documento" class="form-control form-control-sm" value="<?php echo $row['cedula'];  ?>" readonly>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-10 col-sm-offset-1">
                        <div class="form-group">
                          <label>Nombres y Apellidos</label>
                          <input type="text" id="nombres" style="text-transform:uppercase;" name="nombres" class="form-control form-control-sm" value="<?php echo $row['nombres'];  ?>" readonly>
                        </div>
                      </div>

                    </div>
                    <div class="row">
                      <div class="col-sm-5 col-sm-offset-1">
                        <div class="form-group">
                          <label>Dirección</label>
                          <input type="direccion" name="direccion" class="form-control form-control-sm" value="<?php echo $row['direccion'];  ?>" readonly>
                        </div>
                      </div>
                      <div class="col-sm-5">
                        <div class="form-group">
                          <label>Gerencia</label>
                          <div class="form-group">
                            <input type="gerencia" name="gerencia" class="form-control form-control-sm" value="<?php echo $row['gerencia'];  ?>" readonly>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-sm-5 col-sm-offset-1">
                        <div class="form-group">
                          <label>Jefatura</label>
                          <input type="jefatura" name="jefatura" class="form-control form-control-sm" value="<?php echo $row['jefatura'];  ?>" readonly>
                        </div>
                      </div>
                      <div class="col-sm-5">
                        <div class="form-group">
                          <label>Coordinación</label>
                          <div class="form-group">
                            <input type="coordina" name="coordina" class="form-control form-control-sm" value="<?php echo $row['coordinacion'];  ?>" readonly>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane" id="beneficios">
                    <div class="row">
                      <div class="col-sm-4">
                        <div class="form-group">
                          <label>Grupo</label>
                          <select class="form-control" name="grupo" id="grupo" required>
                            <option value="">Seleccione grupo</option>
                            <?php while ($row1 = $result1->fetch_assoc()) { ?>
                              <option value="<?php echo $row1['idb']; ?>"><?php echo $row1['beneficio']; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-sm-7">
                        <div class="form-group">
                          <label>Beneficio</label>
                          <select class="form-control" name="beneficio" id="beneficio" required>
                          </select>
                        </div>
                      </div>
                      <div class="col-sm-7" id="divActividad" style="display: none;">
                        <div class="form-group">
                          <label>Actividad</label>
                          <select class="form-control" name="actividad" id="actividad">
                            <option value="">Seleccione actividad</option>
                            <?php foreach ($actividades as $beneficio => $grupo): ?>
                              <?php foreach ($grupo as $actividad): ?>
                                <option class="act-option" data-idb="<?= $beneficio ?>"
                                  data-idcombo="<?= $actividad['idCombo'] ?>"
                                  data-beneficiarios="<?= $actividad['beneficiarios'] ?>"
                                  data-campos-adicionales="<?= $actividad['campos_adicionales'] ?>"
                                  value="<?= $actividad['id'] ?>"
                                  style="display:none">
                                  <?= $actividad['nombre'] ?>
                                </option>
                              <?php endforeach; ?>
                            <?php endforeach; ?>
                          </select>
                          <?php if ($actividad['beneficiarios'] == 'Si'): ?>
                            <div id="ws-response" class="m-3 p-3 border rounded col-md-12" style="margin-top: 2em; display: none;">
                              <!-- Resultados del WS -->
                            </div>
                            <div id="no-beneficiaries-msg" class="mt-3 text-muted" style="display: none;">
                              No es posible añadir beneficiarios para esta actividad
                            </div>
                            <div id="selected-beneficiaries-container" style="display:none;">
                              <h6>Beneficiarios seleccionados:</h6>
                              <div id="selected-beneficiaries-list" class="mb-3"></div>
                            </div>
                          <?php else: ?>
                            <span class="mt-3">No es posible añadir beneficiarios para esta actividad</span>
                          <?php endif; ?>
                        </div>
                      </div>
                      <div class="row" id="comboContainer" style="display:none; margin-top:15px; margin-left:0.5em;">
                        <div class="col-sm-7">
                          <div class="form-group">
                            <label id="comboLabel">Combos:</label>
                            <select class="form-control" name="comboSelect" id="comboSelect"></select>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div id="camposAdicionalesContainer" style="display: none; margin-top: 15px;">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label>Campo Adicional 1</label>
                            <input type="text" class="form-control" name="campo_adicional1" id="campo_adicional1">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label>Campo Adicional 2</label>
                            <input type="text" class="form-control" name="campo_adicional2" id="campo_adicional2">
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row" id="detalle" style="display: none">
                      <div class="col-sm-3" id="fec">
                        <div class="form-group">
                          <label>Fecha</label>
                          <input type="date" class="form-control" name="fecha" id="fecha" required>
                        </div>
                      </div>

                      <div class="col-sm-2" id="dur" style="display: none">
                        <div class="form-group">
                          <label>Duración</label>
                          <input type="number" class="form-control" name="duracion" id="duracion" min="0" max="100" value="0">
                        </div>
                      </div>

                      <div class="col-sm-3" id="tiem" style="display: none">
                        <div class="form-group">
                          <label>Tiempo</label>
                          <select class="form-control" name="unidadmedida" id="unidadmedida">
                            <option value="H" selected>Hora(s)</option>
                            <option value="D">Día(s)</option>
                            <option value="M">Mes(es)</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-sm-3" id="horas" style="display: none">
                        <div class="form-group">
                          <label>Tiempo</label>
                          <input type="text" class="form-control form-control-sm" value="Horas" readonly>
                        </div>
                      </div>

                      <div class="col-sm-3" id="telef" style="display: none">
                        <div class="form-group">
                          <label>Teléfono</label>
                          <input type="text" name="telefono" id="telefono" class="form-control form-control-sm">
                        </div>
                      </div>

                      <div class="col-sm-3" id="fecf" style="display: none">
                        <div class="form-group">
                          <label>Fecha Fin</label>
                          <select name="fechaf" id="fechaf" class="form-control" disable></select>
                        </div>
                      </div>

                      <div class="col-sm-4" id="lineacd" style="display: none">
                        <div class="form-group">
                          <label>Motivo</label>
                          <select name="tipoc" id="tipoc" class="form-control">
                          </select>
                        </div>
                      </div>

                      <div class="col-sm-3" id="valor" style="display: none">
                        <div class="form-group">
                          <label>Monto</label>
                          <input type="text" name="monto" id="monto" class="form-control form-control-sm form-range"
                            onchange="formatNumber(this)" onkeyup="formatNumber(this)" value="0">
                        </div>
                      </div>

                      <div class="col-sm-3" id="modali" style="display: none">
                        <div class="form-group">
                          <label>Modalidad</label>
                          <select name="mod" id="mod" class="form-control">
                            <option value="">Seleccione modalidad</option>
                            <option value="1">Suplementaria</option>
                            <option value="2">Autonomo</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-sm-4" id="frec" style="display: none">
                        <div class="form-group">
                          <label>Elije la opción</label>
                          <select name="frecia" id="frecia" class="form-control"></select>
                        </div>
                      </div>

                      <div class="col-sm-4" id="flexi" style="display: none">
                        <div class="form-group">
                          <select name="flexible" id="flexible" class="form-control">
                            <?php while ($row5 = $result5->fetch_assoc()) { ?>
                              <option value="<?php echo $row5['idcb']; ?>"><?php echo $row5['detalle']; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-sm-4" id="escol" style="display: none">
                        <div class="form-group">
                          <label>Escolaridad</label>
                          <select name="escolaridad" id="escolaridad" class="form-control">
                          </select>
                        </div>
                      </div>

                      <div class="col-sm-4" id="convoca" style="display: none">
                        <div class="form-group">
                          <label>Convocatoria</label>
                          <select name="convocatoria" id="convocatoria" class="form-control">
                          </select>
                        </div>
                      </div>

                      <div class="col-sm-5" id="beneficiario" style="display: none">
                        <div class="form-group">
                          <label id='lesc' style="display: none"> <span class="text text-danger">*</span> Nombres beneficiario</label>
                          <label id='ldifc' style="display: none"> <span class="text text-danger">*</span> Nombre del familiar</label>
                          <label id='ldif' style="display: none"> <span class="text text-danger">*</span> Nombre del familiar fallecido</label>
                          <input type="text" name="nombreben" id="nombreben" class="form-control form-control-sm form-range" required>
                        </div>
                      </div>

                      <div class="col-sm-3" id="docben" style="display: none">
                        <div class="form-group">
                          <label><span class="text text-danger">*</span> Doc beneficiario</label>
                          <input type="number" name="numdocben" id="numdocben" class="form-control form-control-sm form-range"
                            onblur="validabenef()" required>
                        </div>
                      </div>

                      <div class="col-sm-4" id="paren" style="display: none">
                        <div class="form-group">
                          <label>Parentesco</label>
                          <select name="parentesco" id="parentesco" class="form-control">
                          </select>
                        </div>
                      </div>

                      <div class="col-sm-4" id="hora" style="display: none">
                        <div class="form-group" >
                            <label>Hora</label>
                            <input type="datetime-local" name="horab" id="horab" class="form-control form-control-sm form-range">
                        </div>
                      </div>


                      <div class="col-sm-3" id="tipov" style="display: none"> 
                                      <div class="form-group" >
                                         <label>Seleccione Tipo vehiculo</label>
                                         <select class="form-control form-control-sm" name="vehiculo" id="vehiculo">
                                          <option value="">Seleccione tipo</option>
                                          <option value="1">Moto</option>
                                          <option value="2">Automovil</option>
                                         </select>
                                      </div>
                                  </div>

                                  <div class="col-sm-3" id="bmapa" style="display: none"> 
                                      <div class="form-group" >
                                         <label>Mostrar</label>
                                         <button type="button" class="btn  btn-fill btn-primary btn-wd btn-sm" data-toggle="modal" data-target="#modalMapa">
                                           <span class="glyphicon glyphicon-map-marker"></span>Mapa
                                         </button>
                                      </div>
                                  </div>

                                  <div class="col-sm-2" id="bdistancia" style="display: none"> 
                                    <div class="form-group">
                                      <label for="distancia">Distancia/km</label>
                                      <input type="text" class="form-control form-control-sm" id="distancia" name="distancia" readonly>
                                    </div>  
                                  </div>   
                                  
                                  <div class="col-sm-5" id="borigen" style="display: none"> 
                                    <div class="form-group">
                                      <label for="origen">Origen</label>
                                      <input type="text" class="form-control form-control-sm" id="origen" name="origen" readonly>
                                    </div>
                                  </div>

                                  <div class="col-sm-4" id="bdestino" style="display: none"> 
                                    <div class="form-group">
                                      <label for="destino">Destino</label>
                                      <input type="text" class="form-control form-control-sm" id="destino" name="destino" readonly>
                                    </div>
                                  </div>   
                                  
                                  <div class="col-sm-2  bg-white rounded" id="tipor" style="display: none"> 
                                    <div class="form-check" style="white-space: nowrap;">
                                      <input class="form-check-input" type="checkbox" value="1" id="tiporuta" name="tiporuta">
                                      <label class="form-check-label" for="tiporuta">
                                      Ida y vuelta
                                      </label>
                                    </div>
                                  </div>
     
                                              
                                  <div class="col-sm-3" style="display: none"> 
                                    <div class="form-group">
                                      <label for="coord_origen">Coord Origen</label>
                                      <input type="text" class="form-control form-control-sm" id="coord_origen" name="coord_origen" readonly>
                                    </div>
                                  </div>        
    
                                  <div class="col-sm-3" style="display: none"> 
                                    <div class="form-group">
                                      <label for="coord_destino">Coord Destino</label>
                                      <input type="text" class="form-control form-control-sm" id="coord_destino" name="coord_destino" readonly>
                                    </div>
                                  </div> 

                                  <div class="col-sm-4" id="numcenco" style="display: none"> 
                                      <div class="form-group" >
                                         <label>Cenco a cargar</label>
                                         <input type="text" name="cenco" id="cenco" maxlength="10" class="form-control form-control-sm">
                                      </div>
                                  </div>



                      <div class="col-sm-3" id="edad" style="display: none">
                        <div class="form-group">
                          <label>Fecha nacimiento</label>
                          <input type="date" name="edadben" id="edadben" class="form-control form-control-sm form-range">
                        </div>
                      </div>

                      <div class="col-sm-8" id="carga" style="display: none">
                        <div class="form-group">
                          <a href="assets/Inscripcion.docx" download="Inscripcion.docx" id="link">
                            <font color="#050eb0">1. Descargar formato de Inscripción</font>
                          </a>
                          <label id='limage1' style="display: none">
                            <font color="#050eb0"><a href="subirpdf.php" target="_blank">
                                <font color="#050eb0">2. Unir soportes en un solo PDF</font>
                              </a>
                          </label>
                          <label id='limage' style="display: none">Subir evidencia (Cargar un solo archivo en pdf, con todos los soportes)</label>
                          <a href="assets/Inscripcion.pdf" download="Inscripcion.pdf" id="link1">
                            <font color="#050eb0">Descargar declaracion juramentada</font>
                          </a>
                          <input type="file" name="imagen" id="imagen" class="form-control form-control-sm" multiple>
                        </div>
                      </div>


                      <div class="col-sm-3" id="jorn" style="display: none">
                        <div class="form-group">
                          <label>Jornada</label>
                          <select name="jornada" id="jornada" class="form-control">
                            <option value="0">Seleccione opción</option>
                            <option value="1">Diurno</option>
                            <option value="2">Nocturno</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-sm-8" id="carga1" style="display: none">
                        <div class="form-group">
                          <label>Subir declaración juramentada</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="assets/declaracion.pdf" download="declaracion.pdf">
                            <font color="#050eb0">Descargar formato declaración</font>
                          </a>
                          <input type="file" name="docjura" id="docjura" class="form-control form-control-sm" multiple>
                        </div>
                      </div>




                    </div>



                    <div class="row">

                      <?php if ($row['jefe'] == 0) {  ?>

                        <div class="col-sm-12">
                          <label class="col-sm-12 control-label">
                            <font color="#050eb0"><strong> Los campos que debes completar a continuación son los de tu aprobador</strong></font>
                          </label>
                        </div>


                        <div class="col-sm-3">
                          <label class="col-sm-1 control-label">Jefatura</label>
                          <select class="form-control" name="jefatura" id="jefatura">
                            <option value="">Seleccione</option>
                            <?php while ($row2 = $result2->fetch_assoc()) { ?>
                              <option value="<?php echo $row2['idj']; ?>"><?php echo $row2['jefatura']; ?></option>
                            <?php } ?>
                          </select>
                        </div>

                        <div class="col-sm-4">
                          <label class="col-sm-1 control-label">Coordinación</label>
                          <select class="form-control" name="coordinacion" id="coordinacion">
                          </select>
                        </div>

                        <div class="col-sm-4">
                          <label class="col-sm-1 control-label">Aprobador</label>
                          <select class="form-control" style="text-transform:uppercase;" name="cargos" id="cargos" required>
                          </select>
                        </div>

                      <?php } else { ?>


                        <div class="col-sm-5" id='opcionesper' style="display: none">
                          <label class="col-sm-5 control-label">Detalle</label>
                          <select class="form-control" style="text-transform:uppercase;" name="opcionper" id="opcionper" required>
                          </select>
                        </div>

                        <div class="col-sm-12">
                          <!--button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#myModal">
                                          En caso de no ser su aprobador, actualicelo aquí
                                        </button -->
                          <label class="col-sm-12 control-label">
                            <font color="#050eb0"><strong> En caso de no ser su aprobador informelo al grupo efr</strong></font>
                          </label>
                        </div>


                        <input type="hidden" name="jefe" id="jefe" value="<?php echo $row['ccjefe']; ?>" class="form-control form-control-sm form-range" readonly>

                        <div id="ljefe" class="col-sm-5">
                          <label class="col-sm-1 control-label">Aprobador</label>
                          <input type="text" name="njefe" id="njefe" value="<?php echo $row['njefe']; ?>" class="form-control form-control-sm form-range" style="text-transform:uppercase;" readonly>
                        </div>

                      <?php } ?>

                    </div>


                    <br>
                    <div class="row" id="obs">
                      <div class="col-sm-10">
                        <div class="form-group">
                          <label>Observación</label>
                          <textarea class="form-control  text-uppercase" name="observacion"
                            id="observacion" style="width: 100%" maxlength="200" oninput="actualizarContador();"></textarea>
                          <p style="font-size: 12px;">
                            <font color="#050eb0">Caracteres restantes: <span id="contador">200</span></font>
                          </p>
                        </div>
                      </div>
                    </div>


                  </div>
                </div>

                <div class="wizard-footer">

                  <div class="pull-right">
                    <div id="pcaptch"></div>

                    <input type='button' class='btn btn-next btn-fill btn-primary btn-wd btn-sm' name='next' value='Siguiente' />
                    <input type='submit' class='btn btn-finish btn-fill btn-primary btn-wd btn-sm' id="finish" name='finish' value='Guardar' style='display:none'>

                  </div>
                  <div class="pull-left">
                    <input type='button' class='btn btn-previous btn-fill btn-info btn-wd btn-sm' name='previous' value='Anterior' />
                  </div>
                  <div class="clearfix"></div>
                </div>

              </form>
            </div>
          </div> <!-- wizard container -->
        </div>
      </div> <!-- row -->
    </div> <!--  big container -->

  </div>

  <input type="hidden" class="form-control form-control-sm" name="ingreso" id="ingreso" value="<?php echo $row['anti'];  ?>" readonly> </div>


  <!--  Modal  -->

  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel">Actualizar aprobador</h4>
        </div>
        <form action="actaprobador.php" method="POST">
          <div class="modal-body">

            <div class="form-group">
              <label for="recipient-name" class="control-label">Cédula del aprobador</label>
              <input type="text" class="form-control" name="codaprob" id="codaprob">
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn  btn-sm btn-primary">Guardar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Fin modal -->

  <!-- Modal mapa -->

<div class="modal fade" id="modalMapa" tabindex="-1" role="dialog" aria-labelledby="modalMapaLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalMapaLabel">Seleccionar Origen y Destino</h4>
      </div>
      <div class="modal-body">
        <iframe id="mapFrame" src="mapa.php" style="width: 100%; height: 500px; border: none;"></iframe>
      </div>
    </div>
  </div>
</div>

<!-- Fin modal mapa-->

<!-- Mostrar mapa -->

<script>
window.addEventListener('message', function (event) {
  const data = event.data;
  if (data.tipo === 'distancia') {
    document.getElementById('origen').value = data.origen || '';
    document.getElementById('coord_origen').value = data.coord_origen ? `${data.coord_origen.lat}, ${data.coord_origen.lng}` : '';
    document.getElementById('destino').value = data.destino || '';
    document.getElementById('coord_destino').value = data.coord_destino ? `${data.coord_destino.lat}, ${data.coord_destino.lng}` : '';
    document.getElementById('distancia').value = data.valor + ' km';
    // Auto cerrar modal si se desea
    // $('#modalMapa').modal('hide');
  }
});
</script>



</body>

<!--   Core JS Files   -->


</script>

<script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/js/jquery.bootstrap.wizard.js" type="text/javascript"></script>
<script src="assets/js/formatonum.js" type="text/javascript"></script>
<script src="https://www.google.com/recaptcha/api.js"></script>



<script type="text/javascript">
  var onloadCallback = function() {
    grecaptcha.render('pcaptch', {
      'sitekey': '6LdUbfocAAAAAOkDrWYRyR-Gz0V3m2NazexyEMV-'
    });
  };
</script>

<script>
  $(document).ready(function() {
    var maxFileSize = 1.5 * 1024 * 1024; // 5 MB en bytes

    $('#imagen').on('change', function() {
      var file = this.files[0];
      if (file.size > maxFileSize) {
        alert('El archivo supera el tamaño máximo permitido de 1,5 MB.');
        this.value = ''; // Limpiar el campo de archivo
      } else {
        $('#errorMsg').text(''); // Limpiar cualquier mensaje de error previo
      }
    });


  });
</script>

<script>
  $(document).ready(function() {
    var maxFileSize = 1.5 * 1024 * 1024; // 5 MB en bytes

    $('#docjura').on('change', function() {
      var file = this.files[0];
      if (file.size > maxFileSize) {
        alert('El archivo supera el tamaño máximo permitido de 1,5 MB.');
        this.value = ''; // Limpiar el campo de archivo
      } else {
        $('#errorMsg').text(''); // Limpiar cualquier mensaje de error previo
      }
    });


  });
</script>
<!--  Plugin for the Wizard -->
<script src="assets/js/gsdk-bootstrap-wizard.js"></script>

<!--  More information about jquery.validate here: http://jqueryvalidation.org/	 -->
<script src="assets/js/jquery.validate.min.js"></script>
<script src="assets/js/formatonum.js" type="text/javascript"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Ejecutar cuando se muestre el div de actividad
    const actividadSelect = document.getElementById('actividad');
    const wsContainer = document.getElementById('ws-response');
    const selectedContainer = document.getElementById('selected-beneficiaries-container');
    const selectedList = document.getElementById('selected-beneficiaries-list');

    wsContainer.style.display = 'block';

    if (actividadSelect && wsContainer) {
      actividadSelect.addEventListener('change', function() {
        // Obtener documento y tipo del formulario
        const documento = document.querySelector('input[name="documento"]').value;
        const tipoDocumento = 'CO1C'; // Valor fijo 

        // Realizar petición AJAX
        fetch('Services/grupoFamiliarCore.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `cc_colaborador=${documento}&tipo_cc=${tipoDocumento}`
          })
          .then(response => response.json())
          .then(data => {
            if (data.error) {
              wsContainer.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
              return;
            }

            let html = `
                    <div class="alert alert-success">
                        <strong>Titular:</strong> ${data.titular.nombre} (${data.titular.documento})
                    </div>
                `;

            if (data.total > 0) {
              html += `<div class="mt-3">
                        <h5 class="text-primary">Beneficiarios registrados (${data.total}):</h5>
                        <ul class="list-group">`;

              data.beneficiarios.forEach(b => {
                switch (b.parentesco) {
                  case 'SUB-0002':
                    b.parentesco = 'Cónyuge - Compañero';
                    break;
                  case 'SUB-0003':
                    b.parentesco = 'Hijo';
                    break;
                  case 'SUB-0004':
                    b.parentesco = 'Hermano';
                    break;
                  case 'SUB-0005':
                    b.parentesco = 'Hijastro';
                    break;
                  case 'SUB-0006':
                    b.parentesco = 'Otro (Sobrino, nieto...)';
                    break;
                  case 'SUB-0007':
                    b.parentesco = 'Padre - Madre Biológico';
                    break;
                  case 'SUB-0008':
                    b.parentesco = 'Padre';
                    break;
                  case 'SUB-0009':
                    b.parentesco = 'Madre';
                    break;
                  case 'SUB-0010':
                    b.parentesco = 'Cónyuge Cuidador';
                    break;
                  default:
                    break;
                }

                switch (b.tipoDocumentoBen) {
                  case 'CO1C':
                    b.tipoDocumentoBen = 'Cédula de Ciudadanía';
                    break;
                  case 'CO1D':
                    b.tipoDocumentoBen = 'Carnet Diplomático';
                    break;
                  case 'CO1E':
                    b.tipoDocumentoBen = 'Cédula de Extranjería';
                    break;
                  case 'CO1L':
                    b.tipoDocumentoBen = 'Registro Civil';
                    break;
                  case 'CO1N':
                    b.tipoDocumentoBen = 'NIT';
                    break;
                  case 'CO1P':
                    b.tipoDocumentoBen = 'Pasaporte';
                    break;
                  case 'CO1R':
                    b.tipoDocumentoBen = 'Salvoconducto de Permanencia';
                    break;
                  case 'CO1S':
                    b.tipoDocumentoBen = 'Sin Identificación del Exterior';
                    break;
                  case 'CO1T':
                    b.tipoDocumentoBen = 'Tarjeta de Identidad ';
                    break;
                  case 'CO1V':
                    b.tipoDocumentoBen = 'Permiso Especial de Permanencia';
                    break;
                  case 'CO1X':
                    b.tipoDocumentoBen = 'Tarjeta de Extranjería';
                    break;
                  case 'CO1Y':
                    b.tipoDocumentoBen = 'Permiso por Protección Temporal';
                    break;
                  default:
                    break;
                }

                const uniqueId = `benef-${b.documento}`;
                html += `
                        <div class="form-check border rounded shadow-sm bg-light d-flex align-items-start gap-1">
                          <input type="checkbox" class="form-check-input mt-1 beneficiary-checkbox" 
                                id="${uniqueId}" value="${b.documento}" 
                                data-name="${b.nombre}" data-parentesco="${b.parentesco}" data-tipodocumentoben="${b.tipoDocumentoBen}" data-catsalarial="${b.catSalarial}">

                          <label class="form-check-label" for="${uniqueId}">
                            <div class="select-beneficiary mb-2 p-2 border rounded shadow-sm bg-light">
                              <h6 class="text-success-emphasis">${b.nombre}</h6><br>
                              <small>${b.tipoDocumentoBen} <br> ${b.documento}</small><br>
                              <span class="badge text-white" bg-gray bg-opacity-25>${b.parentesco}</span>
                            </div>
                          </label>
                      </div>`;
              });

              html += `</div>
                        <button type="button" class="btn btn-primary btn-sm mt-2" id="add-beneficiaries-btn">
                            Añadir seleccionados
                        </button>
                    </div>`;
              wsContainer.innerHTML = html;

              // Evento para el botón de añadir
              document.getElementById('add-beneficiaries-btn').addEventListener('click', function() {
                addSelectedBeneficiaries();
              });
            } else {
              html += `<div class="alert alert-warning mt-3">
                        No se encontraron beneficiarios registrados
                    </div>`;
              wsContainer.innerHTML = html;
            }

          })
          .catch(error => {
            wsContainer.innerHTML = `<div class="alert alert-danger">Error en la conexión</div>`;
          });
      });
    }

    function addSelectedBeneficiaries() {
      const checkboxes = document.querySelectorAll('.beneficiary-checkbox:checked');
      selectedList.innerHTML = '';

      if (checkboxes.length === 0) {
        selectedContainer.style.display = 'none';
        return;
      }

      selectedContainer.style.display = 'block';

      checkboxes.forEach((checkbox, index) => {
        const doc = checkbox.value;
        const name = checkbox.dataset.name;
        const parentesco = checkbox.dataset.parentesco;
        const catSalarial = checkbox.dataset.catsalarial;
        const tipoDocumentoBen = checkbox.dataset.tipodocumentoben;

        // Crear campos ocultos para el formulario
        selectedList.innerHTML += `
                <div class="selected-beneficiary mb-2 p-2 border rounded">
                    <span>${name} (${doc}) - ${parentesco}</span>
                    <input type="hidden" name="beneficiarios[${index}][documento]" value="${doc}">
                    <input type="hidden" name="beneficiarios[${index}][nombre]" value="${name}">
                    <input type="hidden" name="beneficiarios[${index}][parentesco]" value="${parentesco}">
                    <input type="hidden" name="beneficiarios[${index}][catSalarial]" value="${catSalarial}">
                    <input type="hidden" name="beneficiarios[${index}][tipoDocumentoBen]" value="${tipoDocumentoBen}">
                    <button type="button" class="btn btn-sm btn-danger remove-beneficiary">×</button>
                </div>
            `;
      });

      // Agregar eventos para eliminar
      document.querySelectorAll('.remove-beneficiary').forEach(btn => {
        btn.addEventListener('click', function() {
          this.closest('.selected-beneficiary').remove();
          if (document.querySelectorAll('.selected-beneficiary').length === 0) {
            selectedContainer.style.display = 'none';
          }
        });
      });
    }

  });
</script>

</html>