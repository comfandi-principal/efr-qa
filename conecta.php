<?php

  $usuario = "admin";
  $contrasena = "XWrplkPJFpPFVzCmai2i";  // en mi caso tengo contraseña pero en casa caso introducidla aquí.
  $servidor = "mysql.comfandiprivado.com";
  $basededatos = "gestionhumana";


  $conexion = mysqli_connect($servidor , $usuario , $contrasena) or die ("No se ha podido conectar al servidor de Base de datos");

  $db = mysqli_select_db( $conexion, $basededatos ) or die ( "Upps! No se ha podido conectar a la base de datos" );


 ?>
