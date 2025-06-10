<?php
  
date_default_timezone_set("America/Lima");
session_start();
error_reporting(0);

 include("conecta.php");
 include("crudconvoca.php");

 $resultsic -> data_seek(0);
 $resultac -> data_seek(0);
 

 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];


 if (!isset($rol)) {
 header("Location: login.php");
 }




    $result1 = $conexion -> query ("SELECT idcb, c.idb, b.beneficio,j.descripcion cargo, c.descripcion,fecha,
                                           CASE WHEN c.estado = 1 THEN 'Activo'
                                                WHEN c.estado = 0 THEN 'Inactivo' 
                                                WHEN c.estado = 2 THEN 'Cerrada' END as nestado
                                      FROM combos c
                                     INNER JOIN beneficios b ON c.idb = b.idb
                                     INNER JOIN jeranquia j ON c.detalle = j.idj
                                     WHERE c.idb = 33");


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Somos EFR</title>
    <link rel="icon" type="image/png" href="assets/img/logoefr.png">

    <!-- Estilos de DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>



<style>
  .table tbody tr {
    font-size: 85%;
    width: 85px;
  }
</style>
<style>
        /* Estilo CSS para el botón */
        .beditar {
            width: 50px; /* Ajusta el valor según tus necesidades */
            padding: 10px; /* Ajusta el valor según tus necesidades */
        }
    </style>


</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
    <?php   include('nav.php');  ?>
  </nav>

    

<div class="container">
	<div class="content">
			<h2>Gestión convocatorias</h2>
			<hr />

            <div class="row justify-content-end">
                <div class="col-auto">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                  Nuevo Registro
                </button>
            </div>


        <div class="row">

            <table id="Tabla" class="table table-sm table-striped table-hover mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Item</th>
                        <th>Convocatoria</th>
                        <th>Descripcion</th>
                        <th>Fecha fin</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row1 = $result1 -> fetch_assoc()) {  $i = $i + 1;?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row1['cargo']; ?></td>
                        <td><a href="<?php echo $row1['descripcion']; ?>" target="_blank" rel="noopener noreferrer">Ver Adjunto</a></td>
                        <td><?php echo $row1['fecha']; ?></td>
                        <td><?php echo $row1['nestado']; ?></td>
                        <td>
                        <a href="" class="btn btn-sm btn-primary" id="beditar" data-bs-toggle="modal" data-bs-target="#editarmodal"
                            data-bs-codigo=<?= $row1['idcb']; ?> style="font-size: 12px;">Editar</a>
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
            let inputBeneficio = editarmodal.querySelector('.modal-body #benef')
            let inputDetalle = editarmodal.querySelector('.modal-body #detalle')
            let inputEstado = editarmodal.querySelector('.modal-body #estado')
            let inputFecha = editarmodal.querySelector('.modal-body #fechafin')
            let inputAnalista = editarmodal.querySelector('.modal-body #analista1')
            let inputAnalistac = editarmodal.querySelector('.modal-body #analistac1')

            let url = "consulconv.php"
            let formData = new FormData()
            formData.append('codigo',cod)

            fetch(url,{
                method: "POST",
                body: formData
            }).then (response => response.json())
            .then(data => {
                inputCodigo.value = data.idcb;
                inputBeneficio.value = data.beneficio;
                inputDetalle.value = data.detalle;
                inputEstado.value = data.estado;
                inputFecha.value = data.fecha; 
                inputAnalista.value = data.analista;
                inputAnalistac.value = data.analistac;
            }).catch(err => console.log(err))
        })
  </script>
  
  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <script>
    $(document).ready(function () {
        $('#Tabla').DataTable();
    });
  </script>



</body>
</html>
