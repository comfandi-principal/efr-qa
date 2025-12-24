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


     $result = $conexion ->query("SELECT  
    s.ids,
    j.descripcion AS convocatoria,
    s.codigo,
    c.nombres,
    SUBSTRING(s.fechasolicitud, 1, 10) AS fechasol,
    s.fechaaprob,
    c1.nombres AS aprobador,
    s.evidencia,
    s.observacion1,
    CASE 
        WHEN s.estado = 'P' THEN 'Pendiente'
        WHEN s.estado = 'T' THEN 'Pendiente2'
        WHEN s.estado = 'C' THEN 'Proceso'
        WHEN s.estado = 'A' THEN 'Aprobado'
        WHEN s.estado = 'R' THEN 'Rechazado'
    END AS nestado,
    s.estado,
    s.evidencia1,
    s.escolaridad,
    cv.cargo as cargoact,
    CASE 
        WHEN cv.retroalimentacion = '1' THEN 'Si'
        ELSE ''
    END AS retro,
    cv.fecharetro,
    cv.resfinal,
    cv.link
FROM solicitud s
INNER JOIN jeranquia j 
    ON s.escolaridad = j.idj
INNER JOIN colaboradores c 
    ON s.codigo = c.codigo
INNER JOIN colaboradores c1 
    ON s.aprobador = c1.cedula
LEFT JOIN convocatorias cv 
    ON s.ids = cv.ids
LEFT JOIN combos cb 
    ON s.escolaridad = cb.detalle
WHERE s.beneficio = 33
  AND cb.estado < 2
  AND s.estado IN ('C','A','R')
  AND (cb.analista = $cod OR cb.analistac = $cli)
ORDER BY 
    j.descripcion,
    c.nombres,
    s.estado DESC");	

                                   
                                  
                                        
	         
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
			<h2>Revisión convocatorias</h2>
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
                        <th class="text-center">Informe Final</th>
                        <th class="text-center">Retroali</th>
                        <th class="text-center">Fecharetro</th>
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
                  $cargoact = $row['cargoact'];
                  $rf = $row['resfinal'];
                  $idc = $row['escolaridad'];
                  $cargo = $row['convocatoria']; 
                  $link = $row['link']; 

	              ?>
	              <tr>
                    <td class="text-center" style="font-size:75%;"><?php echo $i; ?></td>
                    <td class="text-left" style="font-size:80%;"><?php echo $cargo; ?></td>
                    <td class="text-left"><?php echo $row['codigo']; ?></td>
	                <td><?php echo ucwords(strtolower($row['nombres'])); ?></td>
	                <td><?php echo $row['fechasol']; ?></td>
                    <td><?php echo $row['fechaaprob']; ?></td>
                    <td><?php echo ucwords(strtolower($row['aprobador'])); ?>
	                <td><?php echo ucwords(strtolower($row['observacion1'])); ?></td>
	                <td><a href="<?php echo $row['evidencia']; ?>" target="_blank" rel="noopener noreferrer">Adjuntos</a></td>
	                <td>
					    <?php if ($row['estado'] == 'A' || $row['estado'] == 'R') { if ($row['evidencia1'] == '') {?>
					      <form method="POST" id="formulario" action="cargarinfo.php" enctype="multipart/form-data">
						    <input type="file" onchange="form.submit()" name="informe" id="informe" class="form-control form-control-sm"  multiple>
				            <input type="hidden" name="sol" value="<?php echo $row['ids']; ?>">
						  </form> 
						<?php }
						else{ ?> 
						    <a href="<?php echo $row['evidencia1']; ?>" target="_blank" rel="noopener noreferrer">Informe</a>
						    <?php }} ?>
					</td> 
                    <td><?php echo $row['retro']; ?></td>
                    <td><?php echo $row['fecharetro']; ?></td>
					<td class="text-center">
                        <?php
                            $estado = $row['nestado'];

                            switch ($estado) {
                                case 'Proceso':
                                    $color = 'primary';
                                    break;
                                case 'Rechazado':
                                    $color = 'danger';
                                    break;
                                case 'Aprobado':
                                    $color = 'success';
                                    break;
                                default:
                                    $color = 'secondary';
                                    break;
                            }
                          ?>

                        <span class="badge bg-<?php echo $color; ?>" style="font-size:0.9rem;">
                            <?php echo $estado; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($cargoact == '' && $est == 'C') { ?>
                                <button href="" class="btn btn-sm btn-success" id="completar" data-bs-toggle="modal" data-bs-target="#completamodal"
                                    data-bs-codigo=<?= $codigo; ?>  data-bs-conv=<?= $ids; ?> data-bs-idc=<?= $idc; ?> data-bs-cargo="<?= $cargo; ?>" 
                                    style="font-size: 12px;"><i class="bi bi-collection"></i>
                                </button>
                            <?php } else if ($cargoact > 0 && $est == 'C' || $est == 'A' || $est == 'R') { ?>
                                <button href="" class="btn btn-sm btn-secondary" id="ecompletar" data-bs-toggle="modal" data-bs-target="#ecompletamodal"
                                    data-bs-codigo1=<?= $ids; ?>  data-bs-tipo =<?= '1'; ?> style="font-size: 12px;"><i class="bi bi-collection"></i>
                                </button>
                            <?php } if ($rf == '' && $est == 'C' && $cargoact <> '') { ?>
                                        <button href="" class="btn btn-sm btn-info" id="finalizar" data-bs-toggle="modal" data-bs-target="#finalizarmodal"
                                            data-bs-codigof="<?= $codigo; ?>" data-bs-sol="<?= $ids; ?>" style="font-size: 12px;">
                                            <i class="bi bi-clipboard2-check"></i>
                                        </button>
                            <?php } elseif ($rf <> '' ) { ?>
                                        <button href="" class="btn btn-sm btn-secondary" id="verfinalizar" data-bs-toggle="modal" data-bs-target="#verfinalizarmodal"
                                            data-bs-vsol="<?= $ids; ?>" style="font-size: 12px;">
                                            <i class="bi bi-clipboard2-check"></i>
                                        </button>
                            <?php } ?>
	                  </td>
	                </tr>
	                <?php } ?>
                </tbody>
            </table>


        </div>



    <script>

      let completamodal = document.getElementById('completamodal')

      completamodal.addEventListener('shown.bs.modal',event => {
          //detecta boton presionado
          let button = event.relatedTarget
          let cod = button.getAttribute('data-bs-codigo')  
          let conv = button.getAttribute('data-bs-conv')  
          let idc = button.getAttribute('data-bs-idc')  
          let cargo = button.getAttribute('data-bs-cargo')  
          let tipo = 0
          let inputIds = completamodal.querySelector('.modal-body #ids')
          let inputCodcargoa = completamodal.querySelector('.modal-body #codcargoact')
          let inputCodigo = completamodal.querySelector('.modal-body #codigo')
          let inputNombre = completamodal.querySelector('.modal-body #nombre')
          let inputCargo = completamodal.querySelector('.modal-body #cargo')
          let inputReq = completamodal.querySelector('.modal-body #req')
          let inputCargon = completamodal.querySelector('.modal-body #cargon')
          let inputSalarion = completamodal.querySelector('.modal-body #salarion')
          let inputJornada = completamodal.querySelector('.modal-body #jornada')
          let inputTplaza = completamodal.querySelector('.modal-body #tplaza')
          let inputMotivo = completamodal.querySelector('.modal-body #motivo')
          let inputTeletrabajo = completamodal.querySelector('.modal-body #teletra')
          

          let url = "candidato.php"
            let formData = new FormData();
            formData.append('codigo',conv);
            formData.append('e',tipo);
            
            fetch(url,{
                method: "POST",
                body: formData
            }).then (response => response.json())
            .then(data => {
                inputIds.value = conv;
                inputCodigo.value = data.codigo;
                inputNombre.value = data.nombres;
                inputCodcargoa.value = data.cargo;
                inputCargo.value = data.ncargo;
                inputReq.value = data.req;
                inputCargon.value = data.cargon;
                inputSalarion.value = Number(data.salarion).toLocaleString('es-CO');
                inputJornada.value = data.jornada;
                inputTplaza.value = data.tplaza;
                inputMotivo.value = data.motivo
                inputTeletrabajo.checked=(data.teletrabajo==1);
            }).catch(err => console.log(err))

      })
    </script>

    
    <script>
  let ecompletamodal = document.getElementById('ecompletamodal');

  ecompletamodal.addEventListener('shown.bs.modal', event => {
    // Detecta el botón presionado
    let button = event.relatedTarget;
    let cod = button.getAttribute('data-bs-codigo1');
    let tipo = button.getAttribute('data-bs-tipo');

    // Referencias a los campos dentro del modal
    let inputids1 = ecompletamodal.querySelector('.modal-body #ids1');
    let inputCodigo = ecompletamodal.querySelector('.modal-body #codigo1');
    let inputNombre = ecompletamodal.querySelector('.modal-body #nombre1');
    let inputCargo = ecompletamodal.querySelector('.modal-body #cargo1');
    let inputPlazact = ecompletamodal.querySelector('.modal-body #plazact1');
    let inputSalarioact = ecompletamodal.querySelector('.modal-body #salarioact1');
    let inputtipocont = ecompletamodal.querySelector('.modal-body #tipocont1');
    let inputjornadact = ecompletamodal.querySelector('.modal-body #jornadact1');
    let inputreq = ecompletamodal.querySelector('.modal-body #req1');
    let inputcargon = ecompletamodal.querySelector('.modal-body #cargon1');
    let inputsalarion = ecompletamodal.querySelector('.modal-body #salarion1');
    let inputjornada = ecompletamodal.querySelector('.modal-body #jornada1');
    let inputtplaza = ecompletamodal.querySelector('.modal-body #tplaza1');
    let inputmotivo = ecompletamodal.querySelector('.modal-body #motivo1');
    let inputestado = ecompletamodal.querySelector('.modal-body #estado');
    let inputtprevio = ecompletamodal.querySelector('.modal-body #tprevio1');
    let inputconcepto = ecompletamodal.querySelector('.modal-body #concepto1');
    let inputteletra = ecompletamodal.querySelector('.modal-body #teletra1');
    let inputEstado = ecompletamodal.querySelector('.modal-body #estado1'); // 🔧 id corregido

    // Petición al servidor
    let url = "candidato.php";
    let formData = new FormData();
    formData.append('codigo', cod);
    formData.append('e', tipo);

    fetch(url, {
      method: "POST",
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        // Rellenar campos con la respuesta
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
        inputtprevio.value = data.tprevio;
        inputconcepto.value = data.concepto;
        inputteletra.checked = data.teletrabajo === '1';

        // ✅ Marcar opción correcta del select "Estado"
        const estado = (data.estado || '').trim().toUpperCase();
        inputEstado.value = estado;

        const optionToSelect = inputEstado.querySelector(`option[value="${estado}"]`);
        if (optionToSelect) {
          optionToSelect.selected = true;
        }
      })
      .catch(err => console.error('Error al obtener datos del candidato:', err));
  });
</script>


    <script>

        let finalizarmodal = document.getElementById('finalizarmodal')

        finalizarmodal.addEventListener('shown.bs.modal',event => {
            //detecta boton presionado
            let button = event.relatedTarget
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
