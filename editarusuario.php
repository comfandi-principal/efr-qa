<?php
date_default_timezone_set("America/Lima");
session_start();

include("conecta.php");
include("cruduser.php");

// Validación de sesión
if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit;
}

$row2 = [];

// Reiniciar punteros de resultados
@$resultdir->data_seek(0);
@$resultger->data_seek(0);
@$resultjef->data_seek(0);
@$resultcor->data_seek(0);
@$resultcg->data_seek(0);
@$resultjf->data_seek(0);
@$resultciu->data_seek(0);
@$resultmen->data_seek(0);

// =======================
// BÚSQUEDA POR CÓDIGO
// =======================
if (isset($_GET['filter'])) {

    $col = intval($_GET['filter']);

    if ($col > 0) {

        $sql = "SELECT 
                    c.codigo, c.cedula,c.nombres,
                    j4.idj AS idcar,j4.descripcion AS cargo,
                    j3.idj AS idcor,j3.descripcion AS coordinacion,
                    j2.idj AS idjef,j2.descripcion AS jefatura,
                    j1.idj AS idger,j1.descripcion AS gerencia,
                    j.idj AS iddir,j.descripcion AS direccion,
                    CASE c.estado WHEN 'A' THEN 'ACTIVO'
                                  WHEN 'I' THEN 'INACTIVO' END estado1,
                    c.estado,c.clave,c.tipo, 
                    c1.nombres AS njefe,c.jefe,c.aprobadorefr,
                    CASE c.tipo WHEN '0' THEN 'Usuario no Windows'
                                ELSE 'Usuario Windows' END AS ntipo,
                    cd.descripcion AS regional,c.correo,c.fingreso,
                    (SELECT DISTINCT(referencia) FROM menu WHERE id = c.menu) AS opmenu      
                FROM colaboradores c 
                LEFT JOIN jeranquia j ON c.direccion = j.idj
                LEFT JOIN jeranquia j1 ON c.gerencia = j1.idj
                LEFT JOIN jeranquia j2 ON c.jefatura = j2.idj
                LEFT JOIN jeranquia j3 ON c.coordinacion = j3.idj
                LEFT JOIN jeranquia j4 ON c.codcargo = j4.idj
                LEFT JOIN colaboradores c1 ON c.jefe = c1.codigo
                LEFT JOIN ciudad cd ON c.ciudad = cd.idc
                WHERE c.codigo = ?";

        $stmt = $conexion->prepare($sql);

        if (!$stmt) {
            die("Error en prepare: " . $conexion->error);
        }

        $stmt->bind_param("i", $col);
        $stmt->execute();
        $result2 = $stmt->get_result();
        $row2 = $result2->fetch_assoc();
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Somos EFR</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
  $(function(){

      $("#direccion").change(function(){
          $.post("gerenciadd.php",{idj:$(this).val()},function(data){
              $("#gerencia").html(data);
          });
      });

      $("#gerencia").change(function(){
          $.post("jefaturadd.php",{idj:$(this).val()},function(data){
              $("#jefatura").html(data);
          });
      });

      $("#jefatura").change(function(){
          $.post("coordinacionad.php",{idj:$(this).val()},function(data){
              $("#coordinacion").html(data);
          });
      });

  });
  </script>
</head>
<body>

<nav class="navbar navbar-light bg-light">
  <?php include('nav.php'); ?>
</nav>

<div class="container mt-4">

  <h4>Gestión de usuarios EFR</h4>
  <hr />

  <!-- Botón nuevo usuario -->
  <div class="row mb-3">
    <div class="col-auto">
      <a href="nuevousuario.php" class="btn btn-primary btn-sm">
        Nuevo Registro
      </a>
    </div>
  </div>

  <!-- Filtro -->
  <form method="GET" class="row g-2 mb-4">
    <div class="col-sm-3">
      <input type="text" id="filter" name="filter" class="form-control form-control-sm" placeholder="Buscar por código">
    </div>
    <div class="col-sm-2">
      <button class="btn btn-primary btn-sm">
        <i class="bi bi-search"></i> Buscar
      </button>
    </div>
  </form>

  <?php if (!empty($row2)) : ?>

  <!-- Información del usuario -->
  <div class="row mb-3">
    <div class="col-sm-2">
      <label class="form-label">Cédula</label>
      <input class="form-control form-control-sm" readonly value="<?= $row2['cedula'] ?>">
    </div>
    <div class="col-sm-3">
      <label class="form-label">Nombres</label>
      <input class="form-control form-control-sm" style="text-transform: capitalize; font-size:80%;" readonly value="<?= $row2['nombres'] ?>">
    </div>
    <div class="col-sm-3">
      <label class="form-label">Dirección</label>
      <input class="form-control form-control-sm" style="font-size:80%;" readonly value="<?= $row2['direccion'] ?>">
    </div>
    <div class="col-sm-3">
      <label class="form-label">Gerencia</label>
      <input class="form-control form-control-sm" style="font-size:80%;" readonly value="<?= $row2['gerencia'] ?>">
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-sm-3">
      <label class="form-label">Jefatura</label>
      <input class="form-control form-control-sm" style="font-size:80%;" readonly value="<?= $row2['jefatura'] ?>">
    </div>
    <div class="col-sm-3">
      <label class="form-label">Coordinación</label>
      <input class="form-control form-control-sm" style="font-size:80%;" readonly value="<?= $row2['coordinacion'] ?>">
    </div>
    <div class="col-sm-3">
      <label class="form-label">Cargo</label>
      <input class="form-control form-control-sm" style="font-size:80%;" readonly value="<?= $row2['cargo'] ?>">
    </div>
    <div class="col-sm-2">
      <label class="form-label">Estado</label>
      <input class="form-control form-control-sm" style="font-size:80%;" readonly value="<?= $row2['estado1'] ?>">
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-sm-3">
      <label class="form-label">Aprobador</label>
      <input class="form-control form-control-sm" style="text-transform: capitalize; font-size:105%;" readonly value="<?= $row2['njefe'] ?>">
    </div>
    <div class="col-sm-2">
      <label class="form-label">Tipo</label>
      <input class="form-control form-control-sm" readonly value="<?= $row2['ntipo'] ?>">
    </div>
    <div class="col-sm-2">
      <label class="form-label">Regional</label>
      <input class="form-control form-control-sm" readonly value="<?= $row2['regional'] ?>">
    </div>
    <div class="col-sm-4">
      <label class="form-label">Correo</label>
      <input class="form-control form-control-sm" readonly value="<?= $row2['correo'] ?>">
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-sm-3">
      <label class="form-label">Ingreso</label>
      <input class="form-control form-control-sm" readonly value="<?= $row2['fingreso'] ?>">
    </div>
    <div class="col-sm-3">
      <label class="form-label">Menú</label>
      <input class="form-control form-control-sm" readonly value="<?= $row2['opmenu'] ?>">
    </div>
  </div>

  <!-- Administración y aprobación -->
  <div class="row mb-4">
    <div class="col-sm-3 form-check">
      <input type="checkbox"  class="form-check-input" disabled <?= $row2['clave']==1 ? "checked" : "" ?>>
      <label class="form-check-label">Usuario administrador EFR</label>
    </div>
    <div class="col-sm-3 form-check">
      <input type="checkbox"  class="form-check-input" disabled <?= $row2['aprobadorefr']==2 ? "checked" : "" ?>>
      <label class="form-check-label">Usuario aprobador</label>
    </div>
  </div>

  <!-- Botón editar -->
  <div class="row justify-content-center">
    <div class="col-auto">
      <a href="#" 
         class="btn btn-primary btn-sm" 
         data-bs-toggle="modal"
         data-bs-target="#editarmodal"
         data-bs-codigo="<?= $row2['codigo'] ?>">
        Editar
      </a>
    </div>
  </div>

  <?php endif; ?>

</div>

<!-- =======================================
     MODAL EDITAR USUARIO
======================================= -->
<?php include("modal_editarusuario.php"); ?>

<script>
// ========================================
// LLENAR MODAL AUTOMÁTICAMENTE
// ========================================
document.addEventListener("DOMContentLoaded",()=>{
  const editmodal=document.getElementById("editarmodal");

  editmodal.addEventListener("shown.bs.modal",e=>{
      let button=e.relatedTarget;
      let cod=button.getAttribute("data-bs-codigo");

      let fd=new FormData();
      fd.append("codigo",cod);

      fetch("consedicargo.php",{method:"POST",body:fd})
      .then(res=>res.json())
      .then(data=>{

        editmodal.querySelector("#codigo").value=data.codigo;
        editmodal.querySelector("#cedula").value=data.cedula;
        editmodal.querySelector("#nombres").value=data.nombres;
        editmodal.querySelector("#direccion").value=data.iddir;
        editmodal.querySelector("#gerencia").value=data.idger;
        editmodal.querySelector("#jefatura").value=data.idjef;
        editmodal.querySelector("#coordinacion").value=data.idcor;
        editmodal.querySelector("#cargo").value=data.idcar;

        editmodal.querySelector("#aprobador").value=data.jefe;

        editmodal.querySelector("#estado").value=data.estado;
        editmodal.querySelector("#tipo").value=data.tipo;
        editmodal.querySelector("#ciudad").value=data.idc;

        editmodal.querySelector("#ingreso").value=data.fingreso;
        editmodal.querySelector("#correo").value=data.correo;
        editmodal.querySelector("#menu").value=data.menu;

        editmodal.querySelector("#password").value=data.contrasena;

        editmodal.querySelector("#adminefr").checked=(data.clave==1);
        editmodal.querySelector("#aprob").checked=(data.aprobadorefr==2);

      })
      .catch(err=>console.log(err));
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
