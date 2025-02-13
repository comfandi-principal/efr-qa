<?php
  
date_default_timezone_set("America/Lima");
session_start();
error_reporting(0);

 include("conecta.php");
 include("cruduser.php");
 include("crearusuario.php");

 $resultdir -> data_seek(0);
 $resultger -> data_seek(0);
 $resultjef -> data_seek(0);
 $resultcor -> data_seek(0);
 $resultcg  -> data_seek(0);
 $resultjf  -> data_seek(0);
 $resultciu -> data_seek(0);
 $resultmen -> data_seek(0);
 

 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];


 if (!isset($rol)) {
 header("Location: login.php");
 }


     if (isset($_GET['filter']))
     {

        if($_GET['filter'] > 0)
         {
             $col = $_GET['filter'];

             $result2 = $conexion ->query("SELECT c.codigo, c.cedula,c.nombres,j4.idj AS idcar,j4.descripcion AS cargo,
                                                  j3.idj AS idcor,j3.descripcion AS coordinacion,
                                                  j2.idj AS idjef,j2.descripcion AS jefatura,
                                                  j1.idj AS idger,j1.descripcion AS gerencia,
                                                  j.idj AS iddir,j.descripcion AS direccion,
                                                  CASE c.estado WHEN 'A' THEN 'ACTIVO'
                                                              WHEN 'I' THEN 'INACTIVO' END estado1, c.estado,c.clave,c.tipo, 
                                                  c1.nombres AS njefe,c.jefe,c.aprobadorefr,
                                                  CASE c.tipo WHEN '0' THEN 'Usuario no Windows' ELSE 'Usuario Windows' END AS ntipo,
                                                  cd.descripcion AS regional,c.correo,c.fingreso,
                                                  (SELECT DISTINCT(referencia) FROM `menu` WHERE id = c.menu) as opmenu      
                                             FROM colaboradores c 
                                            LEFT JOIN jeranquia j ON c.direccion = j.idj
                                            LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
                                            LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
                                            LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
                                            LEFT JOIN jeranquia j4 ON c.codcargo = j4.idj
                                            LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
                                            LEFT JOIN ciudad cd ON c.ciudad = cd.idc
                                            WHERE c.codigo = '$col'");

             $row2 = $result2->fetch_assoc();

         }
    }




?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Somos EFR</title>

    <!--link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"-->
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/logoefr.png">


    <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>

    <script language="javascript">
        $(document).ready(function(){
            $("#direccion").on('change', function () {
                $("#direccion option:selected").each(function () {
                    idj=$(this).val();
                    $.post("gerenciadd.php", { idj: idj }, function(data){
                        $("#gerencia").html(data);
                    });
                });
            });
        });

        $(document).ready(function(){
            $("#gerencia").on('change', function () {
                $("#gerencia option:selected").each(function () {
                    idj=$(this).val();
                    $.post("jefaturadd.php", { idj: idj }, function(data){
                        $("#jefatura").html(data);
                    });
                });
            });
        });

        $(document).ready(function(){
            $("#jefatura").on('change', function () {
                $("#jefatura option:selected").each(function () {
                    idj=$(this).val();
                    $.post("coordinacionad.php", { idj: idj }, function(data){
                        $("#coordinacion").html(data);
                    });
                });
            });
        });

        $(document).ready(function(){
            $("#direccion").on('change', function () {
                $("#direccion option:selected").each(function () {
                    idj=$(this).val();
                    $.post("cargosad.php", { idj: idj }, function(data){
                        $("#cargos").html(data);
                    });
                });
            });
        });
   </script>



</head>
<body>

<nav class="navbar navbar navbar-light bg-light navbar-fixed-top">
    <?php   include('nav.php');  ?>
  </nav>

    
  <br>
<div class="container">
	<div class="content">
			<h2>Gestión de usuarios efr</h2>
			<hr />

            <div class="row justify-content-end">
                <div class="col-auto">
                    <a href="nuevousuario.php" class="btn btn-primary btn-sm" >Nuevo Registro</a>
                </div>
            </div>

        <form class="form-inline" method="GET">

            <div class="row justify-content-center">
                <div class="col-sm-2 col-sm-offset-1">
                    <div class="form-group">
                        <input type="text" id="filter" name="filter" class="form-control form-control-sm" placeholder="Buscar por código">
                    </div>
                </div>
                <div class="col-sm-2 col-sm-offset-1">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-sm"  title="Buscar Usuario"><span class="glyphicon glyphicon-search" aria-hidden="true"></span>Buscar</button>
                    </div>
                </div>
            </div>
        </form>


        <div class="row">
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="documento" class="col-sm-1 control-label">Cédula</label>
                        <input type="text" class="form-control form-control-sm" id="documento" name="documento" value="<?php if (isset($row2['cedula'])) {echo $row2['cedula'];} ?>" class="form-control" readonly>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="form-group">
                    <label for="nombres" class="col-sm-1 control-label">Nombres</label>
                        <input type="text" class="form-control form-control-sm" id="nombres" name="nombres" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['nombres'])) {echo $row2['nombres'];} ?>" readonly>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="form-group">
                    <label for="direccione" class="col-sm-1 control-label">Dirección</label>
                        <input type="text" class="form-control form-control-sm" id="direccione" name="direccione" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['direccion'])) {echo $row2['direccion'];} ?>" readonly>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="form-group">
                    <label for="gerenciae" class="col-sm-1 control-label">Gerencia</label>
                        <input type="text" class="form-control form-control-sm" id="gerenciae" name="gerenciae" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['gerencia'])) {echo $row2['gerencia'];} ?>" readonly>
                </div>
            </div>
        </div>

        <br>

        <div class="row">
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="jefaturae" class="col-sm-1 control-label">Jefatura</label>
                        <input type="text" class="form-control form-control-sm" id="jefaturae" name="jefaturae" value="<?php if (isset($row2['jefatura'])) {echo $row2['jefatura'];} ?>" class="form-control" readonly>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="form-group">
                    <label for="coordinacione" class="col-sm-1 control-label">Coordinación</label>
                        <input type="text" class="form-control form-control-sm" id="coordinacione" name="coordinacione" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['coordinacion'])) {echo $row2['coordinacion'];} ?>" readonly>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="form-group">
                    <label for="cargoe" class="col-sm-1 control-label">Cargo</label>
                        <input type="text" class="form-control form-control-sm" id="cargoe" name="cargoe" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['cargo'])) {echo $row2['cargo'];} ?>" readonly>
                </div>
            </div>

            <div class="col-sm-2">
                <div class="form-group">
                    <label for="estadoe" class="col-sm-1 control-label">Estado</label>
                        <input type="text" class="form-control form-control-sm" id="estadoe" name="estadoe" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['estado1'])) {echo $row2['estado1'];} ?>" readonly>
                </div>
            </div>
        </div>

        <br>

        <div class="row">

            <div class="col-sm-3">
                <div class="form-group">
                    <label class="col-sm-1 control-label">Aprobador</label>
                    <input type="text" class="form-control form-control-sm" id="aprobador" name="aprobador" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['njefe'])) {echo $row2['njefe'];} ?>" readonly>
                </div> 
            </div>

            <div class="col-sm-2">
                <div class="form-group">
                   <label class="col-sm-1 control-label">Tipo</label>
                   <input type="text" class="form-control form-control-sm" id="tipo" name="tipo" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['ntipo'])) {echo $row2['ntipo'];} ?>" readonly>
                </div> 
            </div>

            <div class="col-sm-2">
                <div class="form-group">
                   <label class="col-sm-1 control-label">Regional</label>
                   <input type="text" class="form-control form-control-sm" id="regional" name="regional" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['regional'])) {echo $row2['regional'];} ?>" readonly>
                </div> 
            </div>

            <div class="col-sm-4">
                <div class="form-group">
                   <label class="col-sm-1 control-label">Correo</label>
                   <input type="text" class="form-control form-control-sm" id="correo" name="correo" class="form-control" value="<?php if (isset($row2['correo'])) {echo $row2['correo'];} ?>" readonly>
                </div> 
            </div>

        </div>

        <br>
        <div class="row">

            <div class="col-sm-2">
                <div class="form-group">
                   <label class="col-sm-1 control-label">Ingreso</label>
                   <input type="text" class="form-control form-control-sm" id="ingreso" name="ingreso" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['fingreso'])) {echo $row2['fingreso'];} ?>" readonly>
                </div> 
            </div>


            <div class="col-sm-3">
                <div class="form-check">
                   <label class="col-sm-1 control-label">Menu</label>
                   <input type="text" class="form-control form-control-sm" id="menu" name="menu" style="text-transform:capitalize;" class="form-control" value="<?php if (isset($row2['opmenu'])) {echo $row2['opmenu'];} ?>" readonly>
                </div> 
            </div>
        </div>

        <br>
        <div class="row">


            <div class="col-sm-3">
                <div class="form-check">
                  <label class="form-check-label" for="flexCheckDefault">
                    Usuario administrador efr?
                  </label>
                  <input class="form-check-input" type="checkbox" <?php if ($row2['clave'] == 1) { ?> checked <?php }?> value="1" id="admin" name="admin" readonly>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="form-check">
                  <label class="form-check-label" for="flexCheckDefault">
                    Usuario aprobador?
                  </label>
                  <input class="form-check-input" type="checkbox" <?php if ($row2['aprobadorefr'] == 2) { ?> checked <?php }?> value="1" id="aprob" name="aprob" readonly>
                </div>
            </div>

        </div>


        <br>

    
        <div class="row justify-content-center">
            <div class="col-auto">
                    <div class="form-group">

                    <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editarmodal"
                            data-bs-codigo=<?= $row2['codigo']; ?>>Editar</a>
                    </div>
            </div>
        </div>
   
    </div> 
