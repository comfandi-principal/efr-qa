<?php


 include("conecta.php");

 $codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
 $detalle = mysqli_real_escape_string($conexion,(strip_tags($_POST["detalle"],ENT_QUOTES)));
 $estado = mysqli_real_escape_string($conexion,(strip_tags($_POST["estado"],ENT_QUOTES)));
 $fechafin = mysqli_real_escape_string($conexion,(strip_tags($_POST["fechafin"],ENT_QUOTES)));
 $analista = mysqli_real_escape_string($conexion,(strip_tags($_POST["analista1"],ENT_QUOTES)));
 $analistac = mysqli_real_escape_string($conexion,(strip_tags($_POST["analistac1"],ENT_QUOTES)));




 $fileTmpPath = $_FILES['adjunto']['tmp_name'];
       $fileName = $_FILES['adjunto']['name'];
       $fileSize = $_FILES['adjunto']['size'];
       $fileType = $_FILES['adjunto']['type'];
       $fileNameCmps = explode(".", $fileName);
       $fileExtension = strtolower(end($fileNameCmps));
       $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
       $allowedfileExtensions = array('pdf');
        if (in_array($fileExtension, $allowedfileExtensions)) {
          
            $uploadFileDir = './convocatoria/';
            $dest_path = $uploadFileDir . $newFileName;
            move_uploaded_file($fileTmpPath, $dest_path);
        }   

        if(!isset($dest_path ))
        {
            $act = "UPDATE combos SET detalle = '$detalle',
                                      estado = $estado,
                                      fecha = '$fechafin',
                                      analista = '$analista',
                                      analistac = '$analistac'
                                WHERE idcb = $codigo";
        }
        else
        {
            $act = "UPDATE combos SET detalle = '$detalle',
                                      descripcion = '$dest_path',
                                      estado = $estado,
                                      fecha = '$fechafin',
                                      analista = '$analista',
                                      analistac = '$analistac'
                                WHERE idcb = $codigo";
        }

     
 

 $results = $conexion ->query($act);

 header('location: convoca.php');


?>