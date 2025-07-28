<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../Models/Colaborador.php');

class CrudColaborador {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /* =============== CRUD Listar =========
       ===================================== */

    public function listarTodo() {
        $listaColaboradores = [];
        $sql = "SELECT * FROM colaboradores";
        
        if ($resultado = $this->conexion->query($sql)) {
            while($fila = $resultado->fetch_assoc()) {
                $listaColaboradores[] = $fila;
            }
            $resultado->free();
        } else {
            throw new Exception("Error en la consulta: " . $this->conexion->error);
        }
        
        return $listaColaboradores;
    }

    /* =============== CRUD Crear =========
       ===================================== */

    public function crearColaborador($colaborador) {
        $sql = sprintf(
            "INSERT INTO colaboradores (
                codigo, cedula, nombres, cargo, direccion, 
                gerencia, jefatura, coordinacion, tipo, 
                codcargo, estado, jefe, contrasena, correo, menu
            ) VALUES (
                '%s', '%s', '%s', '%s', '%s', 
                '%s', '%s', '%s', 1, 
                '%s', 'A', 0, '%s', '%s', 1
            )",
            $this->conexion->real_escape_string($colaborador->getCodigo()),
            $this->conexion->real_escape_string($colaborador->getCedula()),
            $this->conexion->real_escape_string($colaborador->getNombres()),
            $this->conexion->real_escape_string($colaborador->getCargo()),
            $this->conexion->real_escape_string($colaborador->getDireccion()),
            $this->conexion->real_escape_string($colaborador->getGerencia()),
            $this->conexion->real_escape_string($colaborador->getJefatura()),
            $this->conexion->real_escape_string($colaborador->getCoordinacion()),
            $this->conexion->real_escape_string($colaborador->getCodCargo()),
            $this->conexion->real_escape_string($colaborador->getContrasena()),
            $this->conexion->real_escape_string($colaborador->getCorreo())
        );
        return $this->conexion->query($sql);
    }

    /* ================= Demás funciones =================
       === Buscar por id, actualizar, eliminar... ======== */
}
?>