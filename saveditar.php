<?php

 include("conecta.php");

 $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
 $cedula = mysqli_real_escape_string($conexion,(strip_tags($_POST["cedula"],ENT_QUOTES)));
 $nombres = mysqli_real_escape_string($conexion,(strip_tags($_POST["nombres"],ENT_QUOTES)));
 $direccion = mysqli_real_escape_string($conexion,(strip_tags($_POST["direccion"],ENT_QUOTES)));
 $gerencia = mysqli_real_escape_string($conexion,(strip_tags($_POST["gerencia"],ENT_QUOTES)));
 $jefatura = mysqli_real_escape_string($conexion,(strip_tags($_POST["jefatura"],ENT_QUOTES)));
 $coordinacion = mysqli_real_escape_string($conexion,(strip_tags($_POST["coordinacion"],ENT_QUOTES)));
 $cargo = mysqli_real_escape_string($conexion,(strip_tags($_POST["cargo"],ENT_QUOTES)));
 $aprobador = mysqli_real_escape_string($conexion,(strip_tags($_POST["aprobador"],ENT_QUOTES)));
 $estado = mysqli_real_escape_string($conexion,(strip_tags($_POST["estado"],ENT_QUOTES)));
 $admin = mysqli_real_escape_string($conexion,(strip_tags($_POST["adminefr"],ENT_QUOTES)));
 $aprob = mysqli_real_escape_string($conexion,(strip_tags($_POST["aprob"],ENT_QUOTES)));
 $password = mysqli_real_escape_string($conexion,(strip_tags($_POST["password"],ENT_QUOTES)));
 $tipo = mysqli_real_escape_string($conexion,(strip_tags($_POST["tipo"],ENT_QUOTES)));
 $regional = mysqli_real_escape_string($conexion,(strip_tags($_POST["ciudad"],ENT_QUOTES)));
 $ingreso = mysqli_real_escape_string($conexion,(strip_tags($_POST["ingreso"],ENT_QUOTES)));
 $correo = mysqli_real_escape_string($conexion,(strip_tags($_POST["correo"],ENT_QUOTES)));
 $menu = mysqli_real_escape_string($conexion,(strip_tags($_POST["menu"],ENT_QUOTES)));
 

 if ($password <> '')
 {
     $password = md5($password);
 }
 
 if ($aprob == '')
 {
    $resultcar = $conexion -> query ("SELECT COUNT(*) total FROM jeranquia WHERE descripcion LIKE '%PROFESO%' AND idj = $cargo");  
    $rowcar = $resultcar->fetch_array();

    $res = $rowcar['total'];

    if ($res == 1) {
        $aprob = 0;
    }
   
    
    
 }


  $act = "UPDATE colaboradores SET cedula = '$cedula', nombres = '$nombres', 
                                  direccion = '$direccion',gerencia = '$gerencia',
                                  jefatura = '$jefatura', coordinacion = '$coordinacion',
                                  cargo = '$cargo',codcargo = '$cargo',jefe='$aprobador',
                                  estado = '$estado', clave = '$admin',contrasena='$password',
                                  tipo = '$tipo',ciudad = '$regional',fingreso='$ingreso',
                                  correo='$correo',aprobadorefr='$aprob',menu='$menu'
                            WHERE codigo = $codigo";

 $results = $conexion ->query($act);

 header('location: editarusuario.php?filter='.$codigo);


?>