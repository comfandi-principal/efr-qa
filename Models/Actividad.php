<?php
class Actividad
{
    private $id;
    private $nombre;
    private $grupo;
    private $beneficio;
    private $beneficiarios;
    private $fechaInicio;
    private $fechaFin;
    private $estado;
    private $campos_adicionales;
    private $idCombo;
    private $adjuntos;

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
    public function getBeneficio()
    {
        return $this->beneficio;
    }
    public function setBeneficio($beneficio)
    {
        $this->beneficio = $beneficio;
    }
    public function getBeneficiarios()
    {
        return $this->beneficiarios;
    }
    public function setBeneficiarios($beneficiarios)
    {
        $this->beneficiarios = $beneficiarios;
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
    public function getEstado()
    {
        return $this->estado;
    }
    public function setEstado($estado)
    {
        $this->estado = $estado;
    }
    public function getCamposAdicionales()
    {
        return $this->campos_adicionales;
    }
    public function setCamposAdicionales($campos_adicionales)
    {
        $this->campos_adicionales = $campos_adicionales;
    }
    public function getIdCombo()
    {
        return $this->idCombo;
    }
    public function setIdCombo($idCombo)
    {
        $this->idCombo = $idCombo;
    }
    public function getAdjuntos()
    {
        return $this->adjuntos;
    }
    public function setAdjuntos($adjuntos)
    {
        $this->adjuntos = $adjuntos;
    }
}
