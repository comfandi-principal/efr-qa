<?php
include('conecta.php');
$id = $_POST['id'] ?? 0;
$tipo = $_POST['tipo'] ?? '';

if (!$id || !$tipo) {
    echo "<div class='alert alert-danger'>Faltan parámetros</div>";
    exit;
}

// Obtener datos del registro
$sql = "SELECT * FROM jeranquia WHERE idj = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "<div class='alert alert-danger'>Registro no encontrado</div>";
    exit;
}

// Obtener todas las direcciones (para selects)
$direcciones = $conexion->query("SELECT idj, descripcion FROM jeranquia WHERE tipo = 1 ORDER BY descripcion ASC");

// Construir formulario según el tipo
switch ($tipo) {
    case 'direccion':
        echo "<input type='hidden' id='edit_id' value='$id'>
              <div class='form-group'>
                  <label for='edit_nombre_direccion'>Nombre de la Dirección</label>
                  <input type='text' class='form-control' id='edit_nombre_direccion' 
                         value='" . htmlspecialchars($row['descripcion']) . "'>
              </div>";
        break;
        
    case 'gerencia':
        // Obtener gerencias de la dirección actual
        $gerencias = $conexion->query("SELECT idj, descripcion FROM jeranquia 
                                      WHERE tipo = 2 AND referencia = {$row['referencia']} 
                                      ORDER BY descripcion ASC");
        
        echo "<input type='hidden' id='edit_id' value='$id'>
              <div class='form-group'>
                  <label for='edit_direccion_gerencia'>Dirección</label>
                  <select class='form-control' id='edit_direccion_gerencia'>
                      <option value=''>Seleccione una dirección</option>";
        
        while ($dir = $direcciones->fetch_assoc()) {
            $selected = ($dir['idj'] == $row['referencia']) ? 'selected' : '';
            echo "<option value='{$dir['idj']}' $selected>{$dir['descripcion']}</option>";
        }
        
        echo "</select>
              </div>
              <div class='form-group'>
                  <label for='edit_nombre_gerencia'>Nombre de la Gerencia</label>
                  <input type='text' class='form-control' id='edit_nombre_gerencia' 
                         value='" . htmlspecialchars($row['descripcion']) . "'>
              </div>";
        break;
        
    case 'jefatura':
        // Obtener la dirección y gerencia actuales para la jefatura
        $gerenciaActual = $conexion->query("SELECT idj, referencia FROM jeranquia WHERE idj = {$row['referencia']}")->fetch_assoc();
        $direccionActualId = $gerenciaActual['referencia'];
        
        echo "<input type='hidden' id='edit_id' value='$id'>
              <div class='hierarchy-container'>
                  <div class='hierarchy-item'>
                      <div class='form-group'>
                          <label for='edit_direccion_jefatura'>Dirección</label>
                          <select class='form-control' id='edit_direccion_jefatura'>
                              <option value=''>Seleccione una dirección</option>";
        
        $direcciones->data_seek(0);
        while ($dir = $direcciones->fetch_assoc()) {
            $selected = ($dir['idj'] == $direccionActualId) ? 'selected' : '';
            echo "<option value='{$dir['idj']}' $selected>{$dir['descripcion']}</option>";
        }
        
        echo "</select>
                  </div>
              </div>
              <div class='hierarchy-item'>
                  <div class='form-group'>
                      <label for='edit_gerencia_jefatura'>Gerencia</label>
                      <select class='form-control' id='edit_gerencia_jefatura'>
                          <option value=''>Seleccione una gerencia</option>";
        
        // Cargar gerencias de la dirección actual
        $gerencias = $conexion->query("SELECT idj, descripcion FROM jeranquia 
                                      WHERE tipo = 2 AND referencia = $direccionActualId 
                                      ORDER BY descripcion ASC");
        while ($ger = $gerencias->fetch_assoc()) {
            $selected = ($ger['idj'] == $row['referencia']) ? 'selected' : '';
            echo "<option value='{$ger['idj']}' $selected>{$ger['descripcion']}</option>";
        }
        
        echo "</select>
                  </div>
              </div>
          </div>
          <div class='form-group'>
              <label for='edit_nombre_jefatura'>Nombre de la Jefatura</label>
              <input type='text' class='form-control' id='edit_nombre_jefatura' 
                     value='" . htmlspecialchars($row['descripcion']) . "'>
          </div>";
        break;
        
    case 'coordinacion':
        // Obtener la jerarquía completa de la coordinación
        $jefaturaActual = $row['referencia'] ? $conexion->query("SELECT idj, referencia FROM jeranquia WHERE idj = {$row['referencia']}")->fetch_assoc() : null;
        $gerenciaActualId = $jefaturaActual ? $jefaturaActual['referencia'] : null;
        $direccionActualId = $gerenciaActualId ? $conexion->query("SELECT referencia FROM jeranquia WHERE idj = $gerenciaActualId")->fetch_assoc()['referencia'] : null;
        
        echo "<input type='hidden' id='edit_id' value='$id'>
              <div class='hierarchy-container'>
                  <div class='hierarchy-item'>
                      <div class='form-group'>
                          <label for='edit_direccion_coordinacion'>Dirección</label>
                          <select class='form-control' id='edit_direccion_coordinacion'>
                              <option value=''>Seleccione una dirección</option>";
        
        $direcciones->data_seek(0);
        while ($dir = $direcciones->fetch_assoc()) {
            $selected = ($dir['idj'] == $direccionActualId) ? 'selected' : '';
            echo "<option value='{$dir['idj']}' $selected>{$dir['descripcion']}</option>";
        }
        
        echo "</select>
                  </div>
              </div>
              <div class='hierarchy-item'>
                  <div class='form-group'>
                      <label for='edit_gerencia_coordinacion'>Gerencia</label>
                      <select class='form-control' id='edit_gerencia_coordinacion'>
                          <option value=''>Seleccione una gerencia</option>";
        
        if ($direccionActualId) {
            $gerencias = $conexion->query("SELECT idj, descripcion FROM jeranquia 
                                          WHERE tipo = 2 AND referencia = $direccionActualId 
                                          ORDER BY descripcion ASC");
            while ($ger = $gerencias->fetch_assoc()) {
                $selected = ($ger['idj'] == $gerenciaActualId) ? 'selected' : '';
                echo "<option value='{$ger['idj']}' $selected>{$ger['descripcion']}</option>";
            }
        }
        
        echo "</select>
                  </div>
              </div>
              <div class='hierarchy-item'>
                  <div class='form-group'>
                      <label for='edit_jefatura_coordinacion'>Jefatura</label>
                      <select class='form-control' id='edit_jefatura_coordinacion'>
                          <option value=''>Seleccione una jefatura</option>";
        
        if ($gerenciaActualId) {
            $jefaturas = $conexion->query("SELECT idj, descripcion FROM jeranquia 
                                          WHERE tipo = 3 AND referencia = $gerenciaActualId 
                                          ORDER BY descripcion ASC");
            while ($jef = $jefaturas->fetch_assoc()) {
                $selected = ($jef['idj'] == $row['referencia']) ? 'selected' : '';
                echo "<option value='{$jef['idj']}' $selected>{$jef['descripcion']}</option>";
            }
        }
        
        echo "</select>
                  </div>
              </div>
          </div>
          <div class='form-group'>
              <label for='edit_nombre_coordinacion'>Nombre de la Coordinación</label>
              <input type='text' class='form-control' id='edit_nombre_coordinacion' 
                     value='" . htmlspecialchars($row['descripcion']) . "'>
          </div>";
        break;
        
    default:
        echo "<div class='alert alert-danger'>Tipo no válido</div>";
}
?>