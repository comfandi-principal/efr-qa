<!-- <?php
/* $post = $_POST;

echo '<pre>';
var_dump($_POST);

foreach ($_POST['beneficiarios'] as $beneficiarios) {
    echo $beneficiarios['nombre'] . ', ';
    echo $beneficiarios['parentesco'] . ', ';
    echo $beneficiarios['documento'] . ', ';
}
echo '</pre>'; */
/* echo '<pre>';
foreach ($post as $posts) {
    var_dump($posts);
}
echo '</pre>'; */
?> -->

<?php
// Configuración inicial
date_default_timezone_set("America/Lima");
session_start();

// Verificación de sesión (simulada)
if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit;
}

$mensaje = '';
$cabeceras = [];
$datos = [];

// Procesar archivo CSV cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo_csv'])) {
    if ($_FILES['archivo_csv']['error'] === UPLOAD_ERR_OK) {
        $ruta_temporal = $_FILES['archivo_csv']['tmp_name'];
        
        // Verificar extensión
        $extension = pathinfo($_FILES['archivo_csv']['name'], PATHINFO_EXTENSION);
        if (strtolower($extension) !== 'csv') {
            $mensaje = 'Error: El archivo debe ser CSV';
        } else {
            // Procesar el archivo
            if (($handle = fopen($ruta_temporal, "r")) !== false) {
                // Leer cabeceras
                $cabeceras = fgetcsv($handle, 0, ";");
                
                // Validar cabeceras esperadas
                $cabeceras_esperadas = ['codigo', 'cedula', 'nombre', 'cargo', 'direccion', 'gerencia', 'jefatura', 'coordinacion', 'codigo lider', 'contrasena', 'correo'];
                if ($cabeceras !== $cabeceras_esperadas) {
                    $mensaje = 'Error: Las cabeceras del CSV no coinciden con el formato esperado';
                } else {
                    // Leer contenido
                    while (($fila = fgetcsv($handle, 0, ";")) !== false) {
                        $datos[] = $fila;
                    }
                    $mensaje = 'Archivo procesado correctamente. Filas leídas: ' . count($datos);
                }
                fclose($handle);
            } else {
                $mensaje = 'Error al abrir el archivo CSV';
            }
        }
    } else {
        $mensaje = 'Error en la carga del archivo: ' . $_FILES['archivo_csv']['error'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga de CSV</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .mensaje { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .exito { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Cargar archivo CSV</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="archivo_csv" accept=".csv" required>
            <button type="submit">Cargar CSV</button>
        </form>

        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo strpos($mensaje, 'Error') === false ? 'exito' : 'error'; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($cabeceras) && !empty($datos)): ?>
            <h3>Datos del CSV</h3>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($cabeceras as $cabecera): ?>
                                <th><?php echo htmlspecialchars($cabecera); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datos as $fila): ?>
                            <tr>
                                <?php foreach ($fila as $valor): ?>
                                    <td><?php echo htmlspecialchars($valor); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>