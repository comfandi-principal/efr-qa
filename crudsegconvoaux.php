

<?php

include("conecta.php");

$resultcg = $conexion ->query("SELECT j.idj idcg,concat(j.descripcion,' - ', j1.descripcion) AS cargo
                                 FROM jeranquia j
                                INNER JOIN jeranquia j1 ON j.referencia = j1.idj
                                WHERE j.tipo = 5
                                ORDER BY  j.descripcion asc");



?>


<!-- Modal aprobar -->

<div class="modal fade" id="aprobarmodal" tabindex="-1" aria-labelledby="aprobarmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="aprobarmodalLabel">Aprobar solicitud</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="" action="aprobarconv.php" method="POST">

           <input type="hidden" id="codigo" name="codigo">
           <input type="hidden" id="tipo" name="tipo">

           <br>
          
           <div class="row">
                <div class="col-sm-12 col-sm-offset-1">
                    <div class="form-group">
                        <div class="mb-6">
                            <label class="form-label">Observación</label>
                            <textarea class="form-control" name="motivo"
                                id="motivo" style="width: 100%" maxlength="200" oninput="actualizarContador();"></textarea>
                                <p style="font-size: 12px;"><font color="#050eb0">Caracteres restantes: <span id="contador4">200</span></font></p>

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
      <div class="modal-footer"></div>
    </div>
  </div>
</div>

<!-- Fin Editar --->
