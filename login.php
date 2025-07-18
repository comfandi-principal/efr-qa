<?php
session_start();
error_reporting(0);
include("conecta.php");
include("csrf.php");
unset($_SESSION['rol']);

$r = isset($_GET['r']) ? (int)$_GET['r'] : 0;
$cr = isset($_SESSION['cr']) ? htmlspecialchars($_SESSION['cr'], ENT_QUOTES, 'UTF-8') : '';
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Somos EFR Ingresar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Google Fonts + Bootstrap 5.3 -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <link rel="icon" href="assets/img/logoefr.png" type="image/png">

  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Outfit', sans-serif;
      background: url('assets/img/login.jpg') no-repeat center center fixed;
      background-size: cover;
    }

    .overlay {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.6);
      z-index: 0;
    }

    .login-container {
      position: relative;
      z-index: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100%;
    }

    .login-card {
      background: white;
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      padding: 2rem;
      width: 100%;
      max-width: 420px;
    }

    .login-card h3 {
      font-weight: 600;
      margin-bottom: 1.5rem;
    }

    .form-control::placeholder {
      color: #aaa;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }
  </style>

<style>
      .tooltip-inner {
        background-color: #003DA5; 
        color: #ffffff;   
        font-family: 'Outfit', sans-serif;
        border-top-right-radius: 0.70rem;    
        border-top-left-radius: 0;
        border-bottom-left-radius: 0.70rem; 
        border-bottom-right-radius: 0;
        max-width: 350px;
        text-align: left;
        padding: 0.75rem;
        font-size: 0.9rem;
      }
    </style>
</head>

<body>
<div class="overlay"></div>

<?php if ($r === 1): ?>
<script>
Swal.fire({ icon: 'error', title: 'Inicio de sesión', text: 'Usuario: cédula. Contraseña: la de Windows.' });
</script>
<?php elseif ($r === 2): ?>
<script>
Swal.fire({ icon: 'error', title: 'Inicio de sesión', text: 'Contraseña asignada. Usuario: cédula.', footer: '<a href="recuperarclave.php">¿Olvidaste tu contraseña?</a>' });
</script>
<?php elseif ($r === 3): ?>
<script>
Swal.fire({ icon: 'error', title: 'Usuario incorrecto', text: 'El login ingresado no existe.' });
</script>
<?php elseif ($r === 4): ?>
<script>
Swal.fire({ icon: 'info', title: 'Contraseña actualizada', text: 'Ingrese con su nueva clave.' });
</script>
<?php elseif ($r === 5): ?>
<script>
Swal.fire({ icon: 'error', title: 'Contraseña incorrecta', text: 'Vuelve a intentarlo.' });
</script>
<?php elseif ($r === 6 && $cr): ?>
<script>
Swal.fire({ icon: 'info', text: 'La contraseña fue enviada a: <?php echo $cr; ?>' });
</script>
<?php endif; ?>

<div class="login-container">
  <div class="login-card">
    <h3 class="text-center text-primary">Sistema de Gestión efr</h3>

    <form method="POST" action="ingreso.php" autocomplete="off">
      <div class="mb-3">
        <label for="login" class="form-label">Usuario</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" class="form-control" id="login" name="login" required placeholder="Número de cédula">
        </div>
      </div>

      <div class="mb-3">
        <label for="clave" class="form-label">Contraseña</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control" id="clave" name="clave" required placeholder="Contraseña">
        </div>
      </div>

      <input type="hidden" name="token" value="<?php echo csrf::getTokenCSRF(); ?>">

      <button class="btn btn-primary w-100" type="submit">Ingresar</button>
    </form>

    <div class="text-center mt-3">
      <a href="https://softlandsql.com/AtgCOMFANDI/www/com.aspsolutions.gwtjforms.GWTJForms/GWTJForms.html?cn=com.atg.form.rhiniatg&war=AtgCOMFANDI"
         class="btn btn-outline-secondary btn-sm" target="_blank"
         data-bs-toggle="tooltip"
         data-bs-html="true"
         data-bs-placement="top"
         data-bs-title="Aquí podras descargar los siguientes certificados<ul><li>Laboral</li><li>Ingresos y retenciones</li><li>Desprendible de pago</li></ul>">
         Descargar documentos laborales
      </a>
    </div>

    <div class="text-center mt-2">
      <a href="index.html" class="btn btn-link text-decoration-none">
      <i class="bi bi-arrow-left-circle"></i> Volver al inicio
    </a>
</div>
  </div>
</div>

<script>
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.map(function (el) {
        return new bootstrap.Tooltip(el);
      });
</script>

</body>
</html>
