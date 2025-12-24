

<?php

include("conecta.php");

$resultcg = $conexion ->query("SELECT j.idj idcg,concat(j.descripcion,' - ', j1.descripcion) AS cargo
                                 FROM jeranquia j
                                INNER JOIN jeranquia j1 ON j.referencia = j1.idj
                                WHERE j.tipo = 5
                                ORDER BY  j.descripcion asc");



?>

<!-- Modal edit completar -->

<div class="modal fade" id="ecompletamodal" tabindex="-1" aria-labelledby="ecompletamodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ecompletamodalLabel">Ver datos Complementarios</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="" action="guardarcomple.php" method="post">
          <input type="hidden" name="ids1" id="ids1" class="form-control">

           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
           <input type="text" class="form-control borderless-input centered-input" placeholder="Colaborador" disabled>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="codigo" class="form-label">Codigo</label>
                  <input type="text" name="codigo1" id="codigo1" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label for="nombre" class="form-label">Nombre</label>
                  <input type="text" name="nombre1" id="nombre1" class="form-control" style="text-transform: capitalize;" readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label for="cargo" class="form-label">Cargo</label>
                  <input type="text" name="cargo1" id="cargo1" class="form-control" style="text-transform: capitalize; font-size:75%;" readonly>
                </div>
              </div>

           </div>
           <br>
           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
           <input type="text" class="form-control borderless-input centered-input" placeholder="Cargo actual" disabled>

              <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                  <label for="plazact" class="form-label">Plaza</label>
                  <input type="text" name="plazact1" id="plazact1" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="salarioact" class="form-label">Salario</label>
                  <input type="text" name="salarioact1" id="salarioact1" class="form-control" 
                   onchange="format(this)" onkeyup="format(this)" readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label for="tipocont" class="form-label">Tipo contrato</label>
                  <input type="text" name="tipocont1" id="tipocont1" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="jornadact" class="form-label">Jornada mes</label>
                  <input type="text" name="jornadact1" id="jornadact1" class="form-control" readonly>
                </div>
              </div>
           </div>
           <br>
           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
           <input type="text" class="form-control borderless-input centered-input" placeholder="Cargo a Trasladar" disabled>
              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="req" class="form-label">Req</label>
                  <input type="text" name="req1" id="req1" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label class="form-label">Cargo</label>
                  <input type="text" name="cargon1" id="cargon1" class="form-control" style="text-transform: capitalize; font-size:75%;" readonly>
                </div>
              </div>

              <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                  <label for="salarion" class="form-label">Salario</label>
                  <input type="text" name="salarion1" id="salarion1" class="form-control" 
                   onchange="format(this)" onkeyup="format(this)" readonly>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="jornada" class="form-label">Jornada</label>
                  <input type="text" name="jornada1" id="jornada1" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label for="tplaza" class="form-label">Tipo plaza</label>
                  <input type="text" name="tplaza1" id="tplaza1" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label for="motivo" class="form-label">Motivo Traslado</label>
                  <input type="text" name="motivo1" id="motivo1" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label  class="form-label">Estado</label>
                  <select name="estado" id="estado" class="form-control">
                    <option value="C">Proceso</option>
                    <option value="R">Rechazado</option>
                  </select>
                </div>
              </div>

           </div>
          
           <br>
          
           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="motivo" class="form-label">Traslados temporales previos o promociones</label>
                  <textarea name="tprevio1" id="tprevio1" class="form-control" readonly></textarea>
                </div>
              </div>

              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="concepto" class="form-label">Concepto contratación</label>
                  <textarea name="concepto1" id="concepto1" class="form-control" readonly></textarea>
                </div>
              </div>     
              
              <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="teletra1" name="teletra1" disabled>
                    <label class="form-check-label" for="teletra1">
                      Teletrabajo?
                    </label>
                </div>

           </div>
           <br>  
             
            <div>
              <button type="button" class="btn  btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>

        </form>
      </div>
      <div class="modal-footer"></div>
    </div>
  </div>
</div>


<!-- Fin edit completar --->



<!-- Modal ver fin proceso -->

<div class="modal fade" id="verfinalizarmodal" tabindex="-1" aria-labelledby="verfinalizarmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="verfinalizarmodalLabel">Ver resultado Final</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="" action="guardaretro.php" method="POST">

           <input type="hidden" id="vids" name="vids">
           <input type="hidden" id="vcedula" name="vcedula">
           <input type="hidden" id="vcorreo" name="vcorreo">
           <input type="hidden" id="vncargon" name="vncargon">


           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">

                  <div class="col-sm-2 col-sm-offset-1">
                    <div class="form-group">
                      <label for="codigo" class="form-label">Codigo</label>
                      <input type="text" name="vcodigocol" id="vcodigocol" class="form-control" readonly>
                    </div>
                  </div>

                  <div class="col-sm-7 col-sm-offset-1">
                    <div class="form-group">
                      <label for="nombre" class="form-label">Nombre</label>
                      <input type="text" name="vnombrecol" id="vnombrecol" class="form-control" style="text-transform: capitalize;" readonly>
                    </div>
                  </div>
           </div>


           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
                <div class="col-sm-9 col-sm-offset-1">
                    <div class="form-group">
                            <label class="form-label">Resultado</label>
                            <input type="text" name="vresultado" id="vresultado" class="form-control" style="text-transform: capitalize;" readonly>
                            </div>
                </div>            
           </div>

           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
                <div class="col-sm-9 col-sm-offset-1">
                    <div class="form-group">
                            <label class="form-label">Soportes</label>
                            <a id="vlink" href="#" target="_blank"></a>
                    </div>
                </div>            

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="retro" name="retro" disabled>
                    <label class="form-check-label" for="retro">
                      Retroalimentación
                    </label>
                </div>

           </div>


           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
                <div class="col-sm-12 col-sm-offset-1">
                    <div class="form-group">
                            <label class="form-label">Observación Final</label>
                            <textarea class="form-control" name="vresfinal"
                                id="vresfinal" style="width: 100%" maxlength="200" oninput="actualizarContador();" readonly></textarea>
                                <p style="font-size: 12px;"><font color="#050eb0">Caracteres restantes: <span id="contador3">200</span></font></p>
                    </div>
                </div>            
           </div>
             
                <div>
                  <button type="button" class="btn  btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>

        </form>
      </div>
      <div class="modal-footer"></div>
    </div>
  </div>
</div>

<!-- Fin ver fin proceso --->

