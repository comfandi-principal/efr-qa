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
        $sql = "SELECT * FROM actividades";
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

    public function obtenerRelaciones() {
        $sql = "SELECT idb, beneficio, ids, plazact from actividades 
        INNER JOIN beneficios ON actividades.idBeneficio = beneficios.idb 
        INNER JOIN convocatorias on actividades.idConvocatoria = convocatorias.ids;";
        $result = $this->conexion->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /* ============== CRUD Actualizar Actividad ==================== */
    public function actualizarActividad($actividad)
    {
        $id = $this->conexion->real_escape_string($actividad->getId());
        $nombre = $this->conexion->real_escape_string($actividad->getNombre());
        $grupo = $this->conexion->real_escape_string($actividad->getGrupo());
        $tipo = $this->conexion->real_escape_string($actividad->getTipo());
        $beneficiarios = $this->conexion->real_escape_string($actividad->getBeneficiarios());
        $comentarios = $this->conexion->real_escape_string($actividad->getComentarios());
        $fechaInicio = $this->conexion->real_escape_string($actividad->getFechaInicio());
        $fechaFin = $this->conexion->real_escape_string($actividad->getFechaFin());
        $idBeneficio = $this->conexion->real_escape_string($actividad->getIdBeneficio());
        $idConvocatoria = $this->conexion->real_escape_string($actividad->getIdConvocatoria());
        $adjuntos = $this->conexion->real_escape_string($actividad->getAdjuntos());
        $estado = $this->conexion->real_escape_string($actividad->getEstado());

        $sql = sprintf(
            "UPDATE actividades SET 
                nombre = '%s',
                grupo = '%s',
                tipo = '%s',
                beneficiarios = '%s',
                comentarios = '%s',
                fechaInicio = '%s',
                fechaFin = '%s',
                idBeneficio = '%s',
                idConvocatoria = '%s',
                adjuntos = '%s',
                estado = '%s'
            WHERE id = '%s'",
            $nombre,
            $grupo,
            $tipo,
            $beneficiarios,
            $comentarios,
            $fechaInicio,
            $fechaFin,
            $idBeneficio,
            $idConvocatoria,
            $adjuntos,
            $estado,
            $id
        );

        return $this->conexion->query($sql);
    }

    /* ========================= CRUD Crear ====================== */
    public function crearActividad($actividad)
    {
        $idBeneficio = (int)$actividad->getIdBeneficio();
        $idConvocatoria = (int)$actividad->getIdConvocatoria();

        $nombre = $this->conexion->real_escape_string($actividad->getNombre());
        $grupo = $this->conexion->real_escape_string($actividad->getGrupo());
        $tipo = $this->conexion->real_escape_string($actividad->getTipo());
        $beneficiarios = $this->conexion->real_escape_string($actividad->getBeneficiarios());
        $comentarios = $this->conexion->real_escape_string($actividad->getComentarios());
        $fechaInicio = $this->conexion->real_escape_string($actividad->getFechaInicio());
        $fechaFin = $this->conexion->real_escape_string($actividad->getFechaFin());
        $adjuntos = $this->conexion->real_escape_string($actividad->getAdjuntos());
        $estado = $this->conexion->real_escape_string($actividad->getEstado());

        $sql = "INSERT INTO actividades (nombre, grupo, tipo, beneficiarios, comentarios, fechaInicio, fechaFin, idBeneficio,idConvocatoria, adjuntos, estado) 
        VALUES ('$nombre', '$grupo', '$tipo', '$beneficiarios', '$comentarios', '$fechaInicio', '$fechaFin', $idBeneficio, $idConvocatoria, '$adjuntos', '$estado')";
        return $this->conexion->query($sql);
    }

    /* ================== Obtener beneficios ===================== */
    public function obtenerBeneficios()
    {
        $sql = "SELECT idb, beneficio FROM beneficios WHERE referencia > 0";
        return $this->conexion->query($sql);
    }

    /* ================== Obtener convocatorias ================== */
    public function obtenerConvocatorias()
    {
        $sql = "SELECT ids, plazact FROM convocatorias";
        return $this->conexion->query($sql);
    }

    /* ====================== CRUD Eliminar (Inhabilitar) ===================== */
    public function eliminarActividad($id)
    {
        $safeId = $this->conexion->real_escape_string($id);
        $sql = "UPDATE actividades SET estado = 'Inactivo' WHERE id = '$safeId'";
        return $this->conexion->query($sql);
    }
}