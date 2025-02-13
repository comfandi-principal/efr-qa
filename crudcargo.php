<?php

      $resultdir = $conexion ->query("SELECT idj, descripcion as direccion
                                        FROM jeranquia
                                       WHERE tipo = 1 
                                       ORDER BY  descripcion asc");


      $resultcg = $conexion ->query("SELECT DISTINCT(c.cargo) idcg ,j.descripcion as cargo
                                        FROM colaboradores c
                                       INNER JOIN jeranquia j ON c.cargo = j.idj
                                       ORDER BY  descripcion asc");


?>

<!-- Modal editar -->

<div class="modal fade" id="editarmodal" tabindex="-1" aria-labelledby="editarmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editarmodalLabel">Editar Cargo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="actualizarcargo.php" method="POST" enctype="multipart/form-data">

           <input type="hidden" id="codigo" name="codigo">


           <div class="row">
             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                  <div class="mb-3">
                      <label class="form-label">Cargo</label>
                      <input type="text" class="form-control"  id="descripcion" name="descripcion">

                  </div>
                </div>
             </div>
             
             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Dirección</label>
                          <select class="form-control" name="direccion" id="direccion" >
                            <?php while($rowd = $resultdir->fetch_assoc()){ ?>
                            <option value="<?php echo $rowd ['idj']; ?>"><?php echo $rowd ['direccion']; ?></option>
                            <?php } ?>
                          </select>           
                    </div>
                </div>
             </div>

             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Gerencia</label>
                          <select class="form-control" name="gerencia" id="gerencia" >
                          </select>           
                    </div>
                </div>
             </div>
           </div>

           <div class="row">
             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Jefatura</label>
                          <select class="form-control" name="jefatura" id="jefatura" >
                          </select>           
                    </div>
                </div>
             </div>

             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Coordinación</label>
                          <select class="form-control" name="coordinacion" id="coordinacion" >
                          </select>           
                      </div>
                </div>
             </div>

           </div>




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