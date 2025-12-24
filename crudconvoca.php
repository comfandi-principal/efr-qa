<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include "conecta.php";

if (!isset($_SESSION['rol'])) {
    echo json_encode(['ok' => false, 'msg' => 'Sesión no válida']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';
$mysqli = $conexion;

function jEsc($s) { return $s === null ? '' : $s; }

$uploadDir = "convocatoria/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* ==========================================================
   LISTAR REGISTROS
========================================================== */
if ($action === 'list') {
    $sql = "SELECT idcb, idb, j.descripcion AS detalle, c.descripcion, c.fecha, req, salarion, jornada, tplaza,
                   motivo, teletrabajo, cb.nombres AS analista, cb1.nombres AS analistac , notificar,c.estado
            FROM combos c
            INNER JOIN jeranquia j ON c.detalle = j.idj
            INNER JOIN colaboradores cb ON c.analista = cb.codigo
            INNER JOIN colaboradores cb1 ON c.analistac = cb1.cedula
            ORDER BY fecha DESC, idcb DESC";
    $res = $mysqli->query($sql);
    $out = [];

    while ($r = $res->fetch_assoc()) {
        // Asegurar formato numérico correcto
        /*$salario = is_numeric(str_replace('.', '', $r['salarion'])) 
            ? number_format((float)str_replace('.', '', $r['salarion']), 0, ',', '.') 
            : $r['salarion'];*/

        $out[] = [
            'idcb' => $r['idcb'],
            'idb' => $r['idb'],
            'detalle' => $r['detalle'],
            'descripcion' => jEsc($r['descripcion']),
            'estado' => $r['estado'],
            'estado_text' => $r['estado'] == 1 ? 'Activo' : ($r['estado']==2 ? 'Cerrada' : 'Inactivo'),
            'fecha' => $r['fecha'],
            'req' => $r['req'],
            'salarion' => $r['salarion'],
            'jornada' => $r['jornada'],
            'tplaza' => $r['tplaza'],
            'motivo' => $r['motivo'],
            'teletrabajo' => (int)$r['teletrabajo'],
            'analista' => $r['analista'],
            'analistac' => $r['analistac'],
            'notificar' => (int)$r['notificar']
        ];
    }

    echo json_encode($out);
    exit();
}

/* ==========================================================
   OBTENER UNO
========================================================== */
if ($action === 'get') {
    $id = $_POST['id'] ?? '';
    if (!$id) { echo json_encode([]); exit(); }

    $stmt = $mysqli->prepare("SELECT idcb, idb, detalle, descripcion, estado, fecha, req, salarion, jornada, tplaza, motivo, teletrabajo, analista, analistac, notificar FROM combos WHERE idcb = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    // Mostrar salario formateado en edición
    if ($row) {
        $row['salarion'] = number_format((float)str_replace('.', '', $row['salarion']), 0, ',', '.');
    }

    echo json_encode($row ?: []);
    exit();
}

/* ==========================================================
   CREAR NUEVO
========================================================== */
if ($action === 'create') {
    $detalle = $_POST['detalle'] ?? '';
    $estado = isset($_POST['estado']) ? intval($_POST['estado']) : 1;
    $fecha = $_POST['fecha'] ?? date('Y-m-d');
    $req = $_POST['req'] ?? '';
    $salarion = $_POST['salarion'] ?? '';
    $salarion = str_replace(['.', ','], '', $salarion); // ← limpiar formato
    $jornada = $_POST['jornada'] ?? '';
    $tplaza = $_POST['tplaza'] ?? '';
    $motivo = $_POST['motivo'] ?? '';
    $teletrabajo = isset($_POST['teletrabajo']) ? 1 : 0;
    $analista = $_POST['analista'] ?? '';
    $analistac = $_POST['analistac'] ?? '';
    $notificar = isset($_POST['notificar']) ? 1 : 0;
    $idb = 33;

    // Subida de archivo PDF
    $descripcion = '';
    if (!empty($_FILES['descripcion']['name'])) {
        $fileTmp = $_FILES['descripcion']['tmp_name'];
        $fileName = basename($_FILES['descripcion']['name']);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            $newName = uniqid('conv_') . '.pdf';
            $destino = $uploadDir . $newName;
            if (move_uploaded_file($fileTmp, $destino)) {
                $descripcion = $destino;
            }
        }
    }

    $stmt = $mysqli->prepare("INSERT INTO combos (idb, detalle, descripcion, estado, fecha, req, salarion, jornada, tplaza, motivo, teletrabajo, analista, analistac, notificar)
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ississssssiiii", $idb, $detalle, $descripcion, $estado, $fecha, $req, $salarion, $jornada, $tplaza, $motivo, $teletrabajo, $analista, $analistac, $notificar);
    $ok = $stmt->execute();
    $stmt->close();

    echo json_encode(['ok' => $ok, 'msg' => $ok ? 'Registro creado' : 'Error al crear']);
    exit();
}

/* ==========================================================
   ACTUALIZAR
========================================================== */
if ($action === 'update') {
    $id = $_POST['idcb'] ?? '';
    if (!$id) { echo json_encode(['ok'=>false,'msg'=>'Id faltante']); exit(); }

    $detalle = $_POST['detalle'] ?? '';
    $estado = isset($_POST['estado']) ? intval($_POST['estado']) : 1;
    $fecha = $_POST['fecha'] ?? null;
    $req = $_POST['req'] ?? '';
    $salarion = $_POST['salarion'] ?? '';
    $salarion = str_replace(['.', ','], '', $salarion); // ← limpiar puntos y comas
    $jornada = $_POST['jornada'] ?? '';
    $tplaza = $_POST['tplaza'] ?? '';
    $motivo = $_POST['motivo'] ?? '';
    $teletrabajo = isset($_POST['teletrabajo']) ? 1 : 0;
    $analista = $_POST['analista'] ?? '';
    $analistac = $_POST['analistac'] ?? '';
    $notificar = isset($_POST['notificar']) ? 1 : 0;

    // Subida de nuevo archivo (si aplica)
    $descripcion = $_POST['descripcion_actual'] ?? '';
    if (!empty($_FILES['descripcion']['name'])) {
        $fileTmp = $_FILES['descripcion']['tmp_name'];
        $fileName = basename($_FILES['descripcion']['name']);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if ($ext === 'pdf') {
            $newName = uniqid('conv_') . '.pdf';
            $destino = $uploadDir . $newName;
            if (move_uploaded_file($fileTmp, $destino)) {
                $descripcion = $destino;
            }
        }
    }

    $stmt = $mysqli->prepare("UPDATE combos SET detalle=?, descripcion=?, estado=?, fecha=?, req=?, salarion=?, jornada=?, tplaza=?, motivo=?, teletrabajo=?, analista=?, analistac=?, notificar=? WHERE idcb=?");
    $stmt->bind_param("ssissssssiisii", $detalle, $descripcion, $estado, $fecha, $req, $salarion, $jornada, $tplaza, $motivo, $teletrabajo, $analista, $analistac, $notificar, $id);
    $ok = $stmt->execute();
    $stmt->close();

    echo json_encode(['ok' => $ok, 'msg' => $ok ? 'Registro actualizado' : 'Error al actualizar']);
    exit();
}

/* ==========================================================
   ELIMINAR
========================================================== */
if ($action === 'delete') {
    $id = $_POST['id'] ?? '';

    if (!$id) { 
        echo json_encode(['ok' => false, 'msg' => 'Id faltante']); 
        exit(); 
    }

    // 1️⃣ Verificar si el detalle está siendo usado en solicitud
    $check = $mysqli->prepare("
        SELECT COUNT(*) AS total 
        FROM solicitud s
        INNER JOIN combos c ON s.escolaridad = c.detalle
        WHERE c.idcb = ?
    ");
    $check->bind_param("i", $id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();
    $check->close();

    if ($res['total'] > 0) {
        // Tiene registros asociados → no eliminar
        echo json_encode([
            'ok' => false,
            'msg' => 'No se puede eliminar la convocatoria: tiene postulaciones asociadas. '
        ]);
        exit();
    }

    // 2️⃣ Si no tiene asociaciones, eliminar normalmente
    $stmt = $mysqli->prepare("DELETE FROM combos WHERE idcb = ?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();

    echo json_encode([
        'ok' => $ok,
        'msg' => $ok ? 'Registro eliminado correctamente' : 'Error al eliminar el registro'
    ]);
    exit();
}

echo json_encode(['ok' => false, 'msg' => 'Acción no reconocida']);
exit();

?>
