<?php
require_once 'conecta.php';
require_once 'Models/Colaborador.php';
require_once 'Services/EmailService.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $colaborador = new Colaborador();
    $colaborador->setCodigo('999999');       // Código de prueba
    $colaborador->setCedula('1234567890');   // Cédula de prueba
    $colaborador->setNombres('Camilo Quiroga');
    $colaborador->setCorreo('camilo.quirogam@gmail.com');
    $contrasenaClara = 'password123';  // Contraseña de prueba

    // Crear servicio de email
    $emailService = new EmailService($conexion);
    
    // Verificar primero si el usuario existe
    $existe = $emailService->usuarioExiste($colaborador->getCodigo());
    echo "Usuario existe: " . ($existe ? "Sí" : "No") . "<br>";
    
    // Probar envío directo (sin cola)
    $resultado = $emailService->enviarCorreoIndividual($colaborador, $contrasenaClara);
    
    if ($resultado) {
        echo "Correo enviado exitosamente a " .  $colaborador->getCorreo();
    } else {
        echo "Error al enviar el correo. Verifica los logs.";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
} 