</div>



 
  <script>
        //detectar la ventana modal
        let editarmodal = document.getElementById('editarmodal')

        editarmodal.addEventListener('shown.bs.modal',event => {
            //detecta boton presionado
            let button = event.relatedTarget
            let cod = button.getAttribute('data-bs-codigo')  

            let inputCodigo = editarmodal.querySelector('.modal-body #codigo')
            let inputCedula = editarmodal.querySelector('.modal-body #cedula')
            let inputNombres = editarmodal.querySelector('.modal-body #nombres')
            let inputDireccion = editarmodal.querySelector('.modal-body #direccion')
            let inputGerencia = editarmodal.querySelector('.modal-body #gerencia')
            let inputJefatura = editarmodal.querySelector('.modal-body #jefatura')
            let inputCoordinacion = editarmodal.querySelector('.modal-body #coordinacion')
            let inputCargo = editarmodal.querySelector('.modal-body #cargo')
            let inputAprobador = editarmodal.querySelector('.modal-body #aprobador')
            let inputEstado = editarmodal.querySelector('.modal-body #estado')
            let inputTipo = editarmodal.querySelector('.modal-body #tipo')
            let inputCiudad = editarmodal.querySelector('.modal-body #ciudad')
            let inputIngreso = editarmodal.querySelector('.modal-body #ingreso')
            let inputCorreo = editarmodal.querySelector('.modal-body #correo')
            let inputMenu = editarmodal.querySelector('.modal-body #menu')
            let inputPassword = editarmodal.querySelector('.modal-body #password')
            let inputAdmin = editarmodal.querySelector('.modal-body #admin')
            let inputAprob = editarmodal.querySelector('.modal-body #aprob')
            
           


            let url = "consedicargo.php"
            let formData = new FormData()
            formData.append('codigo',cod)


            fetch(url,{
                method: "POST",
                body: formData
            }).then (response => response.json())
            .then(data => {
                inputCodigo.value = data.codigo;
                inputCedula.value = data.cedula;
                inputNombres.value = data.nombres;
                inputDireccion.value = data.iddir;
                inputGerencia.value = data.idger;
                inputJefatura.value = data.idjef;
                inputCoordinacion.value = data.idcor;
                inputCargo.value = data.idcar;
                inputAprobador.value = data.jefe;
                inputEstado.value = data.estado;
                inputTipo.value = data.tipo;
                inputCiudad.value = data.idc;
                inputIngreso.value = data.fingreso;
                inputCorreo.value = data.correo;
                inputMenu.value = data.menu;
                inputAdmin.value = data.clave;
                inputAprob.value = data.njefe;
                inputPassword.value = data.contrasena;

            }).catch(err => console.log(err))
        })
  </script>
  
  <script src="assets/js/bootstrap.bundle.min.js"></script>
 <!-- https://www.youtube.com/watch?v=ghbWKVlJ3X8   -->

</body>
</html>
