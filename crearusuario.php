<?php
// Reiniciar cursores para que los selects no queden vacíos
@$resultdir->data_seek(0);
@$resultger->data_seek(0);
@$resultjef->data_seek(0);
@$resultcor->data_seek(0);
@$resultcg->data_seek(0);
@$resultjf->data_seek(0);
?>

<script>
$(document).ready(function(){
    // Cascada Dirección → Gerencia
    $("#new_direccion").change(function(){
        $.post("gerenciadd.php",{idj:$(this).val()},function(data){
            $("#new_gerencia").html(data);
        });
    });

    // Cascada Gerencia → Jefatura
    $("#new_gerencia").change(function(){
        $.post("jefaturadd.php",{idj:$(this).val()},function(data){
            $("#new_jefatura").html(data);
        });
    });

    // Cascada Jefatura → Coordinación
    $("#new_jefatura").change(function(){
        $.post("coordinacionad.php",{idj:$(this).val()},function(data){
            $("#new_coordinacion").html(data);
        });
    });
});
</script>

<div class="modal fade" id="nuevomodal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Crear Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form action="savenuevo.php" method="POST">

          <div class="row">
            <div class="col-sm-3">
              <label class="form-label">Código</label>
              <input type="text" class="form-control" id="new_codigo" name="codigo" required>
            </div>

            <div class="col-sm-3">
              <label class="form-label">Cédula</label>
              <input type="text" class="form-control" id="new_cedula" name="cedula" required>
            </div>

            <div class="col-sm-6">
              <label class="form-label">Nombre</label>
              <input type="text" class="form-control" id="new_nombres" name="nombres" style="text-transform:capitalize;" required>
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-sm-4">
              <label class="form-label">Dirección</label>
              <select class="form-control" name="direccion" id="new_direccion">
                <option value="">Seleccione</option>
                <?php while($r=$resultdir->fetch_assoc()){ ?>
                <option value="<?=$r['idj']?>"><?=$r['direccion']?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-sm-4">
              <label class="form-label">Gerencia</label>
              <select class="form-control" name="gerencia" id="new_gerencia"></select>
            </div>

            <div class="col-sm-4">
              <label class="form-label">Jefatura</label>
              <select class="form-control" name="jefatura" id="new_jefatura">
                <option value="">Seleccione</option>
                <?php while($rj=$resultjef->fetch_assoc()){ ?>
                <option value="<?=$rj['idj']?>"><?=$rj['jefatura']?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-sm-4">
              <label class="form-label">Coordinación</label>
              <select class="form-control" name="coordinacion" id="new_coordinacion">
                <option value="">Seleccione</option>
                <?php while($rc=$resultcor->fetch_assoc()){ ?>
                <option value="<?=$rc['idj']?>"><?=$rc['coordinacion']?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-sm-4">
              <label class="form-label">Cargo</label>
              <select class="form-control" name="cargo" id="new_cargo">
                <option value="">Seleccione</option>
                <?php while($cg=$resultcg->fetch_assoc()){ ?>
                <option value="<?=$cg['idcg']?>"><?=$cg['cargo']?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-sm-4">
              <label class="form-label">Aprobador</label>
              <select class="form-control" name="aprobador" id="new_aprobador">
                <option value="">Seleccione</option>
                <?php while($jf=$resultjf->fetch_assoc()){ ?>
                <option value="<?=$jf['idjf']?>"><?=$jf['jefe']?></option>
                <?php } ?>
              </select>
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-sm-6">
              <label class="form-check-label">Usuario administrador?</label>
              <input type="checkbox" name="admin" value="1" id="new_admin">
            </div>

            <div class="col-sm-6">
              <label class="form-check-label">Usuario aprobador?</label>
              <input type="checkbox" name="aprob" value="2" id="new_aprob">
            </div>
          </div>

          <br>

          <div class="text-end">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
          </div>

        </form>
      </div>

    </div>
  </div>
</div>
