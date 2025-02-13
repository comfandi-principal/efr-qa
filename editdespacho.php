<?php

     	include("conecta.php");
      include ("csrf.php");

      error_reporting(0);

     $idd = mysqli_real_escape_string($conexion,(strip_tags($_POST["idd"],ENT_QUOTES)));

      $result = $conexion ->query("SELECT ida,concat(codigo,' ',detalle) as almacen
                                     FROM almacen
                                    ORDER BY codigo ASC");


      $result2 = $conexion ->query("SELECT idr,ruta
                                      FROM rutas
                                     ORDER BY 2 ASC");


      $result3 = $conexion ->query("SELECT idc,nombres
                                      FROM colaborador
                                     WHERE rol = '3'
                                     ORDER BY 2 ASC");


      $result4 = $conexion ->query("SELECT idv,concat(placa,' ',tipov) vehiculo
                                      FROM vehiculos
                                     ORDER BY placa ASC");


      $result5 = $conexion ->query("SELECT idc,nombres
                                      FROM colaborador
                                     WHERE rol = '4'
                                     ORDER BY 2 ASC");


      $result6 = $conexion ->query("SELECT idt,detalle
                                      FROM transferencia
                                     ORDER BY 2 ASC");


      $colaborador = $_SESSION['colaborador'];
      $rol = $_SESSION['rol'];
      $nom = $_SESSION['nom'];

      $result7 = $conexion ->query("SELECT idd,d.idc,c.nombres despachador,d.origen,concat(a.codigo,' ',a.detalle) dorigen,d.destino,a1.cenco,CONCAT(a1.tipo,' - ',ciudad,' ',descripcion,' - ',nomcenco) AS ddestino,
                                           idt,t.detalle dtransf,albaran,orden,item,unidades,valor,cajas,canastillas,pacas,canastillagran,
                                           canastillamed,canastillapeq,canastillagris,r.idr,r.ruta,idvehiculo,v.placa,d.tipot,idcond,
                                           c1.nombres conductor,horacarga,horasalida,vigilante idcv,c2.nombres nvigilante,
                                           temperaturap,temperaturav,paquetesfrio,observacion,viaje,idp,proveedor
                                      FROM despachos d
                                      LEFT JOIN colaborador c ON d.idc = c.idc
                                      LEFT JOIN almacen a ON d.origen = a.ida
                                      INNER JOIN almacendespacho a1 ON d.destino = a1.idad
                                      LEFT JOIN transferencia t ON d.transferencia = t.idt
                                      LEFT JOIN rutas r ON d.ruta = r.idr
                                      LEFT JOIN vehiculos v ON d.idvehiculo = v.idv
                                      LEFT JOIN colaborador c1 ON d.idcond = c1.idc
                                      LEFT JOIN colaborador c2 ON d.vigilante = c2.idc
                                      LEFT JOIN proveedor p ON d.cliente = p.idp
                                     WHERE idd = '$idd'");

      $row7 = $result7->fetch_assoc();

      $result8 = $conexion ->query("SELECT DISTINCT(cenco) cenco
                                      FROM almacendespacho 
                                     WHERE estado = 'A' 
                                       AND cenco NOT IN ('$opcion') 
                                     ORDER BY cenco ASC");


 ?>
<!doctype html>
<html lang="en" class="h-100">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>CENDIS</title>



    <!-- Bootstrap core CSS -->
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/png" href="assets/img/logo.png">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>


    <!-- Custom styles for this template -->
    <link href="assets/css/sticky-footer-navbar.css" rel="stylesheet">
    <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>

    <script language="javascript">
     $(document).ready(function(){
        

        // ocultar campos

        document.getElementById('refrigeracion').addEventListener('click', function(e) {
        if(refrigeracion.checked) {
                tempveh.disabled = false;
                temppaq.disabled = false;
                paquetefrio.disabled = false;
                tempveh.required = true;
                temppaq.required = true;
                paquetefrio.required = true;
         } else  {
                  // discount_percentage.disabled = false;
                    tempveh.disabled = true;
                    temppaq.disabled = true;
                    paquetefrio.disabled = true;
                    tempveh.required = false;
                    temppaq.required = false;
                    paquetefrio.required = false;
                }
        });


     }); //fin

     

     $(document).ready(function(){
         $("#cenco").on('change', function () {
             $("#cenco option:selected").each(function () {
                 ida=$(this).val();
                
                 if(ida == 537){
                  document.getElementById("lcliente").style.display = "block";
                  cliente.disabled = false;
                  cliente.required = true;
                }

                 $.post("destinodet.php", { ida: ida }, function(data){
                     $("#destino").html(data);
                 });

                 $.post("clientes.php", { ida: ida }, function(data){
                 $("#cliente").html(data);
                });
             });
        });
      }); //fin

     </script>


  </head>
  <body class="d-flex flex-column h-100">



<!-- Begin page content -->
<main class="flex-shrink-0">

  <div class="py-2 text-center">
    <!--<img class="d-block mx-auto mb-4" src="../assets/brand/bootstrap-logo.svg" alt="" width="72" height="57"> -->
  <!--  <h2 class="h1 display-5"><p class="text-primary">Despacho <small class="text-muted">Logistica</small></p></h2> -->
  </div>
  <div class="album py-5 bg-light">
  <div class="container">


    <form class="" action="guardaract.php" method="POST">


   <div class="row row-cols-sm-0 row-cols-md-6 g-3  shadow-lg p-3 mb-3 bg-white rounded">
      <div class="col-sm-3 col-sm-offset-0">
          <div class="form-group">
            <label>Despachador</label>
            <input type="hidden" class="form-control form-control-sm" name="despachador" value="<?php echo $row7['idd']; ?>" readonly>
            <input type="text" class="form-control form-control-sm" value="<?php echo $row7['despachador']; ?>" readonly>
          </div>
      </div>

      <div class="col-sm-2 col-sm-offset-0">
          <div class="form-group">
            <label>Cenco Origen</label>
            <select class="form-control form-control-sm" name="origen" id="origen" required>
              <option value="<?php echo $row7['origen']; ?>"><?php echo $row7['dorigen']; ?></option>
              <?php while($row = $result->fetch_assoc()){ ?>
              <option value="<?php echo $row ['ida']; ?>"><?php echo $row ['almacen']; ?></option>
              <?php } ?>
            </select>
          </div>
      </div>

      <div class="col-sm-1 col-sm-offset-0">
          <div class="form-group">
            <label>Cenco Destino</label>
            <select class="form-control form-control-sm" name="cenco" id="cenco" required>
            <option value="<?php echo $row7['cenco']; ?>"><?php echo $row7['cenco']; ?></option>
            <?php while($row8 = $result8->fetch_assoc()){ ?>
              <option value="<?php echo $row8 ['cenco']; ?>"><?php echo $row8 ['cenco']; ?></option>
              <?php } ?>
            </select>
          </div>
      </div>

      <div class="col-sm-1 col-sm-offset-0" id="lcliente" style="display:block;">
          <div class="form-group">
            <label>Cliente</label>
            <select class="form-control form-control-sm"  name="cliente" id="cliente">
            <option value="<?php echo $row7['idp']; ?>"><?php echo $row7['proveedor']; ?></option>
            </select>
          </div>
      </div>



      <div class="col-sm-2 col-sm-offset-0">
          <div class="form-group">
            <label>Detalle Destino</label>
            <select class="form-control form-control-sm" name="destino" id="destino" required>
            <option value="<?php echo $row7['destino']; ?>"><?php echo $row7['ddestino']; ?></option>
            </select>
          </div>
      </div>

      <div class="col-sm-1 col-sm-offset-0">
          <div class="form-group">
            <label>Viaje</label>
            <input type="text" class="form-control form-control-sm" name="viaje" value="<?php echo $row7['viaje']; ?>" required>
          </div>
      </div>


    </div>

     <BR>
    <div class="row row-cols-sm-0 row-cols-md-6 g-3  shadow-lg p-3 mb-3 bg-white rounded">

      <div class="col-sm-1 col-sm-offset-0">
          <div class="form-group">
            <label>Tipo</label>
            <select class="form-control form-control-sm" name="transferencia" id="transferencia" >
              <option value="<?php echo $row7['idt']; ?>"><?php echo $row7['dtransf']; ?></option>
              <?php while($row6 = $result6->fetch_assoc()){ ?>
              <option value="<?php echo $row6 ['idt']; ?>"><?php echo $row6 ['detalle']; ?></option>
              <?php } ?>
            </select>

          </div>
      </div>

      <div class="col-sm-1 col-sm-offset-0">
          <div class="form-group">
            <label>Albaran</label>
            <input type="text" class="form-control form-control-sm" name="albaran" value="<?php echo $row7['albaran']; ?>" required>
          </div>
      </div>

      <div class="col-sm-1 col-sm-offset-0">
          <div class="form-group">
            <label>Nro Orden</label>
            <input type="number" class="form-control form-control-sm" name="orden" value="<?php echo $row7['orden']; ?>" required>
          </div>
      </div>

      <div class="col-sm-1 col-sm-offset-0">
          <div class="form-group">
            <label>Items</label>
            <input type="number" class="form-control form-control-sm" name="item" value="<?php echo $row7['item']; ?>" required>
          </div>
      </div>

      <div class="col-sm-1 col-sm-offset-0">
          <div class="form-group">
            <label>Unidades</label>
            <input type="number" class="form-control form-control-sm" name="unidades" value="<?php echo $row7['unidades']; ?>" required>
          </div>
      </div>

      <div class="col-sm-1 col-sm-offset-0">
          <div class="form-group">
            <label>valor</label>
            <input type="text" class="form-control form-control-sm" name="valor" value="<?php echo $row7['valor']; ?>"
            onchange="formatNumber(this)" onkeyup="formatNumber(this)" required>
          </div>
      </div>

    </div>

    <BR>
   <div class="row row-cols-sm-1 row-cols-md-5 g-2  shadow-lg p-3 mb-1 bg-white rounded">

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Nro Cajas</label>
           <input type="number" class="form-control form-control-sm" name="cajas" value="<?php echo $row7['cajas']; ?>" required>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Nro Canastillas</label>
           <input type="number" class="form-control form-control-sm" name="canastillas" value="<?php echo $row7['canastillas']; ?>" required>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Nro Pacas</label>
           <input type="number" class="form-control form-control-sm" name="pacas" value="<?php echo $row7['pacas']; ?>" required>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Canastilla Grande</label>
           <input type="number" class="form-control form-control-sm" name="grande" value="<?php echo $row7['canastillagran']; ?>" required>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Canastilla Mediana</label>
           <input type="number" class="form-control form-control-sm" name="mediana" value="<?php echo $row7['canastillamed']; ?>" required>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Canastilla Pequeña</label>
           <input type="number" class="form-control form-control-sm" name="pequena" value="<?php echo $row7['canastillapeq']; ?>" required>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Canastilla Gris</label>
           <input type="number" class="form-control form-control-sm" name="gris" value="<?php echo $row7['canastillagris']; ?>" required>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Ruta</label>
           <select class="form-control form-control-sm" name="ruta" id="ruta" required>
             <option value="<?php echo $row7['idr']; ?>"><?php echo $row7['ruta']; ?></option>
             <?php while($row2 = $result2->fetch_assoc()){ ?>
             <option value="<?php echo $row2 ['idr']; ?>"><?php echo $row2 ['ruta']; ?></option>
             <?php } ?>
           </select>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Vehiculo</label>
           <select class="form-control form-control-sm" name="vehiculo" id="vehiculo" required>
             <option value="<?php echo $row7['idvehiculo']; ?>"><?php echo $row7['placa']; ?></option>
             <?php while($row4 = $result4->fetch_assoc()){ ?>
             <option value="<?php echo $row4 ['idv']; ?>"><?php echo $row4 ['vehiculo']; ?></option>
             <?php } ?>
           </select>
         </div>
     </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Tipo Transporte</label>
           <select class="form-control form-control-sm" name="tipot" id="tipot" required>
             <option value="<?php echo $row7['tipot']; ?>"><?php echo $row7['tipot']; ?></option>
             <option value="Comfandi">Comfandi</option>
             <option value="Sulogistica">Sulogistica</option>
           </select>
         </div>
     </div>

   </div>

     <BR>
    <div class="row row-cols-sm-0 row-cols-md-4 g-3  shadow-lg p-3 mb-3 bg-white rounded">

      <div class="col-sm-2 col-sm-offset-0">
          <div class="form-group">
            <label>Conductor</label>
            <select class="form-control form-control-sm" name="conductor" id="conductor" required>
              <option value="<?php echo $row7['idcond']; ?>"><?php echo $row7['conductor']; ?></option>
            <?php while($row5 = $result5->fetch_assoc()){ ?>
            <option value="<?php echo $row5 ['idc']; ?>"><?php echo $row5 ['nombres']; ?></option>
            <?php } ?>
          </select>
          </div>
      </div>

      <div class="col-sm-2 col-sm-offset-0">
          <div class="form-group">
            <label>Fecha Carga</label>
            <input type="datetime-local" class="form-control form-control-sm" name="fechac" value="<?php echo $row7['horacarga']; ?>" required>
          </div>
      </div>

      <div class="col-sm-2 col-sm-offset-0">
          <div class="form-group">
            <label>Fecha Salida</label>
            <input type="datetime-local" class="form-control form-control-sm" name="fechas" value="<?php echo $row7['horasalida']; ?>" required>
          </div>
      </div>

     <div class="col-sm-2 col-sm-offset-0">
         <div class="form-group">
           <label>Vigilante</label>
           <select class="form-control form-control-sm" name="vigilante" id="vigilante" required>
             <option value="<?php echo $row7['idcv']; ?>"><?php echo $row7['nvigilante']; ?></option>
           <?php while($row3 = $result3->fetch_assoc()){ ?>
           <option value="<?php echo $row3 ['idc']; ?>"><?php echo $row3 ['nombres']; ?></option>
           <?php } ?>
         </select>
         </div>
     </div>

   </div>

   <BR>
  <div class="row row-cols-sm-0 row-cols-md-4 g-3  shadow-lg p-3 mb-3 bg-white rounded">

    <div class="col-sm-2 col-sm-offset-0">
        <div class="form-group">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="refrigeracion">
            <label class="form-check-label" for="flexSwitchCheckDefault">Transporte Requiere Refrigeración?</label>
          </div>
        </div>
    </div>

    <div class="col-sm-1 col-sm-offset-0">
        <div class="form-group">
          <label>Paquetes frio</label>
          <input type="number" class="form-control form-control-sm" name="paquetefrio" value="<?php echo $row7['paquetesfrio']; ?>" required>
        </div>
    </div>


    <div class="col-sm-2 col-sm-offset-0">
        <div class="form-group">
          <label>Temperatura Paquete</label>
          <input type="number" class="form-control form-control-sm" name="temppaq" value="<?php echo $row7['temperaturap']; ?>" required>
        </div>
    </div>

    <div class="col-sm-2 col-sm-offset-0">
        <div class="form-group">
          <label>Temperatura Vehiculo</label>
          <input type="number" class="form-control form-control-sm" name="tempveh" value="<?php echo $row7['temperaturav']; ?>" required>
        </div>
    </div>

  </div>

  <BR>
  <div class="row row-cols-sm-0 row-cols-md-1 g-3  shadow-lg p-3 mb-3 bg-white rounded">

    <div class="col-sm-2 col-sm-offset-0">
        <div class="form-group">
          <div class="form-check form-switch">
            <label>Observación</label>
            <textarea name="observacion" id="observacion" cols="100%" rows="3"><?php echo $row7['observacion']; ?></textarea>
          </div>
        </div>
    </div>
  </div>  

  <BR>
    <div class="col text-center">
      <button class="btn btn-primary"> Guardar </button>
    </div>

  </form>
  </div> <!-- cierra container  -->
</div>
</main>

<footer class="footer mt-auto py-3 bg-light">
  <div class="container">
    <span class="text-muted">&copy; gocs 2022 </span>
  </div>
</footer>


    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/formatonum.js" type="text/javascript"></script>


  </body>
</html>
