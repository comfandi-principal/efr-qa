
<?php

include("conecta.php");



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
                    <div class="col-sm-6">
                        <div class="form-group" >
                            <label>Nombre de la convocatoria</label>
                            <input type="text" class="form-control"  id="detalle1" name="detalle1" require>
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