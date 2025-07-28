<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('America/Bogota'); 

require_once('./Models/LogEnvioCorreo.php');

class CrudLogEnvioCorreo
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
        $listaEnviosCorreo = [];
        $sql = "SELECT codigo, cedula, nombres, cargo, logs_envio_correo.fecha_hora AS fecha_envio, logs_envio_correo.estado AS estado_envio, 
        logs_envio_correo.detalle_error AS detalle FROM `colaboradores` INNER JOIN logs_envio_correo 
        ON colaboradores.codigo = logs_envio_correo.codigo_usuario";

        if ($resultado = $this->conexion->query($sql)) {
            while ($fila = $resultado->fetch_assoc()) {
                $listaEnviosCorreo[] = $fila;
            }
            $resultado->free();
        } else {
            throw new Exception("Error en la consulta: " . $this->conexion->error);
        }

        return $listaEnviosCorreo;
    }


    /* ===================== Demás funciones ==============================
       ============= Buscar, actualizar, eliminar... ====================== */
}
?>