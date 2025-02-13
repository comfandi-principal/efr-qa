<?php

      $resultciu = $conexion ->query("SELECT idc,descripcion as ciudad
                                        FROM ciudad
                                       WHERE referencia = 1
                                       ORDER BY descripcion asc");
      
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

      $resultcg = $conexion ->query("SELECT j.idj idcg,concat(j.descripcion,' - ', j1.descripcion) AS cargo
                                       FROM jeranquia j
                                      INNER JOIN jeranquia j1 ON j.referencia = j1.idj
                                      WHERE j.tipo = 5
                                      ORDER BY  j.descripcion asc");

      $resultjf = $conexion ->query("SELECT DISTINCT(c.jefe) idjf ,CONCAT(c1.codigo,' - ',c1.nombres) as jefe
                                       FROM colaboradores c
                                      INNER JOIN colaboradores c1 ON c.jefe = c1.codigo
                                       ORDER BY  jefe asc");

      
      $resultmen = $conexion -> query("SELECT DISTINCT(id),referencia FROM menu");


?>

<!-- Modal editar -->

<div class="modal fade" id="editarmodal" tabindex="-1" aria-labelledby="editarmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editarmodalLabel">Editar registro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="saveditar.php" method="POST" enctype="multipart/form-data">

           <input type="hidden" id="codigo" name="codigo">

           <div class="row">
             <div class="col-sm-3 col-sm-offset-1">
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

             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                  <div class="mb-3">
                      <label class="form-label">Direccion</label>
                      <select class="form-control" name="direccion" id="direccion" >
                         <?php while($row = $resultdir->fetch_assoc()){ ?>
                         <option value="<?php echo $row ['idj']; ?>"><?php echo $row ['direccion']; ?></option>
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
                          <label class="form-label">Gerencia</label>
                          <select class="form-control" name="gerencia" id="gerencia" >
                          <?php while($rowg = $resultger->fetch_assoc()){ ?>
                            <option value="<?php echo $rowg ['idj']; ?>"><?php echo $rowg ['gerencia']; ?></option>
                            <?php } ?>
                          </select>           
                    </div>
                </div>
             </div>

             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Jefatura</label>
                          <select class="form-control" name="jefatura" id="jefatura" >
                            <?php while($rowj = $resultjef->fetch_assoc()){ ?>
                            <option value="<?php echo $rowj ['idj']; ?>"><?php echo $rowj ['jefatura']; ?></option>
                            <?php } ?>
                          </select>           
                    </div>
                </div>
             </div>

             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Coordinación</label>
                          <select class="form-control" name="coordinacion" id="coordinacion" >
                            <?php while($rowc = $resultcor->fetch_assoc()){ ?>
                            <option value="<?php echo $rowc ['idj']; ?>"><?php echo $rowc ['coordinacion']; ?></option>
                            <?php } ?>
                          </select>           
                      </div>
                </div>
             </div>

           </div>

           <div class="row">
             <div class="col-sm-7 col-sm-offset-1">
                <div class="form-group">
                      <div class="mb-3">
                          <label class="form-label">Cargo</label>
                          <select class="form-control" name="cargo" id="cargo" >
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
                            <?php while($rowjf = $resultjf->fetch_assoc()){ ?>
                            <option value="<?php echo $rowjf ['idjf']; ?>"><?php echo $rowjf ['jefe']; ?></option>
                            <?php } ?>
                          </select>           
                      </div>
                </div>
             </div>

             <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                      <div class="mb-3">
                          <label class="form-label">Estado</label>
                          <select class="form-control" name="estado" id="estado">
                            <option value="A">Activo</option>
                            <option value="I">Inactivo</option>
                          </select>           
                      </div>
                </div>
             </div>

             <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                      <div class="mb-3">
                          <label class="form-label">Tipo</label>
                          <select class="form-control" name="tipo" id="tipo">
                            <option value="0">No Windows</option>
                            <option value="1">Windows</option>
                          </select>           
                      </div>
                </div>
             </div>

             <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Regional</label>
                          <select class="form-control" name="ciudad" id="ciudad" >
                            <?php while($rowciu = $resultciu->fetch_assoc()){ ?>
                            <option value="<?php echo $rowciu ['idc']; ?>"><?php echo $rowciu ['ciudad']; ?></option>
                            <?php } ?>
                          </select>           
                    </div>
                </div>
             </div>

             <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                      <div class="mb-3">
                          <label class="form-label">Ingreso</label>
                          <input type="date" name="ingreso" id="ingreso" class="form-control" style="text-transform:capitalize;" required>
                      </div>
                </div>
             </div>

             <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                      <div class="mb-3">
                          <label class="form-label">Correo</label>
                          <input type="email" name="correo" id="correo" class="form-control">
                      </div>
                </div>
             </div>

             <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                    <div class="mb-3">
                          <label class="form-label">Menu</label>
                          <select class="form-control" name="menu" id="menu" >
                            <?php while($rowmen = $resultmen->fetch_assoc()){ ?>
                            <option value="<?php echo $rowmen ['id']; ?>"><?php echo $rowmen ['referencia']; ?></option>
                            <?php } ?>
                          </select>           
                    </div>
                </div>
             </div>

             <div class="col-sm-4 col-sm-offset-1">
                <div class="form-group">
                  <div class="mb-3">
                      <label for="password" class="form-label">Contraseña</label>
                      <input type="text" name="password" id="password" class="form-control">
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
                        <input class="form-check-input" type="checkbox"  value="1" id="adminefr" name="adminefr">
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