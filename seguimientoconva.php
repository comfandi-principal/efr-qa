<?php
  
date_default_timezone_set("America/Lima");
session_start();
error_reporting(0);

 include("conecta.php");
 include("crudsegconvoca.php");
 

 include("conecta.php");
 
 $cli = $_SESSION['cli'];
 $rol = $_SESSION['rol'];
 $cod = $_SESSION['cod'];


 if (!isset($cli)) {
	header("Location: login.php");
 }

    $result = $conexion ->query("SELECT s.ids,j.descripcion as convocatoria,s.codigo,c.nombres,substring(s.fechasolicitud,1,10) as fechasol,
                                        s.fechaaprob,c1.nombres as aprobador,s.evidencia,s.observacion1,
                                        CASE when s.estado = 'P' then 'Pendiente'
                                             when s.estado = 'T' then 'Pendiente2'
                                             when s.estado = 'C' then 'Proceso'
                                             when s.estado = 'A' then 'Aprobado'
                                             when s.estado = 'R' then 'Rechazado' end nestado, s.estado,
                                        evidencia1,s.escolaridad,c.cedula
                                   FROM solicitud s
                                  INNER JOIN jeranquia j ON s.escolaridad = j.idj
                                  INNER JOIN colaboradores c ON s.codigo = c.codigo
                                  INNER JOIN colaboradores c1 ON s.aprobador = c1.cedula
                                  WHERE s.beneficio = 33
                                    AND s.estado = 'T'
                                  ORDER BY j.descripcion,c.nombres DESC");			
	         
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
                        <th class="text-center">Convocatoria</th>
                        <th class="text-center">Código</th>
                        <th class="text-center">Nombre</th>
						<th class="text-center">Fec solicitud</th>
                        <th class="text-center">Fechaaprob</th>
                        <th class="text-center">Aprobador</th>
						<th class="text-center">Observación</th>
						<th class="text-center">Soportes</th>
                        <th class="text-center">Estado</th>
						<th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php   while($row = $result->fetch_assoc()){
	                $records[] = $row;
                  $i = $i + 1;

                  $cedula = $row['cedula'];
                  $codigo = $row['codigo'];
                  $beneficio = $row['beneficio'];
                  $codb = $row['codb'];
                  $ids = $row['ids'];
                  $est = $row['estado'];
                  $conv = $row['escolaridad'];
                  $req = $row['req'];
                  $rf = $row['resfinal'];
	              ?>
	              <tr>
                    <td class="text-center" style="font-size:75%;"><?php echo $i; ?></td>
                    <td class="text-left"><?php echo $row['convocatoria']; ?></td>
                    <td class="text-left"><?php echo $row['codigo']; ?></td>
	                <td><?php echo $row['nombres']; ?></td>
	                <td><?php echo $row['fechasol']; ?></td>
                    <td><?php echo $row['fechaaprob']; ?></td>
                    <td><?php echo $row['aprobador']; ?></td>
	                <td style="font-size:75%;"><?php echo $row['observacion1']; ?></td>
	                <td><a href="<?php echo $row['evidencia']; ?>" target="_blank" rel="noopener noreferrer">Adjuntos</a></td>
					<td><?php echo $row['nestado']; ?></td>
                    <td>
                        <?php if ($est == 'T') {?>
                            <button class="btn btn-sm btn-primary" id="aprobar" data-bs-toggle="modal" data-bs-target="#apobarmodal"
                                data-bs-codigo=<?= $ids; ?> style="font-size: 12px;"><i class="bi bi-check"></i>
                            </button>
                            <button href="" class="btn btn-sm btn-danger" id="rechzar" data-bs-toggle="modal" data-bs-target="#rechazamodal"
                                data-bs-codigo=<?= $ids; ?> style="font-size: 12px;"><i class="bi bi-x"></i>
                            </button>
                            <?php } ?>
	                  </td>
	                </tr>
	                <?php } ?>
                </tbody>
            </table>


        </div>



 
    <script>

        let aprobarmodal = document.getElementById('apobarmodal')

        aprobarmodal.addEventListener('shown.bs.modal',event => {
            //detecta boton presionado
            let button = event.relatedTarget
            let cod = button.getAttribute('data-bs-codigo')  
            let inputCodigo = aprobarmodal.querySelector('.modal-body #codigo')
            inputCodigo.value = cod;
        })
    </script>

    <script>

        let rechazamodal = document.getElementById('rechazamodal')

        rechazamodal.addEventListener('shown.bs.modal',event => {
            //detecta boton presionado
            let button = event.relatedTarget
            let cod = button.getAttribute('data-bs-codigo')  
            let inputCodigo = rechazamodal.querySelector('.modal-body #codigo')
            inputCodigo.value = cod;
        })
    </script>

    <script>

      let completamodal = document.getElementById('completamodal')

      completamodal.addEventListener('shown.bs.modal',event => {
          //detecta boton presionado
          let button = event.relatedTarget
          let cod = button.getAttribute('data-bs-codigo')  
          let conv = button.getAttribute('data-bs-conv')  
          let tipo = 0
          let inputCodigo = completamodal.querySelector('.modal-body #codigo')
          let inputNombre = completamodal.querySelector('.modal-body #nombre')
          let inputCargo = completamodal.querySelector('.modal-body #cargo')
          let inputConv = completamodal.querySelector('.modal-body #ids')
           

          let url = "candidato.php"
            let formData = new FormData();
            formData.append('codigo',cod);
            formData.append('e',tipo);
            
            fetch(url,{
                method: "POST",
                body: formData
            }).then (response => response.json())
            .then(data => {
                inputCodigo.value = data.codigo;
                inputNombre.value = data.nombres;
                inputCargo.value = data.ncargo;
                inputConv.value = conv;
            }).catch(err => console.log(err))

      })
    </script>

    <script>

      let ecompletamodal = document.getElementById('ecompletamodal')

      ecompletamodal.addEventListener('shown.bs.modal',event => {
          //detecta boton presionado
          let button = event.relatedTarget
          let cod = button.getAttribute('data-bs-codigo1')  
          let tipo = button.getAttribute('data-bs-tipo')  
          let inputids1 = ecompletamodal.querySelector('.modal-body #ids1')
          let inputCodigo = ecompletamodal.querySelector('.modal-body #codigo1')
          let inputNombre = ecompletamodal.querySelector('.modal-body #nombre1')
          let inputCargo = ecompletamodal.querySelector('.modal-body #cargo1')
          let inputPlazact = ecompletamodal.querySelector('.modal-body #plazact1')
          let inputSalarioact = ecompletamodal.querySelector('.modal-body #salarioact1')
          let inputtipocont = ecompletamodal.querySelector('.modal-body #tipocont1')
          let inputjornadact = ecompletamodal.querySelector('.modal-body #jornadact1')
          let inputreq = ecompletamodal.querySelector('.modal-body #req1')
          let inputcargon = ecompletamodal.querySelector('.modal-body #cargon1')
          let inputsalarion = ecompletamodal.querySelector('.modal-body #salarion1')
          let inputjornada = ecompletamodal.querySelector('.modal-body #jornada1')
          let inputtplaza = ecompletamodal.querySelector('.modal-body #tplaza1')
          let inputmotivo = ecompletamodal.querySelector('.modal-body #motivo1')
          let inputestado = ecompletamodal.querySelector('.modal-body #estado')
          let inputtprevio = ecompletamodal.querySelector('.modal-body #tprevio1')
          let inputconcepto = ecompletamodal.querySelector('.modal-body #concepto1')
          let inputteletra = ecompletamodal.querySelector('.modal-body #teletra1')
                     

          let url = "candidato.php"
            let formData = new FormData();
            formData.append('codigo',cod);
            formData.append('e',tipo);
            
            
            fetch(url,{
                method: "POST",
                body: formData
            }).then (response => response.json())
            .then(data => {
                inputids1.value = data.ids;
                inputCodigo.value = data.codigo;
                inputNombre.value = data.nombres;
                inputCargo.value = data.ncargo;
                inputPlazact.value = data.plazact;
                inputSalarioact.value = data.salarioact;
                inputtipocont.value = data.tipocont;
                inputjornadact.value = data.jornadact;
                inputreq.value = data.req;
                inputcargon.value = data.ncargon;
                inputsalarion.value = data.salarion;
                inputjornada.value = data.jornada;
                inputtplaza.value = data.tplaza;
                inputmotivo.value = data.motivo;
                inputestado.value = data.estado
                inputtprevio.value = data.tprevio;
                inputconcepto.value = data.concepto;
                inputteletra.checked = data.teletrabajo === '1';
            }).catch(err => console.log(err))

      })
    </script>

    <script>

        let finalizarmodal = document.getElementById('finalizarmodal')

        finalizarmodal.addEventListener('shown.bs.modal',event => {
            //detecta boton presionado
            let button = event.relatedTarget
            let cod = button.getAttribute('data-bs-codigof')  
            let sol = button.getAttribute('data-bs-sol') 
            let tipo = 1
            let inputCodigo = finalizarmodal.querySelector('.modal-body #codigocol')
            let inputNombre = finalizarmodal.querySelector('.modal-body #nombrecol')
            let inputIds = finalizarmodal.querySelector('.modal-body #ids')
            let inputCc = finalizarmodal.querySelector('.modal-body #cedula')
            let inputCorreo = finalizarmodal.querySelector('.modal-body #correo')
            let inputCargon = finalizarmodal.querySelector('.modal-body #ncargon')
            let inputAc = finalizarmodal.querySelector('.modal-body #ac')

          let url = "candidato.php"
            let formData = new FormData();
            formData.append('codigo',sol);
            formData.append('e',tipo);
                        
            fetch(url,{
                method: "POST",
                body: formData
            }).then (response => response.json())
            .then(data => {
                inputAc.value = data.analistac;
                inputCodigo.value = data.codigo;
                inputNombre.value = data.nombres;
                inputIds.value = sol;
                inputCc.value = data.cedula;
                inputCorreo.value = data.correo;
                inputCargon.value = data.ncargon;
                
            }).catch(err => console.log(err))

      })

    </script>

    <script>

    let verfinalizarmodal = document.getElementById('verfinalizarmodal')

    verfinalizarmodal.addEventListener('shown.bs.modal',event => {
        //detecta boton presionado
        let button = event.relatedTarget
        let cod = button.getAttribute('data-bs-codigovf')  
        let sol = button.getAttribute('data-bs-vsol') 
        let tipo = 1
        let inputCodigo = verfinalizarmodal.querySelector('.modal-body #vcodigocol')
        let inputNombre = verfinalizarmodal.querySelector('.modal-body #vnombrecol')
        let inputIds = verfinalizarmodal.querySelector('.modal-body #vids')
        let inputCc = verfinalizarmodal.querySelector('.modal-body #vcedula')
        let inputCorreo = verfinalizarmodal.querySelector('.modal-body #vcorreo')
        let inputCargon = verfinalizarmodal.querySelector('.modal-body #vncargon')
        let inputVresfinal = verfinalizarmodal.querySelector('.modal-body #vresfinal')
        let inputVresultado = verfinalizarmodal.querySelector('.modal-body #vresultado')
        let inputVlink = verfinalizarmodal.querySelector('.modal-body #vlink')
        let inputRetro = verfinalizarmodal.querySelector('.modal-body #retro')

    let url = "candidato.php"
        let formData = new FormData();
        formData.append('codigo',sol);
        formData.append('e',tipo);

                    
        fetch(url,{
            method: "POST",
            body: formData
        }).then (response => response.json())
        .then(data => {
            inputCodigo.value = data.codigo;
            inputNombre.value = data.nombres;
            inputIds.value = sol;
            inputCc.value = data.cedula;
            inputCorreo.value = data.correo;
            inputCargon.value = data.ncargon;
            inputVresfinal.value = data.resfinal;
            inputVresultado.value = data.nestado;
            inputVlink.href = data.link
            inputVlink.textContent = "Ver carpeta";
            inputRetro.checked = data.retroalimentacion === '1';
            

        }).catch(err => console.log(err))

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
