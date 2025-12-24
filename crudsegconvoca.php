

<?php

include("conecta.php");

$resultcg = $conexion ->query("SELECT j.idj idcg,concat(j.descripcion,' - ', j1.descripcion) AS cargo
                                 FROM jeranquia j
                                INNER JOIN jeranquia j1 ON j.referencia = j1.idj
                                WHERE j.tipo = 5
                                ORDER BY  j.descripcion asc");



?>

<!-- Modal completar -->

<div class="modal fade" id="completamodal" tabindex="-1" aria-labelledby="completamodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="completamodalLabel">Datos Complementarios</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="" action="guardarcomple.php" method="post">
          <input type="hidden" name="ids" id="ids" class="form-control">
          <input type="hidden" name="codcargoact" id="codcargoact" class="form-control">

           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
           <input type="text" class="form-control borderless-input centered-input" placeholder="Colaborador" disabled>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="codigo" class="form-label">Codigo</label>
                  <input type="text" name="codigo" id="codigo" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label for="nombre" class="form-label">Nombre</label>
                  <input type="text" name="nombre" id="nombre" class="form-control" style="font-size: 12px;" 
                    value="<?= ucwords(strtolower($nombre)); ?>"  readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label for="cargo" class="form-label">Cargo</label>
                  <input type="text" name="cargo" id="cargo" class="form-control" style="text-transform: capitalize; font-size:75%;" readonly>
                </div>
              </div>

           </div>
           <br>
           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
           <input type="text" class="form-control borderless-input centered-input" placeholder="Cargo actual" disabled>

              <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                  <label for="plazact" class="form-label">Plaza</label>
                  <input type="text" name="plazact" id="plazact" class="form-control" required>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="salarioact" class="form-label">Salario</label>
                  <input type="text" name="salarioact" id="salarioact" class="form-control" 
                   onchange="format(this)" onkeyup="format(this)"required>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label for="tipocont" class="form-label">Tipo contrato</label>
                  <input type="text" name="tipocont" id="tipocont" class="form-control" required>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="jornadact" class="form-label">Jornada mes</label>
                  <input type="text" name="jornadact" id="jornadact" class="form-control" required>
                </div>
              </div>
           </div>
           <br>
           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
           <input type="text" class="form-control borderless-input centered-input" placeholder="Cargo a Trasladar" disabled>
              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="req" class="form-label">Req</label>
                  <input type="text" name="req" id="req" class="form-control" style="font-size: 12px;" readonly>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label class="form-label">Cargo</label>
                  <input type="text" name="cargon" id="cargon" class="form-control" style="font-size: 12px;" readonly>
                </div>
              </div>

              <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                  <label for="salarion" class="form-label">Salario</label>
                  <input type="text" name="salarion" id="salarion" class="form-control" style="font-size: 12px;" readonly>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="jornada" class="form-label">Jornada</label>
                  <input type="text" name="jornada" id="jornada" class="form-control" style="font-size: 12px;" readonly>
                </div>
              </div>

              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="tplaza" class="form-label">Tipo plaza</label>
                  <input type="text" name="tplaza" id="tplaza" class="form-control" style="font-size: 14px;" readonly>
                </div>
              </div>

              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="motivo" class="form-label">Motivo Traslado</label>
                  <input type="text" name="motivo" id="motivo" class="form-control" style="font-size: 14px;" readonly>
                </div>
              </div>

              <div class="d-flex align-items-center gap-3">
                <!-- Checkbox Teletrabajo -->
                <div class="form-check d-flex align-items-center">
                  <input class="form-check-input" type="checkbox" value="1" id="teletra" name="teletra" disabled>
                  <label class="form-check-label ms-2 mb-0" for="teletra">Teletrabajo?</label>
                </div>

                <!-- Estado: label + select inline -->
                <div class="d-flex align-items-center">
                  <label for="Estado" class="form-label me-2 mb-0" style="font-size:0.95rem;">Estado</label>
                  <select class="form-select" name="estado" id="estado"
                          style="width:160px; text-transform:capitalize; font-size:0.9rem;" required>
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
                  <textarea name="tprevio" id="tprevio" class="form-control" required></textarea>
                </div>
              </div>

              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="concepto" class="form-label">Concepto contratación</label>
                  <textarea name="concepto" id="concepto" class="form-control" required></textarea>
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
      <div class="modal-footer"></div>
    </div>
  </div>
</div>


<!-- Fin completar --->

<!-- Modal edit completar -->

<div class="modal fade" id="ecompletamodal" tabindex="-1" aria-labelledby="ecompletamodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ecompletamodalLabel">Ver datos Complementarios</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="formComple" action="guardarcomple.php" method="post">
          <input type="hidden" name="ids1" id="ids1" class="form-control">

          <!-- SECCIÓN COLABORADOR -->
          <div class="row row-cols-sm-0 row-cols-md-5 g-3 shadow-lg p-3 mb-3 bg-white rounded">
            <input type="text" class="form-control borderless-input centered-input" placeholder="Colaborador" disabled>

            <div class="col-sm-2">
              <div class="form-group">
                <label for="codigo1" class="form-label">Código</label>
                <input type="text" name="codigo1" id="codigo1" class="form-control" readonly>
              </div>
            </div>

            <div class="col-sm-5">
              <div class="form-group">
                <label for="nombre1" class="form-label">Nombre</label>
                <input type="text" name="nombre1" id="nombre1" class="form-control" style="font-size: 12px;" readonly>
              </div>
            </div>

            <div class="col-sm-5">
              <div class="form-group">
                <label for="cargo1" class="form-label">Cargo</label>
                <input type="text" name="cargo1" id="cargo1" class="form-control" style="text-transform: capitalize; font-size:75%;" readonly>
              </div>
            </div>
          </div>

          <!-- SECCIÓN CARGO ACTUAL -->
          <div class="row row-cols-sm-0 row-cols-md-5 g-3 shadow-lg p-3 mb-3 bg-white rounded">
            <input type="text" class="form-control borderless-input centered-input" placeholder="Cargo actual" disabled>

            <div class="col-sm-3">
              <div class="form-group">
                <label for="plazact1" class="form-label">Plaza</label>
                <input type="text" name="plazact1" id="plazact1" class="form-control" readonly>
              </div>
            </div>

            <div class="col-sm-2">
              <div class="form-group">
                <label for="salarioact1" class="form-label">Salario</label>
                <input type="text" name="salarioact1" id="salarioact1" class="form-control" onchange="format(this)" onkeyup="format(this)" readonly>
              </div>
            </div>

            <div class="col-sm-5">
              <div class="form-group">
                <label for="tipocont1" class="form-label">Tipo contrato</label>
                <input type="text" name="tipocont1" id="tipocont1" class="form-control" readonly>
              </div>
            </div>

            <div class="col-sm-2">
              <div class="form-group">
                <label for="jornadact1" class="form-label">Jornada mes</label>
                <input type="text" name="jornadact1" id="jornadact1" class="form-control" readonly>
              </div>
            </div>
          </div>

          <!-- SECCIÓN CARGO A TRASLADAR -->
          <div class="row row-cols-sm-0 row-cols-md-5 g-3 shadow-lg p-3 mb-3 bg-white rounded">
            <input type="text" class="form-control borderless-input centered-input" placeholder="Cargo a Trasladar" disabled>

            <div class="col-sm-2">
              <div class="form-group">
                <label for="req1" class="form-label">Req</label>
                <input type="text" name="req1" id="req1" class="form-control" readonly>
              </div>
            </div>

            <div class="col-sm-5">
              <div class="form-group">
                <label class="form-label">Cargo</label>
                <input type="text" name="cargon1" id="cargon1" class="form-control" style="text-transform: capitalize; font-size:75%;" readonly>
              </div>
            </div>

            <div class="col-sm-3">
              <div class="form-group">
                <label for="salarion1" class="form-label">Salario</label>
                <input type="text" name="salarion1" id="salarion1" class="form-control" onchange="format(this)" onkeyup="format(this)" readonly>
              </div>
            </div>

            <div class="col-sm-2">
              <div class="form-group">
                <label for="jornada1" class="form-label">Jornada</label>
                <input type="text" name="jornada1" id="jornada1" class="form-control" readonly>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group">
                <label for="tplaza1" class="form-label">Tipo plaza</label>
                <input type="text" name="tplaza1" id="tplaza1" class="form-control" readonly>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group">
                <label for="motivo1" class="form-label">Motivo Traslado</label>
                <input type="text" name="motivo1" id="motivo1" class="form-control" readonly>
              </div>
            </div>
          </div>

          <!-- SECCIÓN FINAL -->
          <div class="row row-cols-sm-0 row-cols-md-5 g-3 shadow-lg p-3 mb-3 bg-white rounded">
            <div class="col-sm-6">
              <div class="form-group">
                <label for="tprevio1" class="form-label">Traslados temporales previos o promociones</label>
                <textarea name="tprevio1" id="tprevio1" class="form-control" readonly></textarea>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group">
                <label for="concepto1" class="form-label">Concepto contratación</label>
                <textarea name="concepto1" id="concepto1" class="form-control" readonly></textarea>
              </div>
            </div>

            <div class="d-flex align-items-center gap-3">
              <div class="form-check d-flex align-items-center">
                <input class="form-check-input" type="checkbox" value="1" id="teletra1" name="teletra1" disabled>
                <label class="form-check-label ms-2 mb-0" for="teletra1">Teletrabajo?</label>
              </div>

              <div class="d-flex align-items-center">
                <label for="estado1" class="form-label me-2 mb-0" style="font-size:0.95rem;">Estado</label>
                <select class="form-select" name="estado1" id="estado1" style="width:160px; text-transform:capitalize; font-size:0.9rem;" required>
                <option value="">Selecciones Estado</option>  
                <option value="C">Proceso</option>
                  <option value="R">Rechazado</option>
                </select>
              </div>
            </div>
          </div>

          <!-- BOTONES -->
          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" id="btnGuardarEstado" class="btn btn-sm btn-primary d-none">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const selectEstado = document.getElementById("estado1");
  const btnGuardar = document.getElementById("btnGuardarEstado");

  // Guarda el estado original cuando se abre la modal
  let estadoOriginal = "";

  // Cuando se muestra la modal
  const modal = document.getElementById("ecompletamodal");
  modal.addEventListener("show.bs.modal", () => {
    estadoOriginal = selectEstado.value;
    btnGuardar.classList.add("d-none"); // Oculta el botón al abrir
  });

  // Detecta cambios en el select
  selectEstado.addEventListener("change", () => {
    if (selectEstado.value !== estadoOriginal) {
      btnGuardar.classList.remove("d-none"); // Mostrar si cambió
    } else {
      btnGuardar.classList.add("d-none"); // Ocultar si vuelve al original
    }
  });
});
</script>


