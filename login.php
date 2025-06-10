<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Somos EFR Ingresar</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/carousel/">
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">

    <!-- Bootstrap core CSS -->

  <!--  <link href="assets/css/bootstrap.min.css" rel="stylesheet">  -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/alertasswee.js"></script>




    <style>
      body {
        font-family: 'Outfit', sans-serif;
      }
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-ml {
          font-size: 2.5rem;
        }
      }
    </style>

    <style media="screen">
    html,body{
            height: 80%;
            width: 100%;

        }
        body {
          font-family: 'Outfit', sans-serif;
          margin: 0;
          background-image: url("assets/img/login.jpg");
          background-position: center;
          background-repeat: no-repeat;
          background-size: contain;
          background-attachment: fixed;
      }

      .main-content {
        padding-top: 70px; /* Ajusta este valor según la altura real de tu navbar */
      }
       
    </style>

    <style media="screen">
    #apartado1{
     width:300px;
     height:80px;
     border:3px solid brown;
     border-radius:22px;
     background-color:#e3d193;
     padding:9px;
}
    </style>



    <!-- Custom styles for this template -->
    <link href="assets/css/signin.css" rel="stylesheet">

</head>

<header>
  <nav class="navbar navbar-expand-md fixed-top text-white" style="background-color: #f7f8fd;">
    <div class="container-fluid">
      <a class="navbar-brand text-primary" href="index.html"><h5>Bienvenido al sistema de gestión efr</h5></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
    </div>

    <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="col-12 d-flex justify-content-end align-items-center">
            <a class="navbar-brand text-primary" target="_blank" href="https://softlandsql.com/AtgCOMFANDI/www/com.aspsolutions.gwtjforms.GWTJForms/GWTJForms.html?cn=com.atg.form.rhiniatg&war=AtgCOMFANDI">
            <h5>Descargar documentos Laborales</h5></a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
            </div>
          </div>


  </nav>
</header>


<body class="text-center">

<?php

session_start();
error_reporting(0);


    $r = $_GET['r'];

		if($r == 1)
		{
			?>

			<script>
				Swal.fire({
                    icon: 'error',
                    title: 'Para iniciar sesión por favor ingresa los siguientes datos',
                    text: 'usuario: el # de cédula y la contraseña: es la que utilizas para iniciar sesión en windows ',
                  })
			</script>
			

			<?php

 } else if($r == 2)
 {
   ?>

   <script>
     Swal.fire({
                 icon: 'error',
                 title: 'Para iniciar sesión por favor ingresa los siguientes datos',
                 text: 'en usuario: el # de cédula y la contraseña que te asignaron',
                 footer: '<a href="recuperarclave.php">¿Has olvidado tu contraseña?</a>',
               })
   </script>
   

   <?php

}else if($r == 3)
{
  ?>

  <script>
    Swal.fire({
                icon: 'error',
                title: 'Por favor revise su usuario',
                text: 'el login ingresado no exixte ..',
              })
  </script>
  

  <?php
}else if($r == 4)
{
  ?>

  <script>
    Swal.fire({
                icon: 'info',
                title: 'Contraseña actualizada correctamente',
                text: 'ingrese con su usuario y clave nueva ..',
              })
  </script>
  

  <?php
}else if($r == 5)
{
  ?>

  <script>
    Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Parece que hubo un error en la contraseña. Vuelve a ingresarla.",
              });
  </script>
  

  <?php
}
else if($r == 6)
{
  $cr = $_SESSION['cr'];

  echo "<script>
           Swal.fire({
                       icon: 'info',
                       text: '" . sprintf("Hola su contraseña ha sido enviada a su correo %s", $cr) . "'
                    });
        </script>";
}




?>



<main class="form-signin">
  <form method="POST" action="ingreso.php">


            <?php

            include("conecta.php");
            include ("csrf.php");

            unset($_SESSION['rol']);
           
            ?>

            <br>
            

  <table class="table table-hover">
    <thead>
      <tr>
      <h1 class="h2 mb-12 fw-normal">Inicio de sesión</h1>  <!-- <font color="#00b3cc">Por favor ingrese su usuario</font> -->

      <div class="form-floating" >
        <input type="text" class="form-control form-control-sm" id="login" name="login" required>
        <label for="login">Usuario</label>
      </div>
      <div class="form-floating">
        <input type="password" class="form-control form-control-sm" id="clave" name="clave" placeholder="Password" required>
        <label for="clave">Contraseña</label>
      </div>
      <input type="hidden" name="token" value="<?php echo csrf::getTokenCSRF() ?>">
      <input class="w-100 btn btn-lg btn-primary" type="submit" value="Ingresar"></input>
    </tr>
   </thead>
  </table>
  </form>

</main>


</body>

</html>
