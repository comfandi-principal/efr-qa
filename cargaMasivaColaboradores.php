<?php
  
date_default_timezone_set("America/Lima");
session_start();

 include("conecta.php");
 $rol = $_SESSION['rol'];

 //$rol = 2; // Para probar que la sesión esté ok

 if ($rol == 2) {
    echo 'Puedes cargar masivo';
 } else {
     header('location: login.php');
 }
 