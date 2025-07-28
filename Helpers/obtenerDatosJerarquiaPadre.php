<?php
header('Content-Type: application/json');

/* ======================================================
   === Incluye el modelo y sus manejadores (CRUDS) === */

require_once("../conecta.php");
require_once '../Models/Jeranquia.php';
require_once '../Actions/Crud_Jeranquia.php';

// Mapeo de tipos a ID de estructura
$mapTipoToIdc = [
    'direccion' => 4,
    'gerencia' => 6,
    'jefatura' => 7,
    'coordinacion' => 3
];

try {
    global $conexion;
    $crudJeranquia = new CrudJeranquia($conexion);

    // Obtener acción
    $accion = $_POST['accion'] ?? '';

    // Manejar diferentes acciones
    switch ($accion) {
        case 'verificar_nombre':
            $nombre = $_POST['nombre'] ?? '';
            $tipoCargo = $_POST['tipo_cargo'] ?? '';

            if (empty($nombre) || empty($tipoCargo)) {
                throw new Exception("Datos incompletos para verificación");
            }

            if (!isset($mapTipoToIdc[$tipoCargo])) {
                throw new Exception("Tipo de cargo no válido para verificación");
            }

            $idc = $mapTipoToIdc[$tipoCargo];
            $existe = $crudJeranquia->existeNombre($nombre, $idc);

            echo json_encode(['existe' => $existe]);
            exit;

        case 'obtener_por_id':
            $id = $_POST['id'] ?? 0;
            if (!$id) {
                throw new Exception("ID no proporcionado");
            }

            $cargo = $crudJeranquia->obtenerPorId($id);

            if (!$cargo) {
                throw new Exception("Cargo no encontrado");
            }

            // Asegurar compatibilidad con frontend
            $cargo['idc'] = $cargo['idj'];
            echo json_encode($cargo);
            exit;

        case 'actualizar':
            $id = $_POST['id'] ?? 0;
            $nombre = $_POST['nombre'] ?? '';

            if (!$id || !$nombre) {
                throw new Exception("Datos incompletos para actualizar");
            }

            $result = $crudJeranquia->actualizar($id, ['descripcion' => $nombre]);

            echo json_encode(['success' => $result]);
            exit;

        case 'eliminar':
            $id = $_POST['id'] ?? 0;
            if (!$id) {
                throw new Exception("ID no proporcionado");
            }

            $result = $crudJeranquia->eliminar($id);

            echo json_encode(['success' => $result]);
            exit;

        default:
            // Acción por defecto: obtener datos para tabla
            $tipo = $_POST['tipo'] ?? '';
            $pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
            $porPagina = isset($_POST['por_pagina']) ? (int)$_POST['por_pagina'] : 20;
            $tiposPermitidos = ['direccion', 'gerencia', 'jefatura', 'coordinacion'];

            if (!in_array($tipo, $tiposPermitidos)) {
                throw new Exception("Tipo de consulta no válido");
            }

            // Validar página y por_pagina
            if ($pagina < 1) $pagina = 1;
            if ($porPagina < 1) $porPagina = 20;

            $offset = ($pagina - 1) * $porPagina;

            if (!isset($mapTipoToIdc[$tipo])) {
                throw new Exception("Tipo no manejado");
            }

            $idc = $mapTipoToIdc[$tipo];

            // Obtener datos usando el CRUD
            $totalRegistros = $crudJeranquia->contarPorTipo($idc);
            $totalPaginas = ceil($totalRegistros / $porPagina);
            $datos = $crudJeranquia->listarPorTipo($idc, $offset, $porPagina);

            // Construir respuesta
            $respuesta = [
                'datos' => $datos,
                'paginacion' => [
                    'totalRegistros' => $totalRegistros,
                    'totalPaginas' => $totalPaginas,
                    'paginaActual' => $pagina,
                    'porPagina' => $porPagina
                ]
            ];

            echo json_encode($respuesta);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