<!-- Fin edit completar --->

<!-- Modal fin proceso -->

<div class="modal fade" id="finalizarmodal" tabindex="-1" aria-labelledby="finalizarmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="finalizarmodalLabel">Resultado Final</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="" action="aprobarconvfinal.php" method="POST">

           <input type="hidden" id="ids" name="ids">
           <input type="hidden" id="cedula" name="cedula">
           <input type="hidden" id="correo" name="correo">
           <input type="hidden" id="ncargon" name="ncargon">
           <input type="hidden" id="ac" name="ac">


           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">

                  <div class="col-sm-2 col-sm-offset-1">
                    <div class="form-group">
                      <label for="codigo" class="form-label">Codigo</label>
                      <input type="text" name="codigocol" id="codigocol" class="form-control" readonly>
                    </div>
                  </div>

                  <div class="col-sm-7 col-sm-offset-1">
                    <div class="form-group">
                      <label for="nombre" class="form-label">Nombre</label>
                      <input type="text" name="nombrecol" id="nombrecol" class="form-control" style="text-transform: capitalize;" readonly>
                    </div>
                  </div>
           </div>


           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
                <div class="col-sm-9 col-sm-offset-1">
                    <div class="form-group">
                            <label class="form-label">Resultado</label>
                            <select class="form-control" name="resultado" id="resultado" style="text-transform: capitalize; font-size:75%;" required>
                              <option value="">Seleccione resultado</option>
                              <option value="A">Aprobado</option>
                              <option value="R">Rechazado</option>
                            </select>
                    </div>
                </div>            
           </div>

           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
                <div class="col-sm-9 col-sm-offset-1">
                    <div class="form-group">
                            <label class="form-label">Link documentación</label>
                            <input type="text" name="link" id="link" class="form-control" style="text-transform: capitalize;" required>
                    </div>
                </div>            
           </div>

  

           <div class="row row-cols-sm-0 row-cols-md-5 g-3  shadow-lg p-3 mb-3 bg-white rounded">
                <div class="col-sm-12 col-sm-offset-1">
                    <div class="form-group">
                            <label class="form-label">Observación Final</label>
                            <textarea class="form-control" name="resfinal"
                                id="resfinal" style="width: 100%" maxlength="200" oninput="actualizarContador();"></textarea>
                                <p style="font-size: 12px;"><font color="#050eb0">Caracteres restantes: <span id="contador2">200</span></font></p>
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

<!-- Fin fin proceso --->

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
                    <input class="form-check-input" type="checkbox" value="1" id="retro" name="retro">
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
                  <button type="submit" class="btn  btn-sm btn-primary">Guardar</button>
                </div>

        </form>
      </div>
      <div class="modal-footer"></div>
    </div>
  </div>
</div>

<!-- Fin ver fin proceso --->
