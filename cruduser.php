<?php
// Conexión
include("conecta.php");

// ==========================
// CONSULTAS PARA SELECTS
// ==========================

$resultdir = $conexion->query("
    SELECT idj, descripcion AS direccion
    FROM jeranquia
    WHERE tipo = 1 
    ORDER BY descripcion ASC
");

$resultger = $conexion->query("
    SELECT idj, descripcion AS gerencia
    FROM jeranquia
    WHERE tipo = 2 
    ORDER BY descripcion ASC
");

$resultjef = $conexion->query("
    SELECT idj, descripcion AS jefatura
    FROM jeranquia
    WHERE tipo = 3
    ORDER BY descripcion ASC
");

$resultcor = $conexion->query("
    SELECT idj, descripcion AS coordinacion
    FROM jeranquia
    WHERE tipo = 4
    ORDER BY descripcion ASC
");

$resultcg = $conexion->query("
    SELECT idj AS idcg, descripcion AS cargo
    FROM jeranquia
    WHERE tipo = 5
    ORDER BY descripcion ASC
");

$resultjf = $conexion->query("
    SELECT c.jefe AS idjf, CONCAT(c1.codigo,' - ',c1.nombres) AS jefe
    FROM colaboradores c
    INNER JOIN colaboradores c1 ON c.jefe = c1.codigo
    GROUP BY c.jefe, c1.codigo, c1.nombres
    ORDER BY jefe ASC
");

$resultciu = $conexion->query("
    SELECT idc, descripcion AS ciudad
    FROM ciudad
    ORDER BY descripcion ASC
");

$resultmen = $conexion->query("
    SELECT id, referencia
    FROM menu
    ORDER BY referencia ASC
");
?>

<!-- Modal editar -->
<div class="modal fade" id="editarmodal" tabindex="-1" aria-labelledby="editarmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editarmodalLabel">Editar registro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form action="saveditar.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" id="codigo" name="codigo">

          <div class="row">
            <div class="col-sm-3">
              <div class="mb-3">
                <label for="cedula" class="form-label">Cédula</label>
                <input type="text" name="cedula" id="cedula" class="form-control" required>
              </div>
            </div>

            <div class="col-sm-5">
              <div class="mb-3">
                <label for="nombres" class="form-label">Nombre</label>
                <input type="text" name="nombres" id="nombres" class="form-control" style="text-transform:capitalize;" required>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="mb-3">
                <label class="form-label">Dirección</label>
                <select class="form-control" name="direccion" id="direccion">
                  <?php while($row = $resultdir->fetch_assoc()){ ?>
                    <option value="<?= $row['idj']; ?>"><?= $row['direccion']; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-4">
              <div class="mb-3">
                <label class="form-label">Gerencia</label>
                <select class="form-control" name="gerencia" id="gerencia">
                  <?php while($rowg = $resultger->fetch_assoc()){ ?>
                    <option value="<?= $rowg['idj']; ?>"><?= $rowg['gerencia']; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="mb-3">
                <label class="form-label">Jefatura</label>
                <select class="form-control" name="jefatura" id="jefatura">
                  <?php while($rowj = $resultjef->fetch_assoc()){ ?>
                    <option value="<?= $rowj['idj']; ?>"><?= $rowj['jefatura']; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="mb-3">
                <label class="form-label">Coordinación</label>
                <select class="form-control" name="coordinacion" id="coordinacion">
                  <?php while($rowc = $resultcor->fetch_assoc()){ ?>
                    <option value="<?= $rowc['idj']; ?>"><?= $rowc['coordinacion']; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-7">
              <div class="mb-3">
                <label class="form-label">Cargo</label>
                <select class="form-control" name="cargo" id="cargo">
                  <?php while($rowcg = $resultcg->fetch_assoc()){ ?>
                    <option value="<?= $rowcg['idcg']; ?>"><?= $rowcg['cargo']; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="col-sm-5">
              <div class="mb-3">
                <label class="form-label">Aprobador</label>
                <select class="form-control" name="aprobador" id="aprobador">
                  <?php while($rowjf = $resultjf->fetch_assoc()){ ?>
                    <option value="<?= $rowjf['idjf']; ?>"><?= $rowjf['jefe']; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="col-sm-2">
              <div class="mb-3">
                <label class="form-label">Estado</label>
                <select class="form-control" name="estado" id="estado">
                  <option value="A">Activo</option>
                  <option value="I">Inactivo</option>
                </select>
              </div>
            </div>

            <div class="col-sm-3">
              <div class="mb-3">
                <label class="form-label">Tipo</label>
                <select class="form-control" name="tipo" id="tipo">
                  <option value="0">No Windows</option>
                  <option value="1">Windows</option>
                </select>
              </div>
            </div>

            <div class="col-sm-3">
              <div class="mb-3">
                <label class="form-label">Regional</label>
                <select class="form-control" name="ciudad" id="ciudad">
                  <?php while($rowciu = $resultciu->fetch_assoc()){ ?>
                    <option value="<?= $rowciu['idc']; ?>"><?= $rowciu['ciudad']; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="col-sm-3">
              <div class="mb-3">
                <label class="form-label">Ingreso</label>
                <input type="date" name="ingreso" id="ingreso" class="form-control" required>
              </div>
            </div>

            <div class="col-sm-5">
              <div class="mb-3">
                <label class="form-label">Correo</label>
                <input type="email" name="correo" id="correo" class="form-control">
              </div>
            </div>

            <div class="col-sm-3">
              <div class="mb-3">
                <label class="form-label">Menú</label>
                <select class="form-control" name="menu" id="menu">
                  <?php while($rowmen = $resultmen->fetch_assoc()){ ?>
                    <option value="<?= $rowmen['id']; ?>"><?= $rowmen['referencia']; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="text" name="password" id="password" class="form-control">
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-sm-5">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="adminefr" name="adminefr">
                <label class="form-check-label" for="adminefr">Usuario administrador efr?</label>
              </div>
            </div>
            <div class="col-sm-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="2" id="aprob" name="aprob">
                <label class="form-check-label" for="aprob">Usuario aprobador?</label>
              </div>
            </div>
          </div>

          <div>
            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
          </div>
        </form>
      </div>
      <div class="modal-footer"></div>
    </div>
  </div>
</div>
