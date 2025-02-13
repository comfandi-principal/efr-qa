<?php


 include("conecta.php");

 $detalle = mysqli_real_escape_string($conexion,(strip_tags($_POST["detalle1"],ENT_QUOTES)));


       $fileTmpPath = $_FILES['adjunto1']['tmp_name'];
       $fileName = $_FILES['adjunto1']['name'];
       $fileSize = $_FILES['adjunto1']['size'];
       $fileType = $_FILES['adjunto1']['type'];
       $fileNameCmps = explode(".", $fileName);
       $fileExtension = strtolower(end($fileNameCmps));
       $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
       $allowedfileExtensions = array('pdf');
        if (in_array($fileExtension, $allowedfileExtensions)) {
          
            $uploadFileDir = './convocatoria/';
            $dest_path = $uploadFileDir . $newFileName;
            move_uploaded_file($fileTmpPath, $dest_path);
        }   


     ECHO $act = "INSERT INTO combos (idb,detalle,descripcion,estado) VALUE (33,'$detalle','$dest_path',1)";
 

 $results = $conexion ->query($act);

 header('location: convoca.php');


?>