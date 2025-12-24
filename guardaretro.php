<?php


    include ('conecta.php');

    $ids = mysqli_real_escape_string($conexion,(strip_tags($_POST["vids"],ENT_QUOTES)));
    $retro = mysqli_real_escape_string($conexion,(strip_tags($_POST["retro"],ENT_QUOTES)));

    if ($retro == '1')
    {
        $sql = "UPDATE convocatorias set retroalimentacion = '$retro',  fecharetro = now() WHERE ids = '$ids'";
    }
    else 
    {
        $sql = "UPDATE convocatorias set retroalimentacion = '$retro',  fecharetro = null WHERE ids = '$ids'";
    }
   

    
      
      if (!$result = $conexion->query($sql))
      {
                echo ('error: (' . $conexion->errno . ') ' . $conexion->error);

      }
      
     
    header("Location: seguimientoconv.php");
        
 
    
       
?>

<!DOCTYPE html>
<html lang="es" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>

  </body>
</html>
