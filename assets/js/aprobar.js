//console.log("funcionando");

var formulario = document.getElementById('aprobar');


formulario.addEventListener('submit', function(e){
  e.preventDefault();    //evita ver los parametros enviado en la urt queda como metodo POST

  var datos = new FormData(formulario);
  var ids = datos.get('ids');
  var est = datos.get('est');
  var cod = datos.get('cod');

  alert(ids);
  alert(est);
  alert(cod);

  fetch('aprobar.php',{method:'POST',
                      body: datos})

  .then(res => res.json())
  .then(data => {

       alert(data);

  });

})
