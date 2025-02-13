

<?php

include("conecta.php");

$resultcg = $conexion ->query("SELECT j.idj idcg,concat(j.descripcion,' - ', j1.descripcion) AS cargo
                                 FROM jeranquia j
                                INNER JOIN jeranquia j1 ON j.referencia = j1.idj
                                WHERE j.tipo = 5
                                ORDER BY  j.descripcion asc");


$resultsic= $conexion -> query("SELECT codigo,nombres FROM colaboradores WHERE cargo = 540 ORDER BY nombres ASC");
$resultac= $conexion -> query("SELECT cedula,nombres FROM colaboradores WHERE jefe = 35837 ORDER BY nombres ASC");



?>

<!-- Modal aprobar -->

<div class="modal fade" id="apobarmodal" tabindex="-1" aria-labelledby="aprobarmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="aprobarmodalLabel">Aprobar solicitud</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="" action="aprobarconv.php" method="POST">

           <input type="hidden" id="codigo" name="codigo">
           <input type="hidden" name="tipo" value="A">

           <div class="row">
              <div class="col-sm-12 col-sm-offset-1">
                  <div class="mb-6">
                    <label class="form-label">Analista selección</label>
                    <select class="form-control" name="analista" id="analista" >
                      <option value="">Seleccione</option>
                      <?php while($row2 = $resultsic->fetch_assoc()){ ?>
                      <option value="<?php echo $row2['codigo']; ?>"><?php echo $row2['nombres']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
              </div>
           </div>
           <br>
           <div class="row">
              <div class="col-sm-12 col-sm-offset-1">
                  <div class="mb-6">
                    <label class="form-label">Analista contratación</label>
                    <select class="form-control" name="analistac" id="analistac" >
                      <option value="">Seleccione</option>
                      <?php while($rowac = $resultac->fetch_assoc()){ ?>
                      <option value="<?php echo $rowac['cedula']; ?>"><?php echo $rowac['nombres']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
              </div>
           </div>
           <br>
           <div class="row">
                <div class="col-sm-12 col-sm-offset-1">
                    <div class="form-group">
                        <div class="mb-6">
                            <label class="form-label">Observación</label>
                            <textarea class="form-control  text-uppercase" name="motivo"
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

<!-- Modal rechazar -->

<div class="modal fade" id="rechazamodal" tabindex="-1" aria-labelledby="rechazamodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="rechazamodalLabel">Rechazar solicitud</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="" action="aprobarconv.php" method="POST">

           <input type="hidden" id="codigo" name="codigo">
           <input type="hidden" name="tipo" value="R">

           <div class="row">
                <div class="col-sm-12 col-sm-offset-1">
                    <div class="form-group">
                        <div class="mb-6">
                            <label class="form-label">Observación</label>
                            <textarea class="form-control  text-uppercase" name="motivo"
                                id="motivo" style="width: 100%" maxlength="200" oninput="actualizarContador();"></textarea>
                                <p style="font-size: 12px;"><font color="#050eb0">Caracteres restantes: <span id="contador1">200</span></font></p>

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


<!-- Fin rechazar --->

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
                  <input type="text" name="nombre" id="nombre" class="form-control" style="text-transform: capitalize;" readonly>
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
                  <input type="text" name="req" id="req" class="form-control" required>
                </div>
              </div>

              <div class="col-sm-5 col-sm-offset-1">
                <div class="form-group">
                  <label class="form-label">Cargo</label>
                  <select class="form-control" name="cargo" id="cargo" style="text-transform: capitalize; font-size:75%;" required>
                      <option value="">Seleccione Cargo</option>    
                  <?php while($rowcg = $resultcg->fetch_assoc()){ ?>
                      <option value="<?php echo $rowcg ['idcg']; ?>"><?php echo $rowcg ['cargo']; ?></option>
                      <?php } ?>
                  </select>              
                </div>
              </div>

              <div class="col-sm-3 col-sm-offset-1">
                <div class="form-group">
                  <label for="salarion" class="form-label">Salario</label>
                  <input type="text" name="salarion" id="salarion" class="form-control" 
                   onchange="format(this)" onkeyup="format(this)" required>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                <div class="form-group">
                  <label for="jornada" class="form-label">Jornada</label>
                  <input type="text" name="jornada" id="jornada" class="form-control" required>
                </div>
              </div>

              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="tplaza" class="form-label">Tipo plaza</label>
                  <input type="text" name="tplaza" id="tplaza" class="form-control" required>
                </div>
              </div>

              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="motivo" class="form-label">Motivo Traslado</label>
                  <input type="text" name="motivo" id="motivo" class="form-control" required>
                </div>
              </div>

              <div class="col-sm-2 col-sm-offset-1">
                  <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="teletra" name="teletra">
                        <label class="form-check-label" for="teletra">
                          Teletrabajo?
                        </label>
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

              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="tplaza" class="form-label">Tipo plaza</label>
                  <input type="text" name="tplaza1" id="tplaza1" class="form-control" readonly>
                </div>
              </div>

              <div class="col-sm-6 col-sm-offset-1">
                <div class="form-group">
                  <label for="motivo" class="form-label">Motivo Traslado</label>
                  <input type="text" name="motivo1" id="motivo1" class="form-control" readonly>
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
