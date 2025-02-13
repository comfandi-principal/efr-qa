<?php

include("conecta.php");
include ("csrf.php");

$cod = $_SESSION['cod'];
$actual = $_POST['actual'];

$result = $conexion -> query ("SELECT contrasena FROM colaboradores WHERE codigo = $cod"); 
$row = $result->fetch_assoc();

$cl = $row['contrasena'];

if ($cl == MD5($actual))
{
    // Si el formulario ha sido enviado
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nueva_contrasena = $_POST['clave1'];
        $confirmar_contrasena = $_POST['clave2'];
        $token = $_POST["token"];

        $hashed_password = MD5($nueva_contrasena);

       echo  $sql = "UPDATE colaboradores SET contrasena='$hashed_password' WHERE codigo = $cod"; // Reemplaza 1 por el ID del usuario

        if ($conexion->query($sql) === TRUE) {
            header("Location: login.php?r=4");
        } else {
            echo "Error al actualizar la contraseña: " . $conexion->error;
        }
    }
}
else
{
    header("Location: cambiarclave.php?r=1");
}


?>