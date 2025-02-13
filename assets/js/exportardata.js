//console.log("funcionando");

var formulario = document.getElementById('formularioact');


formulario.addEventListener('submit', function(e){
  e.preventDefault();    //evita ver los parametros enviado en la urt queda como metodo POST

  var datos = new FormData(formulario);
  var reporte = datos.get('reporte');

  if (reporte == 1) {
    alert("En un momento se descargara el archivo interesadospotenciales.xls ....");
    window.location = "exportarp.php";

  }else {
          alert("En un momento se descargara el archivo interesados.xls ....");
          window.location = "exportar.php";

        }


});
