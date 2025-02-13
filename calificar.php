<?php


    include ('conecta.php');
    include('csrf.php');

    $id = mysqli_real_escape_string($conexion,(strip_tags($_POST["id"],ENT_QUOTES)));
    $estrellas = mysqli_real_escape_string($conexion,(strip_tags($_POST["estrellas"],ENT_QUOTES)));

    if (!$result = $conexion->query("CALL GHCALSOL('$id','$estrellas')"))

    {
              echo ('error proc: (' . $conexion->errno . ') ' . $conexion->error);
    }
    else {
      header("Location: tramitadas.php");
    }

?>
