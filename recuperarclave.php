<!doctype html>
<html lang="en">
  <head>
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Somos EFR Ingresar</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/sign-in/">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    

    <!-- Bootstrap core CSS -->
<link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

    <style media="screen">
        html,body{
            height: 80%;
            width: 100%;

        }
        body {
        margin: 0;
        position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("assets/img/login.jpg");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            opacity: 0.4; /* Ajusta la transparencia */
            z-index: -1; /* Envía la imagen detrás del contenido */
        }

        .auth-form-header p {
            max-width: 100%; /* Permite que el párrafo se expanda */
            width: 80%; /* Ajusta el ancho relativo */
            margin: 0 auto; /* Centra el texto */
            text-align: justify; /* Justifica el texto */
        }
    </style>
    

    
    <!-- Custom styles for this template -->
    <link href="assets/css/signin.css" rel="stylesheet">
  </head>
  <body class="text-center">
    
<main class="form-signin">
  <form method="POST" action="resetclave.php">
    <div class="auth-form-header p-0">
      <h4>Restablecer su contraseña</h4>
        <p class="text-justify">Ingrese su código de colaborador.</p>
    </div>
        <br>
    <div class="form-floating">
      <input type="text" name="codigo" class="form-control" id="floatingInput" placeholder="Introduzca su código comfandi">
    </div>

    <div class="checkbox">
      <button class="w-100 btn btn-ms btn-primary" type="submit">Enviar</button>

    </div>
  </form>
</main>


<script src="assets/js/formatonum.js" type="text/javascript"></script>  
  </body>
</html>
