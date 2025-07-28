<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('America/Bogota');

require_once('../Models/Jeranquia.php');

class CrudJeranquia
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    /* =========================== CRUD Listar ==================== */
    public function listarPorTipo($idc, $offset, $porPagina)
    {
        $listaJeranquias = [];

        $sql = "SELECT jeranquia.idj AS idc, jeranquia.descripcion, estructura.detalle
                FROM jeranquia
                INNER JOIN estructura ON jeranquia.tipo = estructura.idc 
                WHERE estructura.idc = $idc AND estado = 'Activo'
                ORDER BY jeranquia.descripcion ASC
                LIMIT $offset, $porPagina";

        $resultado = $this->conexion->query($sql);

        if (!$resultado) {
            throw new Exception("Error en la consulta listar: " . $this->conexion->error);
        }

        while ($fila = $resultado->fetch_assoc()) {
            $listaJeranquias[] = $fila;
        }

        return $listaJeranquias;
    }

    /* ================= Contar registros por tipo =============== */
    public function contarPorTipo($idc)
    {
        $sql = "SELECT COUNT(*) as total 
                FROM jeranquia
                INNER JOIN estructura ON jeranquia.tipo = estructura.idc 
                WHERE estructura.idc = $idc AND estado = 'Activo'";

        $resultado = $this->conexion->query($sql);

        if (!$resultado) {
            throw new Exception("Error en la consulta contar registros: " . $this->conexion->error);
        }

        $fila = $resultado->fetch_assoc();
        return (int)$fila['total'];
    }

    /* ================= Verificar existencia de nombre =========== */
    public function existeNombre($nombre, $idc)
    {
        $nombreEscapado = $this->conexion->real_escape_string($nombre);
        $sql = "SELECT COUNT(*) as total 
                FROM jeranquia 
                WHERE descripcion LIKE '%$nombreEscapado%' 
                AND tipo = $idc AND estado = 'Activo'";

        $resultado = $this->conexion->query($sql);

        if (!$resultado) {
            throw new Exception("Error en la consulta verificar nombre existe: " . $this->conexion->error);
        }

        $fila = $resultado->fetch_assoc();
        return ($fila['total'] > 0);
    }

    /* =================== Crear nuevo cargo ===================== */
    public function crearJeranquia($nombre, $idc, $referencia = 0)
    {
        $nombreEscapado = $this->conexion->real_escape_string($nombre);
        $referencia = (int)$referencia;

        $sql = "INSERT INTO jeranquia (descripcion, tipo, referencia, estado) 
            VALUES (UPPER('$nombreEscapado'), $idc, $referencia, 'Activo')";

        if (!$this->conexion->query($sql)) {
            throw new Exception("Error al crear el cargo: " . $this->conexion->error);
        }
        return $this->conexion->insert_id;
    }

    /* ================= Obtener un cargo por ID ================= */
    public function obtenerPorId($id)
    {
        $id = (int)$id;
        $sql = "SELECT idj, descripcion, tipo 
                FROM jeranquia 
                WHERE idj = $id AND estado = 'Activo'";
        $resultado = $this->conexion->query($sql);

        if (!$resultado) {
            throw new Exception("Error en la consulta obtener por id: " . $this->conexion->error);
        }

        if ($resultado->num_rows === 0) {
            return null;
        }

        $data = $resultado->fetch_assoc();
        $data['idc'] = $data['idj']; // Agregar alias para compatibilidad
        return $data;
    }

    /* ================= Actualizar un cargo ===================== */
    public function actualizar($id, $datos)
    {
        $id = (int)$id;
        $nombre = $this->conexion->real_escape_string($datos['descripcion']);
        $sql = "UPDATE jeranquia SET descripcion = UPPER('$nombre') WHERE idj = $id";

        if (!$this->conexion->query($sql)) {
            throw new Exception("Error al actualizar el cargo: " . $this->conexion->error);
        }

        return true;
    }

    /* ================= Eliminar un cargo ======================= */
    public function eliminar($id)
    {
        $id = (int)$id;
        // $sql = "DELETE FROM jeranquia WHERE idj = $id";
        $sql = "UPDATE jeranquia SET estado = 'Inactivo' WHERE idj = $id";

        if (!$this->conexion->query($sql)) {
            throw new Exception("Error al eliminar el cargo: " . $this->conexion->error);
        }

        return true;
    }
}
