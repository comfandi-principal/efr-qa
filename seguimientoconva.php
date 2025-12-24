<?php
  
date_default_timezone_set("America/Lima");
session_start();
error_reporting(0);

 include("conecta.php");
 include("crudsegconvoaux.php");
  
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];
 $cod = $_SESSION['cod'];


 if (!isset($cli)) {
	header("Location: login.php");
 }


     $result = $conexion ->query("SELECT s.ids, j.descripcion as convocatoria,s.codigo,c.nombres,substring(fechasolicitud,1,10) as fechasol,fechaaprob,
                                         c1.nombres aprobador,evidencia,s.observacion1,
                                         CASE when s.estado = 'P' then 'Pendiente'
                                              when s.estado = 'T' then 'Pendiente2'
                                              when s.estado = 'C' then 'Proceso'
                                              when s.estado = 'A' then 'Aprobado'
                                              when s.estado = 'R' then 'Rechazado' end nestado, s.estado,
                                         evidencia1,s.escolaridad,cb.req,cv.resfinal,
                                         CASE when cv.retroalimentacion = '1' then 'Si' else '' END retro,fecharetro,s.escolaridad,cv.resfinal,cv.link
                                    FROM solicitud s 
                                   INNER JOIN jeranquia j ON s.escolaridad = j.idj
                                   INNER JOIN colaboradores c ON s.codigo = c.codigo
                                   INNER JOIN colaboradores c1 ON s.aprobador = c1.cedula
                                    LEFT JOIN convocatorias cv ON s.ids = cv.ids
                                    LEFT JOIN combos cb ON s.escolaridad = cb.detalle 
                                       WHERE s.beneficio = 33
                                         AND cb.estado < 2
                                         AND s.estado IN ('T') 
                                       ORDER BY j.descripcion,c.nombres,s.estado DESC");	

                                   
                                  
                                        
	         
 ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Somos EFR</title>
    <link rel="apple-touch-icon" sizes="76x76" href="assets/img/logoefr.png">
	<link rel="icon" type="image/png" href="assets/img/logoefr.png">

    <!-- Estilos de DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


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

        .borderless-input {
            border: none;
            outline: none; /* Para eliminar el borde al hacer clic */
            box-shadow: none; /* Para asegurarse de que no haya sombra */
        }

        .centered-input {
                          text-align: center;
         }


  </style>


</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
  <?php  include('nav.php');  ?>
</nav>
   

<div class="container">
	<div class="content">
			<h2>Gestión convocatorias</h2>
			<hr />



        <div class="row">

            <table id="Tabla" class="table table-sm table-striped table-hover mt-4">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center">Nro</th>
                        <th class="text-center">Requerimiento</th>
                        <th class="text-center">Convocatoria</th>
                        <th class="text-center">Colaborador</th>
						            <th class="text-center">Fec solicitud</th>
                        <th class="text-center">Fechaaprob</th>
                        <th class="text-center">Aprobador</th>
                        <th class="text-center">Soportes</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php   while($row = $result->fetch_assoc()){
                    $i = $i + 1;
                    $ids = $row['ids'];
                    $link = trim($row['link']);
	              ?>
	              <tr>
                    <td class="text-center" style="font-size:75%;"><?php echo $i; ?></td>
                    <td class="text-left" style="font-size:80%;"><?php echo $row['req'] ?></td>
                    <td class="text-left" style="font-size:80%;"><?php echo $row['convocatoria']; ?></td>
	                  <td><?php echo ucwords(strtolower($row['nombres'])); ?></td>
	                  <td><?php echo $row['fechasol']; ?></td>
                    <td><?php echo $row['fechaaprob']; ?></td>
                    <td><?php echo $row['aprobador']; ?></td>
	                  <td><a href="<?php echo $row['evidencia']; ?>" target="_blank" rel="noopener noreferrer">Adjuntos</a></td>
                    <td><?php switch ($row['estado']) {
                                case 'P':
                                    echo '<div class="text-secondary">' . $row['nestado'] . '</div>';
                                    break;
                                case 'T':
                                    echo '<div class="text-secondary">' . $row['nestado'] . '</div>';
                                    break;
                                case 'C':
                                    echo '<div class="text-warning">' . $row['nestado'] . '</div>';
                                    break;
                                case 'A':
                                    echo '<div class="text-success">' . $row['nestado'] . '</div>';
                                    break;
                                case 'R':
                                    echo '<div class="text-danger">' . $row['nestado'] . '</div>';
                                    break;
    
                                default:
                                    echo $row['nestado'];
                                    break;
                              }
                    ?>
                    </td>
                    <td>
                            <button href="" class="btn btn-sm btn-primary" id="aprobar" data-bs-toggle="modal" data-bs-target="#aprobarmodal"
                            data-bs-codigo=<?= $ids; ?>  data-bs-tipo =<?= 'C'; ?> style="font-size: 12px;"><i class="bi bi-check2-all"></i>
                            </button>
                            <button href="" class="btn btn-sm btn-danger" id="aprobar" data-bs-toggle="modal" data-bs-target="#aprobarmodal"
                            data-bs-codigo=<?= $ids; ?>  data-bs-tipo =<?= 'R'; ?> style="font-size: 12px;"><i class="bi bi-x-lg"></i>
                            </button>
	                </td>
	              </tr>
	                <?php } ?>
                </tbody>
            </table>


        </div>


    <script>

        let aprobarmodal = document.getElementById('aprobarmodal')

        aprobarmodal.addEventListener('shown.bs.modal',event => {
            //detecta boton presionado
            let button = event.relatedTarget
            let cod = button.getAttribute('data-bs-codigo')  
            let tip = button.getAttribute('data-bs-tipo')  
            let inputCodigo = aprobarmodal.querySelector('.modal-body #codigo')
            let inputTipo = aprobarmodal.querySelector('.modal-body #tipo')
            inputCodigo.value = cod;
            inputTipo.value = tip;
        })
    </script>
 
        
  
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/jquery.validate.min.js"></script>
  <script src="assets/js/formatonum.js" type="text/javascript"></script>

  <script>
    $(document).ready(function () {
        $('#Tabla').DataTable();
    });
  </script>

  <script>
     // contar caracteres de observaciones
     function actualizarContador() {
        var texto = document.getElementById("tprevio").value;
        var longitudMaxima = 200; 
        var caracteresRestantes = longitudMaxima - texto.length;
  
        if (caracteresRestantes < 0) {
          document.getElementById("contador").style.color = "red";
        } else {
          document.getElementById("contador").style.color = "black";
        }
  
        document.getElementById("contador").textContent = caracteresRestantes;
      }
  </script>




</body>
</html>
