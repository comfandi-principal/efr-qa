//console.log("funcionando");

var formulario = document.getElementById('formularioact');
var respueta = document.getElementById('respuesta');

formulario.addEventListener('submit', function(e){
  e.preventDefault();    //evita ver los parametros enviado en la urt queda como metodo POST

  var datos = new FormData(formulario);

  var vclave = datos.get('clave');
  var vclave1 = datos.get('clave1');
  var vclave2 = datos.get('clave2');

  if (vclave === '') {
    respuesta.innerHTML = `
              <div class="alert alert-warning" role="alert">
                  El campo password actual no puede estar vacio
              </div>`
  }
  else if (vclave1 === '' || vclave2 === '') {

    respuesta.innerHTML = `
              <div class="alert alert-warning" role="alert">
                  El campo password nuevo no puede estar vacio
              </div>`

  }
  else if (vclave1 != vclave2) {
    respuesta.innerHTML = `
              <div class="alert alert-warning" role="alert">
                  Las claves nuevas no son iguales
              </div>`
  }
  else if (vclave1.length < 8) {
    respuesta.innerHTML = `
              <div class="alert alert-warning" role="alert">
                  El password nuevo debe ser mayor de 8 caracteres
              </div>`
  }
  else if (!vclave1.match(/[A-Z]/) ) {
          respuesta.innerHTML = `
                    <div class="alert alert-warning" role="alert">
                        El password nuevo debe incluir al menos una letra mayuscula
                    </div>`
        } if (!vclave1.match(/[a-z]/) ) {
                respuesta.innerHTML = `
                          <div class="alert alert-warning" role="alert">
                              El password nuevo debe incluir al menos una letra minuscula
                          </div>`
              }else {

                fetch('actcla.php',{method:'POST',
                                    body: datos})

                .then(res => res.json())
                .then(data => {

                  if(data === '1'){
                    respuesta.innerHTML = `
                              <div class="alert alert-info" role="alert">
                                  Password actulizado Correctamente
                              </div>`

                              setTimeout( function() { window.location.href = "login.php"; }, 1000 );
                  }else {
                    respuesta.innerHTML = `
                              <div class="alert alert-danger" role="alert">
                                  El password actual no existe
                              </div>
                              `
                  }
                 })
              }





});
