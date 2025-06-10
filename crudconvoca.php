
<?php

include("conecta.php");

$resultsic= $conexion -> query("SELECT codigo,nombres FROM colaboradores WHERE cargo = 540 AND estado = 'A' ORDER BY nombres ASC");
$resultac= $conexion -> query("SELECT cedula,nombres FROM colaboradores WHERE jefe = 35837 AND estado = 'A' ORDER BY nombres ASC");
$resultsic1= $conexion -> query("SELECT codigo,nombres FROM colaboradores WHERE cargo = 540 AND estado = 'A' ORDER BY nombres ASC");
$resultac1= $conexion -> query("SELECT cedula,nombres FROM colaboradores WHERE jefe = 35837 AND estado = 'A' ORDER BY nombres ASC");

$resultcg = $conexion -> query ("SELECT j.idj idcg,concat(j.descripcion,' - ', j1.descripcion) AS cargo
                                   FROM jeranquia j
                                  INNER JOIN jeranquia j1 ON j.referencia = j1.idj
                                  WHERE j.tipo = 5
                                  ORDER BY  j.descripcion asc");


?>

<!-- Modal editar -->

<div class="modal fade" id="editarmodal" tabindex="-1" aria-labelledby="editarmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editarmodalLabel">Editar Canvocatoria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="actconvocatoria.php" method="POST" enctype="multipart/form-data">

           <input type="hidden" id="codigo" name="codigo">


           <div class="row">
             <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                  <div class="mb-3">
                      <label class="form-label" style="margin-bottom: 1px;">Beneficio</label>
                      <input type="text" class="form-control form-control-sm"  id="benef" name="benef" readonly>

                  </div>
                </div>
             </div>
             
             <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label" style="margin-bottom: 1px;">Nombre de la convocatoria</label>
                          <input type="text" class="form-control form-control-sm"  id="detalle" name="detalle" require>
                    </div>
                </div>
             </div>

             <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label" style="margin-bottom: 1px;">Estado</label>
                          <select class="form-control form-control-sm" name="estado" id="estado" require>
                            <option value="">Seleccione estado</option>
                            <option value="0">Inactivo</option>
                            <option value="1">Activo</option>
                            <option value="2">Cerrada</option>
                          </select>           
                    </div>
                </div>
             </div>
           </div>

           <div class="row">
                <div class="col-sm-5 col-sm-offset-1">
                      <div class="mb-4">
                        <label class="form-label" style="margin-bottom: 1px;">Analista selección</label>
                        <select class="form-control" name="analista1" id="analista1" >
                          <option value="">Seleccione</option>
                          <?php while($row3 = $resultsic->fetch_assoc()){ ?>
                          <option value="<?php echo $row3['codigo']; ?>"><?php echo $row3['nombres']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-sm-5 col-sm-offset-1">
                      <div class="mb-6">
                        <label class="form-label" style="margin-bottom: 1px;">Analista contratación</label>
                        <select class="form-control" name="analistac1" id="analistac1" >
                          <option value="">Seleccione</option>
                          <?php while($rowac1 = $resultac->fetch_assoc()){ ?>
                          <option value="<?php echo $rowac1['cedula']; ?>"><?php echo $rowac1['nombres']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

            </div>

            <div class="row">
              <div class="col-sm-3" id="carga">
			          <div class="form-group" >
                  <label class="form-label" style="margin-bottom: 1px;">Fecha fin</label>
                  <input type="date" class="form-control form-control-sm"  id="fechafin" name="fechafin" require>
				        </div>
				      </div>


              <div class="col-sm-8" id="carga">
			          <div class="form-group" >
					        <label>Cargar  adjunto <font color="#FC9D14">(Cargar un solo archivo en pdf)</font></label>
					        <input type="file" name="adjunto" id="adjunto" class="form-control form-control-sm"  multiple>
				        </div>
				      </div>
           </div>
          <br>


                <div>
                  <button type="button" class="btn  btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                  <button type="submit" class="btn  btn-sm btn-primary">Guardar</button>

                </div>

        </form>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>

<!-- Fin Editar --->

<!--- Nuevo --->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-2" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog  modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Nuevo registro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"> <!-- inicio body class -->
      
        <form action="guardarconv.php" method="POST" enctype="multipart/form-data">


                <div class="row"> 
                    <div class="col-sm-5 col-sm-offset-1">
                      <div class="form-group">
                        <label class="form-label">Nombre convocatoria</label>
                        <select class="form-control" name="cargo" id="cargo" style="text-transform: capitalize; font-size:75%;" required>
                            <option value="">Seleccione Cargo</option>    
                        <?php while($rowcg = $resultcg->fetch_assoc()){ ?>
                            <option value="<?php echo $rowcg ['idcg']; ?>"><?php echo $rowcg ['cargo']; ?></option>
                            <?php } ?>
                        </select>              
                      </div>
                    </div>

                    <div class="col-sm-2">
                        <div class="form-group" >
                            <label>Fecha fin convocatoria</label>
                            <input type="date" class="form-control"  id="fechafin" name="fechafin" require>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-4 col-sm-offset-1">
                      <div class="mb-4">
                        <label class="form-label">Analista selección</label>
                        <select class="form-control" name="analista" id="analista" >
                          <option value="">Seleccione</option>
                          <?php while($row2 = $resultsic1->fetch_assoc()){ ?>
                          <option value="<?php echo $row2['codigo']; ?>"><?php echo $row2['nombres']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-sm-4 col-sm-offset-1">
                      <div class="mb-6">
                        <label class="form-label">Analista contratación</label>
                        <select class="form-control" name="analistac" id="analistac" >
                          <option value="">Seleccione</option>
                          <?php while($rowac = $resultac1->fetch_assoc()){ ?>
                          <option value="<?php echo $rowac['cedula']; ?>"><?php echo $rowac['nombres']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                </div>
                <br>
                <div class="row"> 
                    <div class="col-sm-8" id="carga">
                        <div class="form-group" >
                            <label>Cargar  adjunto <font color="#FC9D14">(Cargar un solo archivo en pdf)</font></label>
                            <input type="file" name="adjunto1" id="adjunto1" class="form-control form-control-sm"  multiple>
                        </div>
                    </div>
                </div>


            
      
      </div> <!-- Fin body class -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
      </form>  
    </div>
  </div>
</div>