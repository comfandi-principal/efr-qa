<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Verificar autenticación
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 2) {
    header('location: ../login.php');
    exit;
}

require_once("../conecta.php");
require_once('../Models/Actividad.php');
require_once('../Actions/Crud_Actividad.php');

$action = $_REQUEST['action'] ?? '';
$crud = new CrudActividad($conexion);

switch ($action) {
    case 'create':
        crearActividad($crud);
        break;
        
    case 'update':
        actualizarActividad($crud);
        break; 
    /* case 'delete':
        eliminarActividad($crud);
        break; */

    default:
        header('Location: ../actividades.php');
        exit;
}

function crearActividad($crud) {
    $actividad = new Actividad();
    
    // Asignar valores
    $actividad->setNombre($_POST['inputName'] ?? '');
    $actividad->setGrupo($_POST['grupo'] ?? '');
    $actividad->setBeneficio($_POST['beneficio'] ?? 0);
    $actividad->setBeneficiarios($_POST['beneficiarios'] ?? '');
    $actividad->setFechaInicio($_POST['fechaInicio'] ?? '');
    $actividad->setFechaFin($_POST['fechaFin'] ?? '');
    $actividad->setEstado($_POST['estado'] ?? 'Activo');
    $camposAdicionales = isset($_POST['campos_adicionales']) ? 1 : 0;
    $actividad->setCamposAdicionales($camposAdicionales);
    $actividad->setIdCombo($_POST['idCombo'] ?? '');
    
    // Manejar archivo adjunto
    $adjuntosPath = '';
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../archivos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileExtension = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
        $fechaHora = date('d-m-Y_H-i-s');
        $newFilename = uniqid() . '_' . $fechaHora . '.' . $fileExtension;
        
        $uploadFile = $uploadDir . $newFilename;
        
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $uploadFile)) {
            $adjuntosPath = 'archivos/' . $newFilename;
        }
    }
    $actividad->setAdjuntos($adjuntosPath);
    
    if ($crud->crearActividad($actividad)) {
        header('Location: ../actividades.php?success=1');
    } /* else {
        header('Location: ../Views/crearActividad.php?error=1');
    } */
    exit;
}

function actualizarActividad($crud) {
    $actividad = new Actividad();
    $actividad->setId($_POST['id']);
    $actividad->setNombre($_POST['inputName'] ?? '');
    $actividad->setGrupo($_POST['grupo'] ?? '');
    $actividad->setBeneficio($_POST['beneficio'] ?? 0);
    $actividad->setBeneficiarios($_POST['beneficiarios'] ?? '');
    $actividad->setFechaInicio($_POST['fechaInicio'] ?? '');
    $actividad->setFechaFin($_POST['fechaFin'] ?? '');
    $actividad->setEstado($_POST['estado'] ?? 'Activo');
    $camposAdicionales = isset($_POST['campos_adicionales']) ? 1 : 0;
    $actividad->setCamposAdicionales($camposAdicionales);
    $actividad->setIdCombo($_POST['idCombo'] ?? '');

    // Obtener actividad actual para el archivo
    $actividadActual = $crud->buscarPorId($_POST['id']);
    
    // Manejar archivo adjunto
    $adjuntosPath = $actividadActual['adjuntos'];
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../archivos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileExtension = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
        $fechaHora = date('d-m-Y_H-i-s');
        $newFilename = uniqid() . '_' . $fechaHora . '.' . $fileExtension;
        
        $uploadFile = $uploadDir . $newFilename;
        
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $uploadFile)) {
            $adjuntosPath = 'archivos/' . $newFilename;
            // Eliminar archivo anterior si existe
            if ($actividadActual['adjuntos'] && file_exists('../' . $actividadActual['adjuntos'])) {
                unlink('../' . $actividadActual['adjuntos']);
            }
        }
    }
    $actividad->setAdjuntos($adjuntosPath);
    
    if ($crud->actualizarActividad($actividad)) {
        header('Location: ../actividades.php?success=1');
    } /* else {
        header('Location: ../Views/editarActividad.php?id=' . $_POST['id'] . '&error=1');
    } */
    exit;
}

/* function eliminarActividad($crud) {
    $id = $_GET['id'] ?? 0;
    if ($id) {
        // Obtener actividad para eliminar archivo adjunto
        $actividad = $crud->buscarPorId($id);
        if ($crud->eliminarActividad($id)) {
            // Eliminar archivo adjunto si existe
            if ($actividad['adjuntos'] && file_exists('../' . $actividad['adjuntos'])) {
                unlink('../' . $actividad['adjuntos']);
            }
            header('Location: ../actividades.php?success=1');
        } else {
            header('Location: ../actividades.php?error=1');
        }
    } else {
        header('Location: ../actividades.php?error=1');
    }
    exit;
} */