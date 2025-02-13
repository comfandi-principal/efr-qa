<?php


 include("conecta.php");

 $ids = mysqli_real_escape_string($conexion,(strip_tags($_POST["sol"],ENT_QUOTES)));


       $fileTmpPath = $_FILES['informe']['tmp_name'];
       $fileName = $_FILES['informe']['name'];
       $fileSize = $_FILES['informe']['size'];
       $fileType = $_FILES['informe']['type'];
       $fileNameCmps = explode(".", $fileName);
       $fileExtension = strtolower(end($fileNameCmps));
       $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
       $allowedfileExtensions = array('pdf');
        if (in_array($fileExtension, $allowedfileExtensions)) {
          
            $uploadFileDir = './convocatoria/';
            $dest_path = $uploadFileDir . $newFileName;
            move_uploaded_file($fileTmpPath, $dest_path);
        }   


     ECHO $act = "UPDATE solicitud SET evidencia1 = '$dest_path' WHERE ids = $ids";
 

 $results = $conexion ->query($act);

header('location: seguimientoconv.php');


?>