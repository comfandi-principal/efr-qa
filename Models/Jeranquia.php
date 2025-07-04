<?php
class Jeranquia {
    private $idj;
    private $descripcion;
    private $tipo;
    private $referencia;

    private $estado;

   
    public function __construct() {}

    public function getIdj() { 
        return $this->idj; 
    }
    public function setIdj($idj) { 
        $this->idj = $idj; 
    }
    public function getDescripcion() { 
        return $this->descripcion; 
    }
    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion; 
    }
    public function getTipo() { 
        return $this->tipo; 
    }
    public function setTipo($tipo) { 
        $this->tipo = $tipo; 
    }
    public function getReferencia() { 
        return $this->referencia; 
    }
    public function setReferencia($referencia) { 
        $this->referencia = $referencia; 
    }
    public function getEstado() { 
        return $this->estado; 
    }
    public function setEstado($estado) { 
        $this->estado = $estado; 
    }
}
?>