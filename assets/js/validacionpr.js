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

                alert(anti);
                alert(cod);
                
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

                }
                else if (idb == 7 || idb == 6 || idb == 19 || idb == 18){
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
                     document.getElementById('horas').style.display = 'none';
                     document.getElementById('beneficiario').style.display = 'none';
                     document.getElementById('docben').style.display = 'none';
                     document.getElementById('edad').style.display = 'none';
                     document.getElementById('escol').style.display = 'none';
                     document.getElementById('paren').style.display = 'none';
                     document.getElementById('obs').style.display = 'block'; 
                     document.getElementById('finish').style.display = 'block'; 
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
                     document.getElementById('horas').style.display = 'none';
                     document.getElementById('beneficiario').style.display = 'none';
                     document.getElementById('docben').style.display = 'none';
                     document.getElementById('edad').style.display = 'none';
                     document.getElementById('escol').style.display = 'none';
                     document.getElementById('paren').style.display = 'none';
                     document.getElementById('obs').style.display = 'block'; 
                     document.getElementById('finish').style.display = 'block'; 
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
                     document.getElementById('horas').style.display = 'none';
                     document.getElementById('beneficiario').style.display = 'none';
                     document.getElementById('docben').style.display = 'none';
                     document.getElementById('edad').style.display = 'none';
                     document.getElementById('escol').style.display = 'none';
                     document.getElementById('paren').style.display = 'none';
                     document.getElementById('obs').style.display = 'block'; 
                     document.getElementById('finish').style.display = 'block'; 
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
                     document.getElementById('horas').style.display = 'none';
                     document.getElementById('beneficiario').style.display = 'none';
                     document.getElementById('docben').style.display = 'none';
                     document.getElementById('edad').style.display = 'none';
                     document.getElementById('escol').style.display = 'none';
                     document.getElementById('paren').style.display = 'none';
                     document.getElementById('obs').style.display = 'block'; 
                     document.getElementById('finish').style.display = 'block'; 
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
                    document.getElementById('hora').style.display = 'none';
                    document.getElementById('flexi').style.display = 'none';
                    document.getElementById('horas').style.display = 'none';
                    document.getElementById('beneficiario').style.display = 'none';
                    document.getElementById('docben').style.display = 'none';
                    document.getElementById('edad').style.display = 'none';
                    document.getElementById('escol').style.display = 'none';
                    document.getElementById('paren').style.display = 'none';
                    document.getElementById('obs').style.display = 'none'; 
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
                  document.getElementById('horas').style.display = 'none';
                  document.getElementById('beneficiario').style.display = 'none';
                  document.getElementById('docben').style.display = 'none';
                  document.getElementById('edad').style.display = 'none';
                  document.getElementById('escol').style.display = 'none';
                  document.getElementById('paren').style.display = 'none';
                  document.getElementById('obs').style.display = 'block'; 
                  document.getElementById('finish').style.display = 'block'; 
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
                  document.getElementById('horas').style.display = 'none';
                  document.getElementById('beneficiario').style.display = 'none';
                  document.getElementById('docben').style.display = 'none';
                  document.getElementById('edad').style.display = 'none';
                  document.getElementById('escol').style.display = 'none';
                  document.getElementById('paren').style.display = 'none';
                  document.getElementById('obs').style.display = 'block'; 
                  document.getElementById('finish').style.display = 'block'; 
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
                       document.getElementById('hora').style.display = 'none';
                       document.getElementById('flexi').style.display = 'none';
                       document.getElementById('beneficiario').style.display = 'none';
                       document.getElementById('docben').style.display = 'none';
                       document.getElementById('edad').style.display = 'none';
                       document.getElementById('escol').style.display = 'none';
                       document.getElementById('paren').style.display = 'none';
                       document.getElementById('obs').style.display = 'block'; 
                       document.getElementById('finish').style.display = 'block'; 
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
                       $.post("linea.php", { idb: idb }, function(data){
                                           $("#escolaridad").html(data);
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
                       $.post("linea.php", { idb: idb }, function(data){
                                           $("#escolaridad").html(data);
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
                  if ((data > 0 && data < 12) && valesc < 20) {
                    alert("Este beneficio se puede solicitar una sola vez en el año por cada beneficiario...");
                    $("#finish").hide();
                    resolve(false); // La solicitud no es válida

                  }
                  else if ((data > 0 && data < 6) && valesc == 20) {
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
      
                    if (edad >= 3 && edad < 24 ){
                        cuenta++;
                        break;
                    }
                    else {
                      alert("La Edad del beneficiario no está en el rango autorizado para el beneficio, que es desde los 3 años hasta los 23 años cumplidos.")
                      break;
                    }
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
      
          if (cuenta == 1 ) {
              cuenta++;
              solicitudCompleta = true;
          } else if (cuenta > 1){
                   alert("La solicitud está en proceso, por favor espere un momento ...");
                   solicitudCompleta = false;
                 }
      
          return solicitudCompleta;
      }