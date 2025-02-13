<?php
  
date_default_timezone_set("America/Lima");
session_start();
error_reporting(0);

 include("conecta.php");
 include("crudcargo.php");
 //include("crearusuario.php");

 /*$resultdir -> data_seek(0);
 $resultger -> data_seek(0);
 $resultjef -> data_seek(0);
 $resultcor -> data_seek(0);
 $resultcg -> data_seek(0);
 $resultjf -> data_seek(0);*/
 

 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];


 if (!isset($rol)) {
 header("Location: login.php");
 }


     if (isset($_GET['tipo']))
     {

        if($_GET['tipo'] > 0)
         {
             $tipo = $_GET['tipo'];

                $result2 = $conexion ->query("SELECT j.idj,j.descripcion,j.referencia,j1.descripcion AS nref,j.tipo
                                                FROM jeranquia j
                                                LEFT JOIN jeranquia j1 ON j.referencia = j1.idj
                                               WHERE j.tipo = $tipo");

         }
    }
    else
    {

        $ref = $_GET['ref'];


        $result2 = $conexion ->query("SELECT j.idj,j.descripcion,j.referencia,j1.descripcion AS nref,j.tipo
                                        FROM jeranquia j
                                        LEFT JOIN jeranquia j1 ON j.referencia = j1.idj
                                    WHERE j.referencia = $ref");
    }
    


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Somos EFR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/logoefr.png">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
          $("#coordinacion").on('change', function () {
              $("#coordinacion option:selected").each(function () {
                  idj=$(this).val();
                  $.post("aprobador.php", { idj: idj }, function(data){
                      $("#cargos").html(data);
                  });
              });
         });
      });
      </script>


</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
    <?php   include('nav.php');  ?>
</nav>

    

<div class="container">
	<div class="content">
			<h2>Gestión de cargos efr</h2>
			<hr />

            <div class="row justify-content-end">
                <div class="col-auto">
                    <a href="creacargo.php" class="btn btn-primary btn-sm" target="_blank">Nuevo Registro</a>
                </div>
            </div>

        <form class="form-inline" method="GET">

            <div class="row justify-content-center">
                <div class="col-sm-2 col-sm-offset-1">
                    <div class="form-group">
                        <select class="form-control" name="tipo" id="tipo">
                          <option value="">Seleccione opción</option>
                          <option value="1">Dirección</option>
                          <option value="2">Gerencia</option>
                          <option value="3">Jefatura</option>
                          <option value="4">Coordinación</option>
                          <option value="5">Colaborador</option>
                        </select>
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

            <table class="table table-sm table-striped table-hover mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Id</th>
                        <th>Descripción</th>
                        <th>Referncia</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row2 = $result2 -> fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <a href="editarcargo.php?ref=<?= $row2['idj']; ?>"><?= $row2['idj']; ?></a>
                        </td>
                        <td><?= $row2['descripcion']; ?></td>
                        <td><?= $row2['nref']; ?></td>
                        <td>
                        <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editarmodal"
                            data-bs-codigo=<?= $row2['idj']; ?>>Editar</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>


        </div>



 
  <script>
        //detectar la ventana modal
        let editarmodal = document.getElementById('editarmodal')

        editarmodal.addEventListener('shown.bs.modal',event => {
            //detecta boton presionado
            let button = event.relatedTarget
            let cod = button.getAttribute('data-bs-codigo') 
            let inputCodigo = editarmodal.querySelector('.modal-body #codigo')
            let inputDescripcion = editarmodal.querySelector('.modal-body #descripcion')
            let inputReferencia = editarmodal.querySelector('.modal-body #referencia')
            let inputNreferencia= editarmodal.querySelector('.modal-body #nreferencia')
            let inputTipo = editarmodal.querySelector('.modal-body #tipo')

            let url = "consulcargo.php"
            let formData = new FormData()
            formData.append('codigo',cod)

            fetch(url,{
                method: "POST",
                body: formData
            }).then (response => response.json())
            .then(data => {
                inputCodigo.value = data.idj;
                inputDescripcion.value = data.descripcion;
                inputReferencia.value = data.referencia;
                inputNreferencia.value = data.nref;
                inputTipo.value = data.tipo;

            }).catch(err => console.log(err))
        })
  </script>
  
  <script src="assets/js/bootstrap.bundle.min.js"></script>


</body>
</html>
