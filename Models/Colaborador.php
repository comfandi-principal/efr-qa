<?php
	class Colaborador {

		private $codigo;
        private $cedula;
        private $nombres;
        private $cargo;
        private $direccion;
        private $gerencia;
        private $jefatura;
        private $coordinacion;
        private $clave;
        private $tipo;
        private $fecha;
        private $codcargo;
        private $estado;
        private $aprobadorefr;
        private $jefe;
        private $contrasena;
        private $ciudad;
        private $fingreso;
        private $correo;
        private $menu;
        private $ubicacion;

		function __construct(){}

		public function getCodigo(){
            return $this->codigo;
        }
        public function setCodigo($codigo){
            $this->codigo = $codigo;
        }
        public function getCedula(){
		return $this->cedula;
		}
		public function setCedula($cedula){
			$this->cedula = $cedula;
        }
        public function getNombres(){
            return $this->nombres;
        }
        public function setNombres($nombres){
            $this->nombres = $nombres;
        }
        public function getCargo(){
            return $this->cargo;
        }
        public function setCargo($cargo){
            $this->cargo = $cargo;
        }
        public function getDireccion(){
            return $this->direccion;
        }
        public function setDireccion($direccion){
            $this->direccion = $direccion;
        }
        public function getGerencia(){
            return $this->gerencia;
        }
        public function setGerencia($gerencia){
            $this->gerencia = $gerencia;
        }
        public function getJefatura(){
            return $this->jefatura;
        }
        public function setJefatura($jefatura){
            $this->jefatura = $jefatura;
        }
        public function getCoordinacion(){
            return $this->coordinacion;
        }
        public function setCoordinacion($coordinacion){
            $this->coordinacion = $coordinacion;
        }
        public function getClave(){
            return $this->clave;
        }
        public function setClave($clave){
            $this->clave = $clave;
        }
        public function getTipo(){
            return $this->tipo;
        }
        public function setTipo($tipo){
            $this->tipo = $tipo;
        }
        public function getFecha(){
            return $this->fecha;
        }
        public function setFecha($fecha){
            $this->fecha = $fecha;
        }
        public function getCodCargo(){
            return $this->codcargo;
        }
        public function setCodCargo($codcargo){
            $this->codcargo = $codcargo;
        }
        public function getEstado(){
            return $this->estado;
        }
        public function setEstado($estado){
            $this->estado = $estado;
        }
        public function getAprobadorEfr(){
            return $this->aprobadorefr;
        }
        public function setAprobadorEfr($aprobadorefr){
            $this->aprobadorefr = $aprobadorefr;
        }
        public function getJefe(){
            return $this->jefe;
        }
        public function setJefe($jefe){
            $this->jefe = $jefe;
        }
        public function getContrasena(){
            return $this->contrasena;
        }
        public function setContrasena($contrasena){
            $this->contrasena = $contrasena;
        }
        public function getCiudad(){
            return $this->ciudad;
        }
        public function setCiudad($ciudad){
            $this->ciudad = $ciudad;
        }
        public function getFIngreso(){
            return $this->fingreso;
        }
        public function setFIngreso($fingreso){
            $this->fingreso = $fingreso;
        }
        public function getCorreo(){
            return $this->correo;
        }
        public function setCorreo($correo){
            $this->correo = $correo;
        }
        public function getMenu(){
            return $this->menu;
        }
        public function setMenu($menu){
            $this->menu = $menu;
        }
        public function getUbicacion(){
            return $this->ubicacion;
        }
        public function setUbicacion($ubicacion){
            $this->ubicacion = $ubicacion;
        }
	}
?>