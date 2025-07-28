<?php
class Actividad
{
    private $id;
    private $nombre;
    private $grupo;
    private $tipo;
    private $beneficiarios;
    private $comentarios;
    private $fechaInicio;
    private $fechaFin;
    private $idBeneficio;
    private $idConvocatoria;
    private $adjuntos;
    private $estado;

    public function __construct() {}

    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function getGrupo()
    {
        return $this->grupo;
    }
    public function setGrupo($grupo)
    {
        $this->grupo = $grupo;
    }
    public function getTipo()
    {
        return $this->tipo;
    }
    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }
    public function getBeneficiarios()
    {
        return $this->beneficiarios;
    }
    public function setBeneficiarios($beneficiarios)
    {
        $this->beneficiarios = $beneficiarios;
    }
    public function getComentarios()
    {
        return $this->comentarios;
    }
    public function setComentarios($comentarios)
    {
        $this->comentarios = $comentarios;
    }
    public function getFechaInicio()
    {
        return $this->fechaInicio;
    }
    public function setFechaInicio($fechaInicio)
    {
        $this->fechaInicio = $fechaInicio;
    }
    public function getFechaFin()
    {
        return $this->fechaFin;
    }
    public function setFechaFin($fechaFin)
    {
        $this->fechaFin = $fechaFin;
    }
    public function getIdBeneficio()
    {
        return $this->idBeneficio;
    }
    public function setIdBeneficio($idBeneficio)
    {
        $this->idBeneficio = $idBeneficio;
    }
    public function getIdConvocatoria()
    {
        return $this->idConvocatoria;
    }
    public function setIdConvocatoria($idConvocatoria)
    {
        $this->idConvocatoria = $idConvocatoria;
    }
    public function getAdjuntos()
    {
        return $this->adjuntos;
    }
    public function setAdjuntos($adjuntos)
    {
        $this->adjuntos = $adjuntos;
    }
    public function getEstado()
    {
        return $this->estado;
    }
    public function setEstado($estado)
    {
        $this->estado = $estado;
    }
}
