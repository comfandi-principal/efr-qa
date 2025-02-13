$(document).ready(function(){
    $("#grupo").on('change', function () {
        $("#grupo option:selected").each(function () {
            idb=$(this).val();
            $.post("beneficio.php", { idb: idb }, function(data){
                $("#beneficio").html(data);
            });
        });
   });

});

    $(document).ready(function(){
            $("#beneficio").on('change', function () {
                    $("#beneficio option:selected").each(function () {
                            idb=$(this).val();
                            $.post("descripcionben.php", { idb: idb }, function(data){
             alert(data);
                                    $("#descripcionben").html(data);

                document.getElementById('detalle').style.display='block';

                var anti = document.getElementById("ingreso").value;
                var cod = document.getElementById("codigo").value;
                
                if ((anti < 6 && idb == 28) || (anti < 6 && idb == 30) || (anti < 6 && idb == 31) || anti < 6 && idb == 32)
                {
                  alert ("Para solicitar este beneficio minimo debe haber estado vinculado a Comfandi 6 meses ...");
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
                }
                else if (idb == 29 && anti < 36)
                {
                  alert ("Para solicitar este beneficio minimo debe haber estado vinculado a Comfandi 3 años ...");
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
                }

                else if (idb == 5) { 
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
                }
                else if (idb == 16) { 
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
                  document.getElementById('obs').style.display = 'none';  
                  document.getElementById('finish').style.display = 'block'; 
                  document.getElementById('opcionesper').style.display = 'block';
                  document.getElementById('jorn').style.display = 'none';
                  document.getElementById('carga1').style.display = 'none';
                  document.getElementById('ljefe').style.display = 'block';
                  document.getElementById('convoca').style.display = 'none';
                  $.post("linea.php", { idb: idb }, function(data){
                     
                    $("#opcionper").html(data);
                  })
 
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
             }
                else if ( idb == 19 ){
                     document.getElementById('dur').style.display = 'block';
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
                else if (idb == 24 || idb == 9){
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
                }
                else if (idb == 28 || idb == 29){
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
                        $.post("valida.php", { idb: idb,cod: cod }, function(data){   
                              if (data > 0  && idb == 29){
                                 alert("Usted ya ha solicitado este beneficio, no es posible solicitarlo mas de una vez ..")
                                 document.getElementById('finish').style.display = 'none';  
                              } else if (data > 0 && data < 12 && idb == 28){
                                alert("Este beneficio se puede solicitar una sola vez en el año...")
                                document.getElementById('finish').style.display = 'none';  

                              } else
                              { document.getElementById('finish').style.display = 'block'; }

                         })                                    
                      
                      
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
                }
                else if (idb == 21){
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
                }
                else if(idb == 11)
                {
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
                }
                else if(idb == 30 || idb == 32)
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
                       document.getElementById('carga').style.display = 'block';
                       document.getElementById('limage').style.display = 'block';
                       document.getElementById('limage1').style.display = 'none';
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
                       
                       $.post("linea.php", { idb: idb }, function(data){
                                           $("#escolaridad").html(data);
                          
                          $("#escolaridad").on('change', function () {
                            $("#escolaridad option:selected").each(function () {
                              esc=$(this).val();
                              if (esc == 20)
                                {
                                  document.getElementById('jorn').style.display = 'block';   
                                  $("#jornada").on('change', function () {
                                    $("#jornada option:selected").each(function () {
                                        jd=$(this).val();
                                        if (jd == 2) {
                                          document.getElementById('carga1').style.display = 'block';  
                                          $('#carga1').attr('required', 'required');                                
                                        }
                                        else{
                                          document.getElementById('carga1').style.display = 'none';
                                        }
                                      })
                                  }) 
                                }

                            })
                          }) 

                       })
                       
                       
                      
                }
                else if(idb == 31)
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
                       document.getElementById('carga').style.display = 'block';
                       document.getElementById('limage').style.display = 'block';
                       document.getElementById('limage1').style.display = 'none';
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
                       $.post("linea.php", { idb: idb }, function(data){
                                           $("#escolaridad").html(data);
                     })
                }else if(idb == 33)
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
                         document.getElementById('carga').style.display = 'block';
                         document.getElementById('limage').style.display = 'none';
                         document.getElementById('limage1').style.display = 'block';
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
                         document.getElementById('ljefe').style.display = 'none';
                         document.getElementById('convoca').style.display = 'block';
                         $.post("linea.php", { idb: idb }, function(data){
                          $("#convocatoria").html(data);
         
                            $("#convocatoria").on('change', function () {
                              $("#convocatoria option:selected").each(function () {
                                det=$(this).val();
                                $.post("detconvoca.php", { det: det }, function(data){

                                      Swal.fire({
                                        title: "Convocatoria",
                                        html: '<iframe src="'+data+'" width="100%" height="600px"></iframe>',
                                        showConfirmButton: true,
                                        confirmButtonText: "Aceptar",
                                        width: '80%',  // Ajusta el ancho del modal
                                        heightAuto: false,
                                        customClass: 'swal-wide', // Clase personalizada para ajustar ancho
                                      });
                                  
                                })

                              })
                            }) 

                         })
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
              data: { idb: valben, cod: valcod, docben: valdoc, esc: valesc },
              success: function(data) {
                
                  if ((data > 0 && data < 525960) && valesc < 20) {
                    alert("Este beneficio se puede solicitar una sola vez en el año por cada beneficiario...");
                    $("#finish").hide();
                    resolve(false); // La solicitud no es válida

                  }
                  else if ((data > 0 && data < 2628006) && valesc == 20) {
                    alert("Este beneficio se puede solicitar una sola vez semestral por cada beneficiario...");
                    $("#finish").hide();
                    resolve(false); // La solicitud no es válida

                  }
                  else {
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
          var valcod = $("#codigo").val();
          var valben = $("#beneficio").val();
          var valdur = $("#duracion").val();
          var valtel = $("#telefono").val();
          var valima = $("#imagen").val();
          var valdoc = $("#numdocben").val();
          var valnom = $("#nombreben").val();
          var valedad = $("#edadben").val();
          var docben = $("#numdocben").val();
          var docjur = $("#docjura").val();
  
          var solicitudCompleta = false;
      
          var cuenta = 0;
      
          $.ajax({
              type: "POST",
              url: "permiso.php",
              data: { idb: idb, cd: valcod },
              async: false,  // Esto convierte la solicitud en síncrona
              success: function(data) {
                  var valact = data;
      
              switch(valben){
                case '11':
                 
                  if (valdur > 6) {
                      alert("Este beneficio solo permite solicitar máximo 6 horas mensuales, por favor rectifique...");
                      solicitudCompleta = false;
                      break;
                  } else if ((parseInt(valact) + parseInt(valdur)) > 6) {
                      alert("El permiso que está solicitando supera la cantidad de horas por mes. Hasta la fecha ha solicitado " + valact + " horas.");
                      solicitudCompleta = false;
                      break;
                  } 
                  else {
                    cuenta++;
                    break;
                  }
      
                case '20':
                 
                  if (valima == '') {
                     alert("El campo soporte es requerido, por favor ingréselo.");
                     solicitudCompleta = false;
                     break;
                  }
                  else {
                   cuenta++;
                   break;
                  }
      
                case '22':
      
                  if (valima == '') {
                     alert("El campo soporte es requerido, por favor ingréselo.");
                     solicitudCompleta = false;
                     break;
                  }
                  else {
                   cuenta++;
                   break;
                  }
      
       
                  case '24':
                 
                 if (valima == '') {
                    alert("El campo soporte es requerido, por favor ingréselo.");
                    solicitudCompleta = false;
                    break;
                 }
                 else {
                  cuenta++;
                  break;
                 }
      
                case '28':
                
                  if (valtel == '' || valima == '') {
                      alert("Los campos teléfono y soporte son requeridos, por favor ingréselos.");
                      solicitudCompleta = false;
                      break;
                  }
                  else {
                    cuenta++;
                    break;
                  }
                
                case '29':
                 
                  if (valtel == '' || valima == '') {
                      alert("Los campos teléfono y soporte son requeridos, por favor ingréselos.");
                      solicitudCompleta = false;
                      break;
                  }
                  else {
                    cuenta++;
                    break;
                  }
      
                case '30':
                        
                    var hoy = new Date();
                    var fechan = new Date(valedad);
                    var diferencia = hoy.getTime() - fechan.getTime();
                    var edad = Math.abs(diferencia / (1000 * 3600 * 24 * 30 * 12));

                    
                    if (edad >= 3 && edad < 24 ){
                      if (esc != 20)
                      {
                          if (valdoc == '' || valnom == '' || valedad == '' || valima == '') {
                              alert("Los campos documento, nombres, fecha de nacimiento y soportes son requeridos, por favor ingréselos.");
                              solicitudCompleta = false;
                              break;
                          }
                          else {
                            cuenta++;
                            break;
                          }

                      }  
                      else if (esc == 20 && jd == 2){

                        if (valdoc == '' || valnom == '' || valedad == '' || valima == '' || docjur == '') {
                              alert("Los campos documento, nombres, fecha de nacimiento y soportes son requeridos, por favor ingréselos.");
                              solicitudCompleta = false;
                              break;
                        }
                        else {
                          cuenta++;
                          break;
                        }
                      } 
                      else if (esc == 20 && jd != 2)
                      {
                          if (valdoc == '' || valnom == '' || valedad == '' || valima == '') {
                            alert("Los campos documento, nombres, fecha de nacimiento y soportes son requeridos, por favor ingréselos.");
                            solicitudCompleta = false;
                            break;
                          }
                          else {
                            cuenta++;
                            break;
                           }

                      }
                      else {
                           cuenta++;
                           break;
                          }
                    }  
                    else {
                      alert("La Edad del beneficiario no está en el rango autorizado para el beneficio, que es desde los 3 años hasta los 23 años cumplidos.")
                      break;
                    }
                  
                  case '31':
                 
                 if (valnom == '' || valima == '') {
                     alert("Los campos nombres y soportes son requeridos, por favor ingréselos.");
                     solicitudCompleta = false;
                     break;
                 }
                 else {
                   cuenta++;
                   break;
                 }
      
                 case '32':
                 
                 if (valdoc == '' || valnom == '' || valedad == '' || valima == '') {
                     alert("Los campos documento, nombres, fecha de nacimiento y soportes son requeridos, por favor ingréselos.");
                     solicitudCompleta = false;
                     break;
                 }
                 else {
      
                        var hoy = new Date();
                        var fechan = new Date(valedad);
                        var diferencia = hoy.getTime() - fechan.getTime();
                        var edad = Math.abs(diferencia / (1000 * 3600 * 24 * 30 * 12));
      
                        if (edad >= 3 && edad <31 ){
                            cuenta++;
                            break;
                        }
                        else {
                          alert("La Edad del beneficiario no está en el rango autorizado para el beneficio, que es desde los 3 años hasta los 30 años cumplidos.")
                          break;
                        }
                 }
                default:
                cuenta++;
                 break;
              }
              }
          });
      
          var cuenta=0;
          if (cuenta == 0)
            {
              cuenta++;
              return true;
            }
          else
              {
                alert("La solictud esta en proceso, por favor espere un momento ...");
                return false;
              }

      }

      $(document).ready(function(){
        $("#imagen").on('change', function () {
          var fileInput = document.getElementById('imagen');
          var filePath = fileInput.value;
          var allowedExtensions = /(\.pdf)$/i;
          if(!allowedExtensions.exec(filePath)){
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

      $(document).ready(function(){
          $("#docjura").on('change', function () {
            var fileInput = document.getElementById('docjura');
            var filePath = fileInput.value;
            var allowedExtensions = /(\.pdf)$/i;
            if(!allowedExtensions.exec(filePath)){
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

      //calcular fecha de acurdo a los dias habiles -->
	      $(document).ready(function(){
            $("#duracion").on('change', function () {
                     
              var dur = $("#duracion").val();
              var fi = $("#fecha").val();

              $.post("diascal.php", { fecha: fi , v : dur}, function(data){
                  $("#fechaf").html(data);
                  document.getElementById('fecf').style.display = 'block'; 
                  });
                     
            });
        });

        $(document).ready(function(){
            $("#fecha").on('change', function () {
                     
                var dur = $("#duracion").val();
                var fi = $("#fecha").val();

                $.post("habiles.php", { fecha: fi , v : dur}, function(data){
                    $("#fechaf").html(data);
                    });
                     
                });
        });


        $(document).ready(function(){
            $("#gerencia").on('change', function () {
                $("#gerencia option:selected").each(function () {
                    idj=$(this).val();
                    $.post("jefatura.php", { idj: idj }, function(data){
                        $("#jefatura").html(data);
                    });
                });
           });
        });
  
        $(document).ready(function(){
            $("#jefatura").on('change', function () {
                $("#jefatura option:selected").each(function () {
                    idj=$(this).val();
                    $.post("coordinacion.php", { idj: idj }, function(data){
                        $("#coordinacion").html(data);
                    });
                });
           });
        });
  
        $(document).ready(function(){
            $("#coordinacion").on('change', function () {
                $("#coordinacion option:selected").each(function () {
                    idj=$(this).val();
                    $.post("aprobador.php", { idj: idj }, function(data){
                        $("#cargos").html(data);
                    });
                });
           });
        });



  

  
