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
</script>

<?php

      $resultdir = $conexion ->query("SELECT idj, descripcion as direccion
                                        FROM jeranquia
                                       WHERE tipo = 1 
                                       ORDER BY  descripcion asc");

      $resultger = $conexion ->query("SELECT idj, descripcion as gerencia
                                        FROM jeranquia
                                       WHERE tipo = 2 
                                       ORDER BY  descripcion asc");

      $resultjef = $conexion ->query("SELECT idj, descripcion as jefatura
                                        FROM jeranquia
                                       WHERE tipo = 3
                                       ORDER BY  descripcion asc");

      $resultcor = $conexion ->query("SELECT idj, descripcion as coordinacion
                                        FROM jeranquia
                                       WHERE tipo = 4
                                       ORDER BY  descripcion asc");

      $resultcg = $conexion ->query("SELECT DISTINCT(c.cargo) idcg ,j.descripcion as cargo
                                        FROM colaboradores c
                                       INNER JOIN jeranquia j ON c.cargo = j.idj
                                       ORDER BY  descripcion asc");

      $resultjf = $conexion ->query("SELECT DISTINCT(c.jefe) idjf ,CONCAT(c1.codigo,' - ',c1.nombres) as jefe
                                       FROM colaboradores c
                                      INNER JOIN colaboradores c1 ON c.jefe = c1.codigo
                                       ORDER BY  jefe asc");



?>

<!-- Modal editar -->

<div class="modal fade" id="nuevomodal" tabindex="-1" aria-labelledby="nuevomodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="nuevomodalLabel">Crear Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="savenuevo.php" method="POST" enctype="multipart/form-data">


           <div class="row">

           <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <div class="mb-3">
                      <label for="codigo" class="form-label">Código</label>
                      <input type="text" name="codigo" id="codigo" class="form-control" required>
                  </div>
                </div>
             </div>


             <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <div class="mb-3">
                      <label for="cedula" class="form-label">Cédula</label>
                      <input type="text" name="cedula" id="cedula" class="form-control" required>
                  </div>
                </div>
             </div>
                  
             <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <div class="mb-3">
                      <label for="nombres" class="form-label">Nombre</label>
                      <input type="text" name="nombres" id="nombres" class="form-control" style="text-transform:capitalize;" required>
                  </div>
                </div>
             </div>

             
           </div>

           <div class="row">

           <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                  <div class="mb-3">
                      <label class="form-label">Direccion</label>
                      <select class="form-control" name="direccion" id="direccion" >
                         <option value="">Seleccione la dirección</option>
                         <?php while($row = $resultdir->fetch_assoc()){ ?>
                         <option value="<?php echo $row ['idj']; ?>"><?php echo $row ['direccion']; ?></option>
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

             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Jefatura</label>
                          <select class="form-control" name="jefatura" id="jefatura" >
                          <option value="">Seleccione la jefatura</option>
                            <?php while($rowj = $resultjef->fetch_assoc()){ ?>
                            <option value="<?php echo $rowj ['idj']; ?>"><?php echo $rowj ['jefatura']; ?></option>
                            <?php } ?>
                          </select>           
                    </div>
                </div>
             </div>

            

           </div>

           <div class="row">

           <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Coordinación</label>
                          <select class="form-control" name="coordinacion" id="coordinacion" >
                          <option value="">Seleccione la coordinación</option>
                            <?php while($rowc = $resultcor->fetch_assoc()){ ?>
                            <option value="<?php echo $rowc ['idj']; ?>"><?php echo $rowc ['coordinacion']; ?></option>
                            <?php } ?>
                          </select>           
                      </div>
                </div>
             </div>

             <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                      <div class="mb-3">
                          <label class="form-label">Cargo</label>
                          <select class="form-control" name="cargo" id="cargo" >
                          <option value="">Seleccione el cargo</option>
                            <?php while($rowcg = $resultcg->fetch_assoc()){ ?>
                            <option value="<?php echo $rowcg ['idcg']; ?>"><?php echo $rowcg ['cargo']; ?></option>
                            <?php } ?>
                          </select>           
                      </div>
                </div>
             </div>
       
             <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                      <div class="mb-3">
                          <label class="form-label">Aprobador</label>
                          <select class="form-control" name="aprobador" id="aprobador" style="text-transform:capitalize;">
                          <option value="">Seleccione el aprobador</option>
                           <?php while($rowjf = $resultjf->fetch_assoc()){ ?>
                            <option value="<?php echo $rowjf ['idjf']; ?>"><?php echo $rowjf ['jefe']; ?></option>
                            <?php } ?>
                          </select>           
                      </div>
                </div>
             </div>

           </div>

           <div class="row">
                <div class="col-sm-5">
                      <div class="form-check">
                        <label class="form-check-label" for="admin">
                          Usuario administrador efr?
                        </label>
                        <input class="form-check-input" type="checkbox"  value="1" id="admin" name="admin">
                      </div>
                  </div>

                  <div class="col-sm-3">
                      <div class="form-check">
                        <label class="form-check-label" for="aprob">
                          Usuario aprobador?
                        </label>
                        <input class="form-check-input" type="checkbox"  value="2" id="aprob" name="aprob">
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