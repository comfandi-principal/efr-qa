<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('America/Bogota'); 

require_once('../Models/Colaborador.php');

class CrudColaborador
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    /* =========================== CRUD Listar ====================
       ============================================================ */

    public function listarTodo()
    {
        $listaColaboradores = [];
        $sql = "SELECT * FROM colaboradores";

        if ($resultado = $this->conexion->query($sql)) {
            while ($fila = $resultado->fetch_assoc()) {
                $listaColaboradores[] = $fila;
            }
            $resultado->free();
        } else {
            throw new Exception("Error en la consulta: " . $this->conexion->error);
        }

        return $listaColaboradores;
    }

    /* ================= CRUD Buscar Colaborador ===============
       ========================================================= */

    public function buscarPorIdentificadores($codigo, $cedula, $correo)
    {
        $conditions = [];

        if (!empty($codigo)) {
            $safeCodigo = $this->conexion->real_escape_string($codigo);
            $conditions[] = "codigo = '$safeCodigo'";
        }

        if (!empty($cedula)) {
            $safeCedula = $this->conexion->real_escape_string($cedula);
            $conditions[] = "cedula = '$safeCedula'";
        }

        if (!empty($correo)) {
            $safeCorreo = $this->conexion->real_escape_string($correo);
            $conditions[] = "correo = '$safeCorreo'";
        }

        if (empty($conditions)) {
            return null;
        }

        $sql = "SELECT * FROM colaboradores 
            WHERE " . implode(' OR ', $conditions) . "
            LIMIT 1";

        try {
            $resultado = $this->conexion->query($sql);
            if ($resultado && $resultado->num_rows > 0) {
                return $resultado->fetch_assoc();
            }
            return null;
        } catch (Exception $e) {
            error_log("Error en buscarPorIdentificadores: " . $e->getMessage());
            return null;
        }
    }

    /* =================== CRUD Actualizar Colaborador =====================
       ===================================================================== */

    public function actualizarColaborador($colaborador, $codigoOriginal)
    {
        $sql = sprintf(
            "UPDATE colaboradores SET codigo = '%s', 
                                      cedula = '%s', 
                                     nombres = '%s', 
                                       cargo = '%s', 
                                   direccion = '%s', 
                                    gerencia = '%s', 
                                    jefatura = '%s', 
                                coordinacion = '%s', 
                                       fecha = '%s', 
                                    codcargo = '%s',  
                                        jefe = '%s',
                                  contrasena = '%s', 
                                      correo = '%s'
                                WHERE codigo = '%s'",
            $this->conexion->real_escape_string($colaborador->getCodigo()),
            $this->conexion->real_escape_string($colaborador->getCedula()),
            $this->conexion->real_escape_string($colaborador->getNombres()),
            $this->conexion->real_escape_string($colaborador->getCargo()),
            $this->conexion->real_escape_string($colaborador->getDireccion()),
            $this->conexion->real_escape_string($colaborador->getGerencia()),
            $this->conexion->real_escape_string($colaborador->getJefatura()),
            $this->conexion->real_escape_string($colaborador->getCoordinacion()),
            $this->conexion->real_escape_string($colaborador->getFecha()),
            $this->conexion->real_escape_string($colaborador->getCodCargo()),
            $this->conexion->real_escape_string($colaborador->getJefe()),
            $this->conexion->real_escape_string($colaborador->getContrasena()),
            $this->conexion->real_escape_string($colaborador->getCorreo()),
            $this->conexion->real_escape_string($codigoOriginal)
        );
        return $this->conexion->query($sql);
    }

    /* ========================= CRUD Crear ======================
       ============================================================ */
    public function crearColaborador($colaborador)
    {
        $sql = sprintf(
            "INSERT INTO colaboradores (codigo, cedula, nombres, cargo, direccion, gerencia, jefatura, coordinacion, fecha, tipo, codcargo, 
            estado, jefe, contrasena, correo, menu,ciudad,fingreso) VALUES ('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', 1, '%s', 'A','%s', '%s', '%s', 1,2,'%s')",
            $this->conexion->real_escape_string($colaborador->getCodigo()),
            $this->conexion->real_escape_string($colaborador->getCedula()),
            $this->conexion->real_escape_string($colaborador->getNombres()),
            $this->conexion->real_escape_string($colaborador->getCargo()),
            $this->conexion->real_escape_string($colaborador->getDireccion()),
            $this->conexion->real_escape_string($colaborador->getGerencia()),
            $this->conexion->real_escape_string($colaborador->getJefatura()),
            $this->conexion->real_escape_string($colaborador->getCoordinacion()),
            $this->conexion->real_escape_string($colaborador->getFecha()),
            $this->conexion->real_escape_string($colaborador->getCargo()),
            $this->conexion->real_escape_string($colaborador->getJefe()),
            $this->conexion->real_escape_string($colaborador->getContrasena()),
            $this->conexion->real_escape_string($colaborador->getCorreo()),
            $this->conexion->real_escape_string($colaborador->getFecha())
        );
        return $this->conexion->query($sql);
    }

    /* ===================== Demás funciones ==============================
       ============= Buscar, actualizar, eliminar... ====================== */
}
?>