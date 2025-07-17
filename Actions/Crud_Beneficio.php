<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once('../Models/Beneficio.php');

class CrudBeneficio {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function buscarPorCodigo($codigo) {
        $safeCodigo = $this->conexion->real_escape_string($codigo);
        $sql = "SELECT * FROM solicitud WHERE codigo = '$safeCodigo' LIMIT 1";
        $resultado = $this->conexion->query($sql);
        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        return null;
    }

    public function crearBeneficio($beneficio) {
        $sql = sprintf(
            "INSERT INTO solicitud (codigo, grupo, beneficio, fecha, duracion, unidadmedida, valor, aprobador, fechasolicitud, estado) 
            VALUES ('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', NOW(), 'A')",
            $this->conexion->real_escape_string($beneficio->getCodigo()),
            $this->conexion->real_escape_string($beneficio->getGrupo()),
            $this->conexion->real_escape_string($beneficio->getBeneficio()),
            $this->conexion->real_escape_string($beneficio->getFecha()),
            $this->conexion->real_escape_string($beneficio->getDuracion()),
            $this->conexion->real_escape_string($beneficio->getUnidadmedida()),
            $this->conexion->real_escape_string($beneficio->getValor()),
            $this->conexion->real_escape_string($beneficio->getAprobador())
        );
        return $this->conexion->query($sql);
    }

    public function actualizarBeneficio($beneficio, $codigo) {
        $sql = sprintf(
            "UPDATE solicitud SET 
                grupo = '%s',
                beneficio = '%s',
                fecha = '%s',
                duracion = '%s',
                unidadmedida = '%s',
                valor = '%s',
                aprobador = '%s'
            WHERE codigo = '%s'",
            $this->conexion->real_escape_string($beneficio->getGrupo()),
            $this->conexion->real_escape_string($beneficio->getBeneficio()),
            $this->conexion->real_escape_string($beneficio->getFecha()),
            $this->conexion->real_escape_string($beneficio->getDuracion()),
            $this->conexion->real_escape_string($beneficio->getUnidadmedida()),
            $this->conexion->real_escape_string($beneficio->getValor()),
            $this->conexion->real_escape_string($beneficio->getAprobador()),
            $this->conexion->real_escape_string($codigo)
        );
        return $this->conexion->query($sql);
    }
}
?>