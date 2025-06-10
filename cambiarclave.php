<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Somos EFR Ingresar</title>

    
    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/carousel/">
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">

    <!-- Bootstrap core CSS -->

  <!--  <link href="assets/css/bootstrap.min.css" rel="stylesheet">  -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/alertasswee.js"></script>

    <script>
    function enviado() {

        var passworda = $('#actual').val();
        var password = $('#clave1').val();
        var confirmPassword = $('#clave2').val();

        if (password !== confirmPassword)   
        {
            Swal.fire({
                    icon: 'error',
                    title: '',
                    text: 'Las claves no coinciden',
                  })
          return false;
        } else if (password == passworda){
            Swal.fire({
                    icon: 'error',
                    title: '',
                    text: 'La clave anterior no puede ser igual a la actual ',
                  })
                  return false;
        }
        else if (!password.trim().match(/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@#$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/)) {
           
            Swal.fire({
                    icon: 'error',
                    title: '',
                    text: 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y al menos uno de estos carácter especial (@$!%*?&).',
                  })
                  
                  return false;
        }else{
            return true;
        }
    }

  </script>


    <style>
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
            height: 100%;
            width: 100%;

        }
    body
    {
      font-family: 'Outfit', sans-serif;
      margin: 0;
      background-image: url("assets/img/login.jpg");
      background-position: center;
      background-repeat: no-repeat;
      background-size: contain;
      background-attachment: fixed;
     }
    </style>

    <style media="screen">
    #apartado1{
     width:300px;
     height:100px;
     border:3px solid brown;
     border-radius:22px;
     background-color:#e3d193;
     padding:9px;
}
    </style>



    <!-- Custom styles for this template -->
    <link href="assets/css/signin.css" rel="stylesheet">

</head>




<body class="text-center">

<?php

error_reporting(0);


  $r = $_GET['r'];

	if($r == 1)
	{
		?>

      <script>
         Swal.fire({
                    position: "top-center",
                    icon: "error",
                    title: "La contraseña actual esta equivocada, por favor rectifique",
                    showConfirmButton: false,
                    timer: 2500
                  });
      </script>
			

		<?php

 } 


?>






<main class="form-signin">
  <form id="myForm" method="POST" action="actualizaclave.php" onsubmit="return enviado()">

        <!--<img class="mb-4" src="assets/img/efr.jpg" alt="" width="300" height="200">  -->

            <?php

            include("conecta.php");
            include ("csrf.php");

            ?>

            <br>
            

  <table class="table table-hover">
    <thead>
      <tr>

      <div class="form-floating" >
        <input type="password" class="form-control form-control-sm" id="actual" name="actual" placeholder="Password" required>
        <label for="login">Contraseña actual</label>
      </div>
      <div class="form-floating">
        <input type="password" class="form-control form-control-sm" id="clave1" name="clave1" placeholder="Password" required>
        <label for="clave">Contraseña nueva</label>
      </div>
      <div class="form-floating">
        <input type="password" class="form-control form-control-sm" id="clave2" name="clave2" placeholder="Password" required>
        <label for="clave">Confirmar contraseña</label>
      </div>

      <input type="hidden" name="token" value="<?php echo csrf::getTokenCSRF() ?>">
      <input class="w-100 btn btn-lg btn-primary" type="submit" value="Cambiar contraseña"></input>
    </tr>
   </thead>
  </table>
  </form>

</main>
  </div>

</body>

</html>
