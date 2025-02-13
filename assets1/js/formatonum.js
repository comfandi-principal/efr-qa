function format(input)
{
  var num = input.value.replace(/\./g,'');
  if(!isNaN(num))
  {
     num = num.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
     num = num.split('').reverse().join('').replace(/^[\.]/,'');
     input.value = num;
  }

  else
  {
     alert('Solo se permiten numeros');
     input.value = input.value.replace(/[^\d\.]*/g,'');
  }
}
function fncSumar(valor)
{
  var total = 0;

  var vbasico = document.getElementById("basico").value;
    var basico = vbasico.split(".");
    basicos = "";
    for(i = 0; i < basico.length;i++){
      basicos = basicos+basico[i];
    }

  var votrosi = document.getElementById("otrosi").value;
    var otrosi= votrosi.split(".");
    otrosis = "";
    for(i = 0; i < otrosi.length;i++){
      otrosis = otrosis+otrosi[i];
    }

  var vaportefliar = document.getElementById("aportefliar").value;
    var aportefliar = vaportefliar.split(".");
    aportefliars = "";
    for(i = 0; i < aportefliar.length;i++){
      aportefliars = aportefliars+aportefliar[i];
    }

  var vcuota = document.getElementById("cuota").value;
    var cuota = vcuota.split(".");
    cuotas = "";
    for(i = 0; i < cuota.length;i++){
      cuotas = cuotas+cuota[i];
    }


  total = Number(basicos) + Number(otrosis) + Number(aportefliars);

  totaling = total - Number(cuotas)

  tasa = 0.005347;
  periodo = 30 * 12;

  //vendeuda = Math.pow(1-(1+(5347/1000000)),(30*12));
  tcuotam = Math.round(totaling * 0.4);

  //vendeuda = (tcuotam * vpotencia)/(5347/1000000);

  vendeuda = Math.round(tcuotam * (1 - (Math.pow(1 + tasa, -periodo)))/tasa);

  total = total.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
  total = total.split('').reverse().join('').replace(/^[\.]/,'');

  totaling = totaling.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
  totaling = totaling.split('').reverse().join('').replace(/^[\.]/,'');

  vendeuda = vendeuda.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
  vendeuda = vendeuda.split('').reverse().join('').replace(/^[\.]/,'');

  tcuotam = tcuotam.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
  tcuotam = tcuotam.split('').reverse().join('').replace(/^[\.]/,'');

  document.getElementById("totalapo").value = total;
  document.getElementById("totali").value = totaling;
  document.getElementById("capacidadend").value = vendeuda;
  document.getElementById("cuotaprox").value = tcuotam;

}

function fnccierre(valor)
{

  var vcapend = document.getElementById("capacidadend").value;
    var capend = vcapend.split(".");
    capends = "";
    for(i = 0; i < capend.length;i++){
      capends = capends+capend[i];
    }

if (capends > 80000000)
    {
      separ = 3000000;
      separ = separ.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
      separ = separ.split('').reverse().join('').replace(/^[\.]/,'');
      document.getElementById("separacion").value = separ;
   }
   else{
         separ = 1000000;
     	 separ = separ.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
     	 separ = separ.split('').reverse().join('').replace(/^[\.]/,'');
     	 document.getElementById("separacion").value = separ;
      }



  var vtotalapor = document.getElementById("totalapo").value;
    var totalapor = vtotalapor.split(".");
    totalapors = "";
    for(i = 0; i < totalapor.length;i++){
      totalapors = totalapors+totalapor[i];
    }

   aportetotal = Number(totalapors);

  /*if (aportetotal <= (salmin * 2))
   {
      var subsidio = salmin * 30;
   }
  else if (aportetotal <= (salmin * 4))
        {
          var subsidio = salmin * 20;
        }
        else
           {
              var subsidio = 0;
           } */

 var vrecpro = document.getElementById("recursopro").value;
    var recpro = vrecpro.split(".");
    recpros = "";
    for(i = 0; i < recpro.length;i++){
      recpros = recpros+recpro[i];
    }

 var vcesan = document.getElementById("cesantias").value;
    var cesan = vcesan.split(".");
    cesans = "";
    for(i = 0; i < cesan.length;i++){
      cesans = cesans+cesan[i];
    }

 var vprimas = document.getElementById("primas").value;
    var primas = vprimas.split(".");
    primass = "";
    for(i = 0; i < primas.length;i++){
      primass = primass+primas[i];
    }

    var vsubsid = document.getElementById("subsidio").value;
    var subsi = vsubsid.split(".");
    subsidio = "";
    for(i = 0; i < subsi.length;i++){
      subsidio = subsidio+subsi[i];
    }

  tcapacidad = Number(recpros) + Number(subsidio) + Number(cesans) + Number(primass) + Number(capends);

  tcapacidad = tcapacidad.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
  tcapacidad = tcapacidad.split('').reverse().join('').replace(/^[\.]/,'');

  subsidio = subsidio.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1.');
  subsidio = subsidio.split('').reverse().join('').replace(/^[\.]/,'');

  document.getElementById("capacidadc").value = tcapacidad;
  //document.getElementById("subsidio").value = subsidio;

}
function alpha(e) {
    var k;
    document.all ? k = e.keyCode : k = e.which;
    return ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
}
