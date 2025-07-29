<?php
class LogEnvioCorreo {
    private $id;
    private $codigoUsuario;
    private $emailDestino;
    private $fechaHora;
    private $estado;
    private $detalleError;

    public function __construct() {
        $this->id = null;
        $this->codigoUsuario = '';
        $this->emailDestino = '';
        $this->fechaHora = '';
        $this->estado = '';
        $this->detalleError = '';
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getCodigoUsuario() { return $this->codigoUsuario; }
    public function setCodigoUsuario($codigoUsuario) { $this->codigoUsuario = $codigoUsuario; }

    public function getEmailDestino() { return $this->emailDestino; }
    public function setEmailDestino($emailDestino) { $this->emailDestino = $emailDestino; }

    public function getFechaHora() { return $this->fechaHora; }
    public function setFechaHora($fechaHora) { $this->fechaHora = $fechaHora; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    public function getDetalleError() { return $this->detalleError; }
    public function setDetalleError($detalleError) { $this->detalleError = $detalleError; }
}