function fncSumar()
{
  var vbasico = Number(document.getElementById("basico").value);
  var votrosi = Number(document.getElementById("otrosi").value);
  var vaportefliar = Number(document.getElementById("aportefliar").value);
  document.getElementById("totalapo").value = vbasico+votrosi+vaportefliar;
}

function fncIngreso()
{
  var vcuota = Number(document.getElementById("cuota").value);
  var vtotalapo = Number(document.getElementById("totalapo").value);
  document.getElementById("totali").value = vtotalapo - vcuota;

  var vtotali = Number(document.getElementById("totali").value);

  var vendeuda = ((vtotali * 0.3) / 6500) * 1000000;
  document.getElementById("capacidadend").value = Math.round(vendeuda);

  var tcuotam = (vendeuda / 1000000) * 6500
  document.getElementById("cuotaprox").value = Math.round(tcuotam);
}

function fncseparacion()
{
  var vrecpro = Number(document.getElementById("recursopro").value);
  var vcesan = Number(document.getElementById("cesantias").value);
  var vprim = Number(document.getElementById("primas").value);
  var vsub = Number(document.getElementById("subsidio").value);
  var vcapend = Number(document.getElementById("capacidadend").value);

  if (vcapend > 80000000)
  {
      document.getElementById("separacion").value = 3000000;
  }
  else {
    document.getElementById("separacion").value = 1000000;
  }

  document.getElementById("capacidadc").value = vrecpro + vcesan + vprim + vsub + vcapend;

}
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
