<?php

     date_default_timezone_set("America/Lima");
     session_start();

			include("conecta.php");
     
      $sol = mysqli_real_escape_string($conexion,(strip_tags($_POST["sol"],ENT_QUOTES)));
      $cli = mysqli_real_escape_string($conexion,(strip_tags($_POST["cedula"],ENT_QUOTES)));
      

      

      if (!isset($cli)) {
     	header("Location: login.php");
      }

  
			  $result = $conexion ->query("SELECT c.codigo,c.cedula,c.nombres,c.cargo,j.idj AS coddir,j.descripcion AS direccion, j1.idj codger ,j1.descripcion AS gerencia,
                                            j2.descripcion AS jefatura, j3.descripcion AS coordinacion,c.cargo,c.jefe,c1.cedula AS ccjefe,c1.nombres as njefe
                                       FROM colaboradores c
                                       LEFT JOIN jeranquia j ON c.direccion = j.idj
                                       LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
                                       LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
                                       LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
                                       LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
                                      WHERE c.codigo = $cli");

        $row = $result -> fetch_assoc();
        

        $result1 = $conexion ->query("SELECT b.beneficio grupo, b1.beneficio nbeneficio,b1.idb,s.fecha,duracion,
                                             CASE when s.beneficio = '16' then concat(cb.detalle,' - ',substring(s.observacion,5,length(s.observacion)))
																						      else s.observacion end as observacion,
                                             fechasolicitud,fechaaprob,
                                              CASE when unidadmedida = 'H' then 'Horas'
                                                  when unidadmedida = 'D' then 'Días'
                                                  when unidadmedida = 'M' then 'Meses' 
                                                  ELSE unidadmedida END AS unidadmedida,
                                              s.aprobador,autoriza,calificacion,c1.detalle as motivo,telefono,fechafin,s.valor,
                                              CASE when modalidad = '1' then 'Suplementaria'
                                                   when modalidad = '2' then 'Autonomo' END AS modalidad,
                                              c.detalle fcia,evidencia,
                                              CASE when s.estado = 'P' then 'Pendiente'
                                                  when s.estado = 'A' then 'Aprobado'
                                                  when s.estado = 'R' then 'Rechazado' end estado, evidencia,c2.detalle nescolaridad,
                                              beneficiario,docben,c3.detalle nparentesco,
                                              CASE when evidencia1 = '' then 'Diurno' else 'Nocturno' end as jornada, evidencia1,
                                              CASE when s.beneficio = 33 then cb1.detalle end as convocatoria, 
                                              dp.origen,dp.destino,dp.distancia,CASE WHEN dp.tipov = 1 THEN 'Moto' WHEN dp.tipov = 2 THEN 'Automovil' END as tipov, 
                                              CASE WHEN dp.tiporuta = 1 THEN 'Ida y vuelta' ELSE 'Solo ida' END as ruta,dp.corigen,dp.cdestino,dp.cenco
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
                                        WHERE s.ids = $sol");


        $row1 = $result1 -> fetch_assoc();

        $fech = $row1['fecha'];
        $dt = new DateTime($fech);
        $fechanw =  $dt->format("d/m/Y H:i");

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

    


		<script language="javascript">
      window.addEventListener('load', function() {
      
      var idb = $("#beneficio").val();
                     
                     if (idb == 5) {
                      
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
                      document.getElementById('hora').style.display = 'none';
                      document.getElementById('flexi').style.display = 'none';
                      document.getElementById('beneficiario').style.display = 'none';
                      document.getElementById('docben').style.display = 'none';
                      document.getElementById('edad').style.display = 'none';
                      document.getElementById('escol').style.display = 'none';
                      document.getElementById('paren').style.display = 'none';
                      document.getElementById('jorn').style.display = 'none';
                      document.getElementById('carga1').style.display = 'none';
                      document.getElementById('convoca').style.display = 'none';
                     }
                     else if (idb == 7 || idb == 6 || idb == 18){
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
                          document.getElementById('hora').style.display = 'none';
                          document.getElementById('flexi').style.display = 'none';
                          document.getElementById('beneficiario').style.display = 'none';
                          document.getElementById('docben').style.display = 'none';
                          document.getElementById('edad').style.display = 'none';
                          document.getElementById('escol').style.display = 'none';
                          document.getElementById('paren').style.display = 'none';
                          document.getElementById('jorn').style.display = 'none';
                          document.getElementById('carga1').style.display = 'none';
                          document.getElementById('convoca').style.display = 'none';
                     }
                     else if (idb == 19){
                          document.getElementById('dur').style.display = 'block';
                          document.getElementById('fec').style.display = 'block';
                          document.getElementById('fecf').style.display = 'block';                     
                          document.getElementById('telef').style.display = 'none';
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('lineacd').style.display = 'none';
                          document.getElementById('valor').style.display = 'none';
                          document.getElementById('modali').style.display = 'none';
                          document.getElementById('frec').style.display = 'none';
                          document.getElementById('carga').style.display = 'block';
                          document.getElementById('hora').style.display = 'none';
                          document.getElementById('flexi').style.display = 'none';
                          document.getElementById('beneficiario').style.display = 'block';
                          document.getElementById('docben').style.display = 'none';
                          document.getElementById('edad').style.display = 'none';
                          document.getElementById('escol').style.display = 'none';
                          document.getElementById('paren').style.display = 'block';
                          document.getElementById('jorn').style.display = 'none';
                          document.getElementById('carga1').style.display = 'none';
                          document.getElementById('convoca').style.display = 'none';
                     }
                     else if(idb == 10)
                     {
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
                          document.getElementById('hora').style.display = 'none';
                          document.getElementById('flexi').style.display = 'none';
                          document.getElementById('beneficiario').style.display = 'none';
                          document.getElementById('docben').style.display = 'none';
                          document.getElementById('edad').style.display = 'none';
                          document.getElementById('escol').style.display = 'none';
                          document.getElementById('paren').style.display = 'none';
                          document.getElementById('jorn').style.display = 'none';
                          document.getElementById('carga1').style.display = 'none';
                          document.getElementById('convoca').style.display = 'none';
                          $.post("linea.php", { idb: idb }, function(data){
                          
										      $("#tipoc").html(data);
                          })
                     }
                     else if(idb == 9)
                     {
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
                          document.getElementById('hora').style.display = 'none';
                          document.getElementById('flexi').style.display = 'none';
                          document.getElementById('beneficiario').style.display = 'none';
                          document.getElementById('docben').style.display = 'none';
                          document.getElementById('edad').style.display = 'none';
                          document.getElementById('escol').style.display = 'none';
                          document.getElementById('paren').style.display = 'none';
                          document.getElementById('jorn').style.display = 'none';
                          document.getElementById('carga1').style.display = 'none';
                          document.getElementById('convoca').style.display = 'none';
                          $.post("linea.php", { idb: idb }, function(data){
                          
										      $("#tipoc").html(data);
                          })
                     }
                     else if(idb == 15)
                     {
                          document.getElementById('telef').style.display = 'none';
                          document.getElementById('lineacd').style.display = 'none';
                          document.getElementById('dur').style.display = 'none';
                          document.getElementById('fec').style.display = 'none';
                          document.getElementById('fecf').style.display = 'none';                     
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('valor').style.display = 'none';
                          document.getElementById('modali').style.display = 'block';
                          document.getElementById('carga').style.display = 'none';
                          document.getElementById('hora').style.display = 'none';
                          document.getElementById('flexi').style.display = 'none';
                          document.getElementById('beneficiario').style.display = 'none';
                          document.getElementById('docben').style.display = 'none';
                          document.getElementById('edad').style.display = 'none';
                          document.getElementById('escol').style.display = 'none';
                          document.getElementById('paren').style.display = 'none';
                          document.getElementById('jorn').style.display = 'none';
                          document.getElementById('carga1').style.display = 'none';
                          document.getElementById('convoca').style.display = 'none';
                          $("#mod").on('change', function () {
                              $("#mod option:selected").each(function () {
                                  md=$(this).val();
                                  if (md == 1) {

                                     document.getElementById('frec').style.display = 'block';

                                     $.post("linea.php", { idb: idb }, function(data){                          
										                 $("#frecia").html(data);
                                      })                                    
                                   }
                                   else{
                                    document.getElementById('frec').style.display = 'none';
                                   }
                                })
                             })
                     }
                     else if (idb == 24 || idb == 9 || idb == 28 || idb == 29){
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
                          document.getElementById('hora').style.display = 'none';
                          document.getElementById('flexi').style.display = 'none';
                          document.getElementById('beneficiario').style.display = 'none';
                          document.getElementById('docben').style.display = 'none';
                          document.getElementById('edad').style.display = 'none';
                          document.getElementById('escol').style.display = 'none';
                          document.getElementById('paren').style.display = 'none';
                          document.getElementById('jorn').style.display = 'none';
                          document.getElementById('carga1').style.display = 'none';
                          document.getElementById('convoca').style.display = 'none';
                     }
                     else if ( idb == 20 || idb == 22){
                          document.getElementById('dur').style.display = 'block';
                          document.getElementById('fec').style.display = 'block';
                          document.getElementById('fecf').style.display = 'block';                     
                          document.getElementById('telef').style.display = 'none';
                          document.getElementById('tiem').style.display = 'none';
                          document.getElementById('lineacd').style.display = 'none';
                          document.getElementById('valor').style.display = 'none';
                          document.getElementById('modali').style.display = 'none';
                          document.getElementById('frec').style.display = 'none';
                          document.getElementById('carga').style.display = 'block';
                          document.getElementById('hora').style.display = 'none';
                          document.getElementById('flexi').style.display = 'none';
                          document.getElementById('horas').style.display = 'none';
                          document.getElementById('beneficiario').style.display = 'none';
                          document.getElementById('docben').style.display = 'none';
                          document.getElementById('edad').style.display = 'none';
                          document.getElementById('escol').style.display = 'none';
                          document.getElementById('paren').style.display = 'none';
                          document.getElementById('jorn').style.display = 'none';
                          document.getElementById('carga1').style.display = 'none';
                          document.getElementById('convoca').style.display = 'none';
                     }
                     else if (idb == 21){
                          var fc = $("#fecha").val();
                          var hr = (fc.substring(11));
                          document.getElementById("horab").value = hr;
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
                          document.getElementById('hora').style.display = 'block';
                          document.getElementById('flexi').style.display = 'none';
                          document.getElementById('beneficiario').style.display = 'none';
                          document.getElementById('docben').style.display = 'none';
                          document.getElementById('edad').style.display = 'none';
                          document.getElementById('escol').style.display = 'none';
                          document.getElementById('paren').style.display = 'none';
                          document.getElementById('jorn').style.display = 'none';
                          document.getElementById('carga1').style.display = 'none';
                          document.getElementById('convoca').style.display = 'none';
                     }
                     else if (idb == 12){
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
                       document.getElementById('hora').style.display = 'none';
                       document.getElementById('flexi').style.display = 'none';
                       document.getElementById('beneficiario').style.display = 'none';
                       document.getElementById('docben').style.display = 'none';
                       document.getElementById('edad').style.display = 'none';
                       document.getElementById('escol').style.display = 'none';
                       document.getElementById('paren').style.display = 'none';
                       document.getElementById('jorn').style.display = 'none';
                       document.getElementById('carga1').style.display = 'none';
                       document.getElementById('convoca').style.display = 'none';
                     }
                     else if (idb == 27){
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
                       document.getElementById('hora').style.display = 'none';
                       document.getElementById('flexi').style.display = 'block';
                       document.getElementById('beneficiario').style.display = 'none';
                       document.getElementById('docben').style.display = 'none';
                       document.getElementById('edad').style.display = 'none';
                       document.getElementById('escol').style.display = 'none';
                       document.getElementById('paren').style.display = 'none';
                       document.getElementById('jorn').style.display = 'none';
                       document.getElementById('carga1').style.display = 'none';
                       document.getElementById('convoca').style.display = 'none';
                     }
                     else if (idb == 30 || idb == 32){
                       document.getElementById('telef').style.display = 'none';
                       document.getElementById('fecf').style.display = 'none';
                       document.getElementById('dur').style.display = 'none';
                       document.getElementById('tiem').style.display = 'none';
                       document.getElementById('fec').style.display = 'none';
                       document.getElementById('lineacd').style.display = 'none';
                       document.getElementById('valor').style.display = 'none';
                       document.getElementById('modali').style.display = 'none';
                       document.getElementById('frec').style.display = 'none';
                       document.getElementById('carga').style.display = 'block';
                       document.getElementById('hora').style.display = 'none';
                       document.getElementById('flexi').style.display = 'none';
                       document.getElementById('beneficiario').style.display = 'block';
                       document.getElementById('docben').style.display = 'block';
                       document.getElementById('edad').style.display = 'block';
                       document.getElementById('escol').style.display = 'block';
                       document.getElementById('paren').style.display = 'none';
                       document.getElementById('finish').style.display = 'block';  
                       document.getElementById('convoca').style.display = 'none';

                       var esc = $("#escolaridad").val();
                          if (esc == "Universidad")
                            {
                              document.getElementById('jorn').style.display = 'block';   
                              var jd = $("#jornada").val();
                              if (jd == 'Nocturno') {
                                  document.getElementById('carga1').style.display = 'block';  
                               }
                               else{
                                     document.getElementById('carga1').style.display = 'none';
                                   }
                            }
                            else{
                              document.getElementById('jorn').style.display = 'none';  
                            }
                          }      
                                  
                     else if (idb == 31){
                       document.getElementById('telef').style.display = 'none';
                       document.getElementById('fecf').style.display = 'none';
                       document.getElementById('dur').style.display = 'none';
                       document.getElementById('tiem').style.display = 'none';
                       document.getElementById('fec').style.display = 'none';
                       document.getElementById('lineacd').style.display = 'none';
                       document.getElementById('valor').style.display = 'none';
                       document.getElementById('modali').style.display = 'none';
                       document.getElementById('frec').style.display = 'none';
                       document.getElementById('carga').style.display = 'block';
                       document.getElementById('hora').style.display = 'none';
                       document.getElementById('flexi').style.display = 'none';
                       document.getElementById('beneficiario').style.display = 'block';
                       document.getElementById('docben').style.display = 'none';
                       document.getElementById('edad').style.display = 'none';
                       document.getElementById('escol').style.display = 'none';
                       document.getElementById('paren').style.display = 'block';
                       document.getElementById('jorn').style.display = 'none';
                       document.getElementById('carga1').style.display = 'none';
                       document.getElementById('convoca').style.display = 'none';
                     }
                     else if (idb == 33){
                       document.getElementById('telef').style.display = 'none';
                       document.getElementById('fecf').style.display = 'none';
                       document.getElementById('dur').style.display = 'none';
                       document.getElementById('tiem').style.display = 'none';
                       document.getElementById('fec').style.display = 'none';
                       document.getElementById('lineacd').style.display = 'none';
                       document.getElementById('valor').style.display = 'none';
                       document.getElementById('modali').style.display = 'none';
                       document.getElementById('frec').style.display = 'none';
                       document.getElementById('carga').style.display = 'block';
                       document.getElementById('hora').style.display = 'none';
                       document.getElementById('flexi').style.display = 'none';
                       document.getElementById('beneficiario').style.display = 'none';
                       document.getElementById('docben').style.display = 'none';
                       document.getElementById('edad').style.display = 'none';
                       document.getElementById('escol').style.display = 'none';
                       document.getElementById('paren').style.display = 'nne';
                       document.getElementById('jorn').style.display = 'none';
                       document.getElementById('carga1').style.display = 'none';
                       document.getElementById('convoca').style.display = 'block';
                     }else if(idb == 34)
                      {
                         document.getElementById('telef').style.display = 'none';
                         document.getElementById('lineacd').style.display = 'none';
                         document.getElementById('dur').style.display = 'none';
                         document.getElementById('fec').style.display = 'block';
                         document.getElementById('fecf').style.display = 'none';    
                         document.getElementById('tiem').style.display = 'none';
                         document.getElementById('valor').style.display = 'none';
                         document.getElementById('modali').style.display = 'none';
                         document.getElementById('frec').style.display = 'none';
                         document.getElementById('carga').style.display = 'none';
                         document.getElementById('hora').style.display = 'none';
                         document.getElementById('flexi').style.display = 'none';
                         document.getElementById('beneficiario').style.display = 'none';
                         document.getElementById('docben').style.display = 'none';
                         document.getElementById('edad').style.display = 'none';
                         document.getElementById('escol').style.display = 'none';
                         document.getElementById('paren').style.display = 'none';
                         document.getElementById('finish').style.display = 'block'; 
                         document.getElementById('jorn').style.display = 'none';
                         document.getElementById('carga1').style.display = 'none';
                         document.getElementById('convoca').style.display = 'none';
                         document.getElementById('tipov').style.display = 'block';
                         document.getElementById('bmapa').style.display = 'block';
                         document.getElementById('bdistancia').style.display = 'block';
                         document.getElementById('borigen').style.display = 'block';
                         document.getElementById('bdestino').style.display = 'block';
                         document.getElementById('tipor').style.display = 'block';
                         document.getElementById('numcenco').style.display = 'block';                      
                        
                     }
                      else {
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
                       document.getElementById('hora').style.display = 'none';
                       document.getElementById('flexi').style.display = 'none';
                       document.getElementById('beneficiario').style.display = 'none';
                       document.getElementById('docben').style.display = 'none';
                       document.getElementById('edad').style.display = 'none';
                       document.getElementById('escol').style.display = 'none';
                       document.getElementById('paren').style.display = 'none';
                       document.getElementById('jorn').style.display = 'none';
                       document.getElementById('carga1').style.display = 'none';
                       document.getElementById('convoca').style.display = 'none';
                     }
      
      });
   
     </script>

    


</head>

<body>



<div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg')" width="80%" height="90%">

    <!--   Creative Tim Branding   -->


    <!--   Big container   -->
    <div class="container">


        <div class="row">
        <div class="col-sm-8 col-sm-offset-2">


            <!--      Wizard container        -->
            <div class="wizard-container">
                <div class="card wizard-card" data-color="blue" id="wizard">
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
																				<input type="text" class="form-control form-control-sm" name="codigo" value="<?php echo $row['codigo'];  ?>" readonly	>														  </div>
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
                                          <input type="text" class="form-control" name="grupo" id="grupo" value="<?php echo $row1['grupo']; ?>" readonly>
                                      </div>
                                    </div>

																		  <div class="col-sm-7">
                                       <div class="form-group" >
																				 <label>Beneficio</label>
                                         <input type="hidden" class="form-control" name="beneficio" id="beneficio" value="<?php echo $row1['idb']; ?>" readonly>
                                         <input type="text" class="form-control" name="nbeneficio" id="nbeneficio" value="<?php echo $row1['nbeneficio']; ?>" readonly>
																					</select>
                                       </div>
                                      </div>
                                </div>
                                <!--  onchange="return verdescrip.obligatorios(this);"  -->

																<!--<div class="row">
																		SELECT b.beneficio grupo, b1.beneficio nbeneficio,fecha,duracion,observacion,fechasolicitud,fechaaprob,
                                              CASE when unidadmedida = 'H' then 'Horas'
                                                  when unidadmedida = 'D' then 'Días'
                                                  when unidadmedida = 'M' then 'Meses' 
                                                  ELSE unidadmedida END AS unidadmedida,
                                              s.aprobador,autoriza,calificacion,motivo,telefono,fechafin,valor,modalidad,
                                              frecuencia,evidencia,
                                              CASE when s.estado = 'P' then 'Pendiente'
                                                  when s.estado = 'A' then 'Aprobado'
                                                  when s.estado = 'R' then 'Rechazado' end estado
																</div>  -->

																<div class="row" id="detalle">
																	<div class="col-sm-3" id="fec">
																			<div class="form-group">
																					<label>Fecha</label>
																					<input type="text" class="form-control" name="fecha" id="fecha" value="<?php echo  $fechanw; ?>" readonly>
																			</div>
																	</div>

																	<div class="col-sm-2" id="dur">
																			<div class="form-group">
																					<label>Duración</label>
																					<input type="text" class="form-control" name="duracion" id="duracion" value="<?php echo $row1['duracion'];?>" readonly>
																			</div>
																	</div>

																	<div class="col-sm-3" id="tiem">
																			<div class="form-group">
																				<label>Tiempo</label>
                                        <input type="text" class="form-control" name="tiempo" id="tiempo" value="<?php echo $row1['unidadmedida'];?>" readonly>

																			</div>
																	</div>

                                  <div class="col-sm-3" id="telef">
																			<div class="form-group" >
																				<label>Teléfono</label>
																				<input type="text" name="telefono" id="telefono" class="form-control form-control-sm" value="<?php echo $row1['telefono'];?>" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="fecf">
																			<div class="form-group">
																					<label>Fecha Fin</label>
                                          <input type="text" name="fechafin" id="fechafin" class="form-control form-control-sm" value="<?php echo $row1['fechafin'];?>" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-4" id="lineacd">
																			<div class="form-group">
																					<label>Motivo</label>
                                          <input type="text" name="motivo" id="motivo" class="form-control form-control-sm" value="<?php echo $row1['motivo'];?>" readonly>
                                          </select>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="valor">
																			<div class="form-group" >
																				<label>Monto</label>
																				<input type="text" name="monto" id="monto" class="form-control form-control-sm form-range" value="<?php echo $row1['valor'];?>" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="modali">
																			<div class="form-group" >
																				<label>Modalidad</label>
																				<input type="text" name="modalidad" id="modalidad" class="form-control form-control-sm form-range" value="<?php echo $row1['modalidad'];?>" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-4" id="frec">
																			<div class="form-group" >
																				<label>Frecuencia</label>
                                        <input type="text" name="fcia" id="fcia" class="form-control form-control-sm form-range" value="<?php echo $row1['fcia'];?>" readonly>
																			</div>
																	</div> 

                                  <div class="col-sm-4" id="flexi">
																			<div class="form-group" >
                                        <input type="text" name="flexible" id="flexible" class="form-control form-control-sm form-range" value="<?php echo $row1['fcia'];?>" readonly>
																			</div>
																	</div> 

                                  <div class="col-sm-4" id="escol">
																			<div class="form-group" >
                                        <label>Escolaridad</label>
                                        <input type="text" name="escolaridad" id="escolaridad" class="form-control form-control-sm form-range" value="<?php echo $row1['nescolaridad'];?>" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-4" id="convoca" style="display: none">
																			<div class="form-group" >
                                        <label>Convocatoria</label>
                                        <input type="text" name="convocatoria" id="convocatoria" class="form-control form-control-sm form-range" value="<?php echo $row1['convocatoria'];?>" readonly>
																			</div>
																	</div>


                                  <div class="col-sm-5" id="beneficiario">
																			<div class="form-group" >
																				<label>Nombres beneficiario</label>
                                        <input type="text" name="beneficiario" id="beneficiario" class="form-control form-control-sm form-range" value="<?php echo $row1['beneficiario'];?>" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="docben">
																			<div class="form-group" >
																				<label>Doc beneficiario</label>
                                        <input type="text" name="numdoc" id="numdoc" class="form-control form-control-sm form-range" value="<?php echo $row1['docben'];?>" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-4" id="paren" style="display: none">
																			<div class="form-group" >
																				<label>Parentesco</label>
                                        <input type="text" name="parentesco" id="parentesco" class="form-control form-control-sm form-range" value="<?php echo $row1['nparentesco'];?>" readonly>
																			</div>
																	</div>

                                  
                                  <div class="col-sm-3" id="tipov" style="display: none"> 
                                      <div class="form-group" >
                                         <label>Tipo vehiculo</label>
                                         <input type="text" name="vehiculo" id="vehiculo" value="<?php echo $row1['tipov'];?>" class="form-control form-control-sm" readonly>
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
                                      <input type="text" class="form-control form-control-sm" id="distancia" name="distancia" value="<?php echo $row1['distancia'];?>" readonly>
                                    </div>  
                                  </div>   
                                  
                                  <div class="col-sm-5" id="borigen" style="display: none"> 
                                    <div class="form-group">
                                      <label for="origen">Origen</label>
                                      <input type="text" class="form-control form-control-sm" id="origen" name="origen" value="<?php echo $row1['origen'];?>" readonly>
                                    </div>
                                  </div>

                                  <div class="col-sm-4" id="bdestino" style="display: none"> 
                                    <div class="form-group">
                                      <label for="destino">Destino</label>
                                      <input type="text" class="form-control form-control-sm" id="destino" name="destino" value="<?php echo $row1['destino'];?>" readonly>
                                    </div>
                                  </div>   
                                  
                                  <div class="col-sm-2  bg-white rounded" id="tipor" style="display: none"> 
                                    <div class="form-check" style="white-space: nowrap;">
                                    <label for="tiporuta">Tiporuta</label>
                                    <input type="text" class="form-control form-control-sm" id="tiporuta" name="tiporuta" value="<?php echo $row1['ruta'];?>" readonly>
                                    </div>
                                  </div>
     
                                              
                                  <div class="col-sm-3" style="display: none"> 
                                    <div class="form-group">
                                      <label for="coord_origen">Coord Origen</label>
                                      <input type="text" class="form-control form-control-sm" id="coord_origen" name="coord_origen" value="<?php echo $row1['corigen'];?>" readonly>
                                    </div>
                                  </div>        
    
                                  <div class="col-sm-3" style="display: none"> 
                                    <div class="form-group">
                                      <label for="coord_destino">Coord Destino</label>
                                      <input type="text" class="form-control form-control-sm" id="coord_destino" name="coord_destino" value="<?php echo $row1['cdestino'];?>" readonly>
                                    </div>
                                  </div> 

                                  <div class="col-sm-4" id="numcenco" style="display: none"> 
                                      <div class="form-group" >
                                         <label>Cenco a cargar</label>
                                         <input type="text" name="cenco" id="cenco" maxlength="10" value="<?php echo $row1['cenco'];?>" class="form-control form-control-sm" readonly>
                                      </div>
                                  </div>

                                  <div class="col-sm-3" id="edad">
																			<div class="form-group" >
																				<label>Edad</label>
																				<input type="text" name="edadben" id="edadben" class="form-control form-control-sm form-range" value="<?php echo $row1['duracion'];?>" readonly>
																			</div>
																	</div>
                              
                                  <div class="col-sm-3" id="carga">
																			<div class="form-group" >
																				<label>Evidencia</label>
																			  <form action="evidencia.php" method="POST" target="_blank">
                                          <input type="hidden" name='arch' value="<?php echo $row1['evidencia']; ?>">
                                          <input type='submit' class='btn btn-previous btn-fill btn-info btn-wd btn-sm' value="Ver evidencia">
                                        </form>
                                      </div>
																	</div>

                                  <div class="col-sm-3" id="hora">
																			<div class="form-group" >
																				<label>Hora</label>
																				<input type="text" name="horab" id="horab" class="form-control form-control-sm form-range" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-2" id="jorn" >
																			<div class="form-group" >
																				<label>Jornada</label>
                                        <input type="text" name="jornada" id="jornada" class="form-control form-control-sm form-range" value="<?php echo $row1['jornada'];?>" readonly>
																			</div>
																	</div>

                                  <div class="col-sm-3" id="carga1" >
																			<div class="form-group" >
																				<label>Declaración juramentada</label>
																			  <form action="evidencia.php" method="POST" target="_blank">
                                          <input type="hidden" name='arch' value="<?php echo $row1['evidencia1']; ?>">
                                          <input type='submit' class='btn btn-previous btn-fill btn-info btn-wd btn-sm' value="Ver evidencia">
                                        </form>
																			</div>
																	</div>


															</div>

                              <div class="row">
                                   <div class="col-sm-10">
                                     <div class="form-group">
                                         <label>Observación</label>
                                         <textarea class="form-control  text-uppercase" name="observacion"
                                           id="observacion" style="width: 100%" readonly><?php echo $row1['observacion']; ?></textarea>
                                     </div>
                                   </div>
                               </div>


                            </div>
                        </div>

                        <div class="wizard-footer">
                           <div class="pull-right" >
                              <div id="pcaptch"></div>

                              <input type='button' class='btn btn-next btn-fill btn-primary btn-wd btn-sm' name='next' value='Siguiente' />
                              <input type='submit' class='btn btn-finish btn-fill btn-primary btn-wd btn-sm' id="finish" name='finish' value='Salir' style='display:none'  onclick="window.close()">

                            </div>
                            <div class="pull-left">
                               <input type='button' class='btn btn-previous btn-fill btn-info btn-wd btn-sm' name='previous' value='Anterior' />
                            </div>
                            <div class="clearfix"></div>

                        </div>

                </div>
            </div> <!-- wizard container -->
        </div>
        </div> <!-- row -->
    </div> <!--  big container -->

</div>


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
				'sitekey' : '6LdUbfocAAAAAOkDrWYRyR-Gz0V3m2NazexyEMV-'
			});
		};
	</script>


	<!--  Plugin for the Wizard -->
	<script src="assets/js/gsdk-bootstrap-wizard.js"></script>

	<!--  More information about jquery.validate here: http://jqueryvalidation.org/	 -->
	<script src="assets/js/jquery.validate.min.js"></script>
  <script src="assets/js/formatonum.js" type="text/javascript"></script>


</html>
