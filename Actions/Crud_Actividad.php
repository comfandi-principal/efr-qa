<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('America/Bogota');

require_once(__DIR__ . '/../Models/Actividad.php');

class CrudActividad
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    /* =========================== CRUD Listar ==================== */
    public function listarTodo()
    {
        $sql = "SELECT a.*, g.beneficio AS grupo, b.beneficio AS beneficio 
        FROM actividades a 
        LEFT JOIN beneficios g ON a.grupo = g.idb 
        LEFT JOIN beneficios b ON a.beneficio = b.idb ORDER BY a.id DESC;";
        $result = $this->conexion->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /* ========================= CRUD Buscar  ===================== */
    public function buscarPorId($id)
    {
        $safeId = $this->conexion->real_escape_string($id);
        $sql = "SELECT * FROM actividades WHERE id = '$safeId'";
        $result = $this->conexion->query($sql);
        return $result->fetch_assoc();
    }

    /* ======================== CRUD Traer Relaciones ====================== */

    /* public function obtenerBeneficiosPorGrupo($grupoId)
    {
        $safeId = $this->conexion->real_escape_string($grupoId);
        $sql = "SELECT idb, beneficio FROM beneficios WHERE referencia = '$safeId'";
        return $this->conexion->query($sql);
    } */

    /* ======================== CRUD Traer Combos ====================== */

    /* public function obtenerCombosPorActividad()
    {
        $sql = "SELECT a.id, a.idCombo, c.idcb, c.idb, c.detalle, c.estado FROM actividades a
        INNER JOIN combos c ON a.idCombo = c.idb";
        $result = $this->conexion->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    } */

    public function listarCombos()
    {
        $sql = "SELECT idcb, idb, detalle FROM combos WHERE estado = 1";
        return $this->conexion->query($sql);
    }

    /* ============== CRUD Actualizar Actividad ==================== */
    public function actualizarActividad($actividad)
    {
        $id = $this->conexion->real_escape_string($actividad->getId());
        $nombre = $this->conexion->real_escape_string($actividad->getNombre());
        $grupo = $this->conexion->real_escape_string($actividad->getGrupo());
        $beneficio = $this->conexion->real_escape_string($actividad->getBeneficio());
        $beneficiarios = $this->conexion->real_escape_string($actividad->getBeneficiarios());
        $fechaInicio = $this->conexion->real_escape_string($actividad->getFechaInicio());
        $fechaFin = $this->conexion->real_escape_string($actividad->getFechaFin());
        $estado = $this->conexion->real_escape_string($actividad->getEstado());
        $campos_adicionales = $this->conexion->real_escape_string($actividad->getCamposAdicionales());
        $idCombo = $this->conexion->real_escape_string($actividad->getIdCombo());
        $adjuntos = $this->conexion->real_escape_string($actividad->getAdjuntos());

        $sql = sprintf(
            "UPDATE actividades SET 
                nombre = '%s',
                grupo = '%s',
                beneficio = '%s',
                beneficiarios = '%s',
                fechaInicio = '%s',
                fechaFin = '%s',
                estado = '%s',
                campos_adicionales = '%d',
                idCombo ='%s',
                adjuntos = '%s'
            WHERE id = '%s'",
            $nombre,
            $grupo,
            $beneficio,
            $beneficiarios,
            $fechaInicio,
            $fechaFin,
            $estado,
            $campos_adicionales,
            $idCombo,
            $adjuntos,
            $id
        );

        return $this->conexion->query($sql);
    }

    /* ========================= CRUD Crear ====================== */
    public function crearActividad($actividad)
    {
        $id = (int)$actividad->getId();
        $nombre = $this->conexion->real_escape_string($actividad->getNombre());
        $grupo = $this->conexion->real_escape_string($actividad->getGrupo());
        $beneficio = $this->conexion->real_escape_string($actividad->getBeneficio());
        $beneficiarios = $this->conexion->real_escape_string($actividad->getBeneficiarios());
        $fechaInicio = $this->conexion->real_escape_string($actividad->getFechaInicio());
        $fechaFin = $this->conexion->real_escape_string($actividad->getFechaFin());
        $estado = $this->conexion->real_escape_string($actividad->getEstado());
        $campos_adicionales = $this->conexion->real_escape_string($actividad->getCamposAdicionales());
        $idCombo = $this->conexion->real_escape_string($actividad->getIdCombo());
        $adjuntos = $this->conexion->real_escape_string($actividad->getAdjuntos());

        $sql = "INSERT INTO actividades (nombre, grupo, beneficio, beneficiarios, fechaInicio, fechaFin, estado,campos_adicionales, idCombo, adjuntos ) 
        VALUES ('$nombre', '$grupo', '$beneficio', '$beneficiarios', '$fechaInicio', '$fechaFin', '$estado', $campos_adicionales, $idCombo, '$adjuntos')";
        return $this->conexion->query($sql);
    }

    /* ================== Obtener beneficios ===================== */
    public function obtenerBeneficios()
    {
        $sql = "SELECT idb, beneficio FROM beneficios WHERE referencia > 0";
        return $this->conexion->query($sql);
    }

    /* ================== Obtener grupos ================== */
    public function obtenerGrupos()
    {
        $sql = "SELECT idb,beneficio FROM beneficios
                                       WHERE referencia = 0
                                        AND estado = 'A'
                                      ORDER BY beneficio ASC";
        return $this->conexion->query($sql);
    }

    /* ====================== CRUD Eliminar (Inhabilitar) ===================== */
    public function eliminarActividad($id)
    {
        $safeId = $this->conexion->real_escape_string($id);
        // $sql = "UPDATE actividades SET estado = 'Inactivo' WHERE id = '$safeId'";
        $sql = "DELETE FROM actividades WHERE id = '$safeId'";
        return $this->conexion->query($sql);
    } 
}
