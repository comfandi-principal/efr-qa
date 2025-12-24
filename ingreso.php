<?php
session_start();
require_once("conecta.php");
require_once("csrf.php");

if (!isset($_POST['login'], $_POST['clave'], $_POST['token'])) {
    header("Location: login.php?r=1");
    exit;
}

// Validar CSRF antes de usar inputs
if (!csrf::checkTokenCSRF($_POST['token'])) {
    header("Location: login.php?r=1");
    exit;
}

$usuario_LDAP = trim($_POST['login']);
$contrasena_LDAP = $_POST['clave'];

$servidor_LDAP = "10.5.100.8";
$servidor_dominio = "COMFANDI.COM.CO";

// --- Validar si el usuario existe y está activo ---
$stmt = $conexion->prepare("SELECT cedula, tipo, codigo, clave, contrasena, menu, aprobadorefr,COALESCE(NULLIF(jefatura, ''), 0) AS jefatura,gerencia,direccion FROM colaboradores WHERE cedula = ? AND estado = 'A'");
$stmt->bind_param("s", $usuario_LDAP);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: login.php?r=3"); // Usuario no existe
    exit;
}

$row = $result->fetch_assoc();

$_SESSION['cli'] = $row['cedula'];
$_SESSION['tipo'] = $row['tipo'];
$_SESSION['rol']  = $row['aprobadorefr'];
$_SESSION['cod']  = $row['codigo'];
$_SESSION['clv']  = $row['clave'];
$_SESSION['menu'] = $row['menu'];
$_SESSION['gerencia'] = $row['gerencia'];
$_SESSION['direccion'] = $row['direccion'];
$_SESSION['jefatura'] = $row['jefatura'];
$actual_clave     = $row['contrasena'];
$tipo_usuario     = $row['tipo'];

if ($tipo_usuario == 0) {
    $_SESSION['p'] = 1;
    $clave_enviada = md5($contrasena_LDAP);

    if ($actual_clave === $clave_enviada) {
        if ($actual_clave === md5($usuario_LDAP)) {
            header("Location: cambiarclave.php");
            exit;
        }

        // Revisión de solicitudes pendientes
        $stmt2 = $conexion->prepare("SELECT COUNT(*) AS pen FROM solicitud WHERE aprobador = ? AND estado = 'P'");
        $stmt2->bind_param("s", $usuario_LDAP);
        $stmt2->execute();
        $res2 = $stmt2->get_result()->fetch_assoc();

        if ($res2['pen'] > 0) {
            header("Location: seguimiento.php");
        } else {
            header("Location: registroefr.php");
        }

    } else {
        header("Location: login.php?r=2"); // Contraseña incorrecta
    }

    exit;
}

// --- Autenticación LDAP para tipo distinto de 0 ---
$conectado_LDAP = ldap_connect($servidor_LDAP);
ldap_set_option($conectado_LDAP, LDAP_OPT_PROTOCOL_VERSION, 3);
ldap_set_option($conectado_LDAP, LDAP_OPT_REFERRALS, 0);

if ($conectado_LDAP) {
    $autenticado_LDAP = ldap_bind(
        $conectado_LDAP,$usuario_LDAP . "@" . $servidor_dominio,$contrasena_LDAP);

    if ($autenticado_LDAP) {
        $stmt3 = $conexion->prepare("SELECT COUNT(*) AS pen FROM solicitud WHERE aprobador = ? AND estado = 'P'");
        $stmt3->bind_param("s", $usuario_LDAP);
        $stmt3->execute();
        $res3 = $stmt3->get_result()->fetch_assoc();

        if ($res3['pen'] > 0) {
            header("Location: seguimiento.php");
        } else {
            header("Location: registroefr.php");
        }

        exit;

    } else {
        header("Location: login.php?r=5"); // Error en autenticación LDAP
        exit;
    }

} else {
    header("Location: login.php?r=1"); // Error conectando LDAP
    exit;
}
?>
