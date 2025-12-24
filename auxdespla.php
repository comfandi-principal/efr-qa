<?php
  
date_default_timezone_set("America/Lima");
session_start();
error_reporting(0);

 include("conecta.php");

 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];


 if (!isset($rol)) {
 header("Location: login.php");
 }




    $result1 = $conexion -> query ("SELECT s.ids,s.codigo,c.nombres,c.cedula,d.cenco,d.origen,d.destino,
                                           CASE WHEN d.tipov = 1 THEN 'Moto' WHEN d.tipov = 2 THEN 'Automovil' END as vehiculo, 
                                           CASE WHEN d.tiporuta = 1 THEN 'Ida y vuelta' WHEN d.tiporuta = 0 THEN 'Solo ida' END AS ruta, 
                                           d.distancia,s.observacion, d.valor, s.fecha,d.estado
                                      FROM solicitud s
                                     INNER JOIN desplazamiento d ON s.ids = d.ids
                                     INNER JOIN colaboradores c ON s.codigo = c.codigo
                                     WHERE beneficio = 34
                                       AND d.estado = 0
                                       AND s.estado = 'A'");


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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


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
			<h2>Gestión desplazamiento</h2>
			<hr />

        <div class="row">

            <table id="Tabla" class="table table-sm table-striped table-hover mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Item</th>
                        <th>Código</th>
                        <th>Nombres</th>
                        <th>Cédula</th>
                        <th>Cenco</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Vehiculo</th>
                        <th>Ruta</th>
                        <th>Distancia/Km</th>
                        <th>Valor</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i = 0; while ($row1 = $result1 -> fetch_assoc()) { $i++; ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row1['codigo']; ?></td>
                    <td><?php echo $row1['nombres']; ?></td>
                    <td><?php echo $row1['cedula']; ?></td>
                    <td><?php echo $row1['cenco']; ?></td>
                    <td><?php echo $row1['origen']; ?></td>
                    <td><?php echo $row1['destino']; ?></td>
                    <td class="text-center"><?php echo $row1['vehiculo']; ?></td>
                    <td class="text-center"><?php echo $row1['ruta']; ?></td>
                    <td class="text-center"><?php echo number_format($row1['distancia'], 0, '', '.'); ?></td>
                    <td class="text-end"><?php echo number_format($row1['valor'], 0, '', '.'); ?></td>
                    <td><?php echo $row1['fecha']; ?></td>
                    <td>
                        <div class="row">
							              <div class="col-xs-2">
  							                <form action="veregistroefr.php" method="POST" target="_blank">
                                  <div class="form-group">
                                      <input type="hidden" name="sol" value="<?php echo $row1['ids']; ?>">
														          <input type="hidden" name="cedula" value="<?php echo $row1['codigo']; ?>">
                                      <button type="submit" class="btn btn-link btn-xs" title="Ver solicitud"><i class="bi bi-eye"></i></button>
                                  </div>
                                </form>
												    </div>
												    <div class="col-xs-2">
                                 <div class="form-group">
                                     <?php if($row1['estado'] == '0'){ ?>
                                     <button type="button" class="btn btn-link btn-xs" 
                                        onclick="modal1(this)" 
                                        id="<?php echo $row1['ids']; ?>" 
                                        data-cedula="<?php echo $row1['cedula']; ?>" 
                                        data-nombre="<?php echo htmlspecialchars($row1['nombres'], ENT_QUOTES); ?>" 
                                        data-origen="<?php echo htmlspecialchars($row1['origen'], ENT_QUOTES); ?>"
                                        data-destino="<?php echo htmlspecialchars($row1['destino'], ENT_QUOTES); ?>"
                                        title="Aprobar">
                                        <i class="bi bi-check2"></i>
                                     </button>
                                     <?php } ?>
                                  </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php } ?>

                </tbody>
            </table>


        </div>


<!-- The Modal Aprobar -->
<div class="modal fade" id="myModal1" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Registrar observación de aprobación</h5>
        <button type="button" class="btn-close" aria-label="Close" onclick="cerrarmodal1()"></button>
      </div>

      <form action="aprobaraux.php" method="POST">
        <div class="modal-body">
          <div class="mb-2">
             <input type="hidden" id="nombre_modal" name='nombre'>
            <input type="hidden" id="cedula_modal" name="cedula">
            <input type="hidden" id="origen_modal" name="origen">
            <input type="hidden" id="destino_modal" name="destino">
          </div>

          <label for="estado">Estado</label>
          <select name="estado" id="estado" class="form-control">
            <option value="1">Aprobado</option>
            <option value="2">Rechazado</option>
          </select> 
          <br> 
          <label for="motivo">Observación</label>
          <textarea name="motivo" id="motivo" class="form-control" rows="5" required></textarea>
          <input type="hidden" id="ids" name="ids">
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-danger" onclick="cerrarmodal1()">Salir</button>
        </div>
      </form>

    </div>
  </div>
</div>



	<!--  Fin modal Aprobar -->
 

  <script>
function modal1(btn) {
  var modal = new bootstrap.Modal(document.getElementById('myModal1'));

  // Obtener datos del botón
  var ids = btn.id;
  var cedula = btn.getAttribute('data-cedula');
  var nombre = btn.getAttribute('data-nombre');
  var origen = btn.getAttribute('data-origen');
  var destino = btn.getAttribute('data-destino');

  // Asignar datos en el modal
  document.getElementById('ids').value = ids;
  document.getElementById('nombre_modal').value = nombre;
  document.getElementById('cedula_modal').value = cedula;
  document.getElementById('origen_modal').value = cedula;
  document.getElementById('destino_modal').value = cedula;

  modal.show();
}

function cerrarmodal1() {
  var modalElement = document.getElementById('myModal1');
  var modalInstance = bootstrap.Modal.getInstance(modalElement);
  if (modalInstance) {
    modalInstance.hide();
  }
}
</script>


  
  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <script>
    $(document).ready(function () {
        $('#Tabla').DataTable();
    });
  </script>



</body>
</html>
