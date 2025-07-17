<?php
class Beneficio
{
    private $ids;
    private $codigo;
    private $grupo;
    private $beneficio;
    private $fecha;
    private $duracion;
    private $unidadmedida;
    private $valor;
    private $aprobador;

    public function getIds()
    {
        return $this->ids;
    }
    public function setIds($ids)
    {
        $this->ids = $ids;
    }

    public function getCodigo()
    {
        return $this->codigo;
    }
    public function setCodigo($codigo)
    {
        $this->codigo = $codigo;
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

    public function getFecha()
    {
        return $this->fecha;
    }
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    }

    public function getDuracion()
    {
        return $this->duracion;
    }
    public function setDuracion($duracion)
    {
        $this->duracion = $duracion;
    }

    public function getUnidadmedida()
    {
        return $this->unidadmedida;
    }
    public function setUnidadmedida($unidadmedida)
    {
        $this->unidadmedida = $unidadmedida;
    }

    public function getValor()
    {
        return $this->valor;
    }
    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    public function getAprobador()
    {
        return $this->aprobador;
    }
    public function setAprobador($aprobador)
    {
        $this->aprobador = $aprobador;
    }
}
