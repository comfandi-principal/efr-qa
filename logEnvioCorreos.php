<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set("America/Lima");
session_start();

require_once("conecta.php");
require_once('Actions/Crud_EnvioCorreo.php');

$crud = new CrudLogEnvioCorreo($conexion);

$listaIntentos = $crud->listarTodo();

$rol = $_SESSION['rol'];

if ($rol == 2) {
    ?>

    <!doctype html>
    <html lang="es">

    <head>
        <meta charset="utf-8" />
        <link rel="icon" type="image/png" href="assets/img/logoefr.png">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <title>Somos EFR | Log de Envío de Correos</title>
        <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
        <meta name="viewport" content="width=device-width" />
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
        <!-- CSS Files -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
        <link href="assets/css/gsdk-bootstrap-wizard.css" rel="stylesheet" />
        <link href="assets/css/main.css" rel="stylesheet" />
    </head>

    <body>
        <nav class="navbar navbar-default navbar-fixed-top">
            <?php include('nav.php'); ?>
        </nav>
        <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg')" width="100%"
            height="100%">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8 col-sm-offset-2">
                        <div class="wizard-container">
                            <div class="card wizard-card" data-color="blue" id="wizard">
                                <div class="card-header">
                                    <h3><i class="fa-solid fa-folder-open"></i>&nbsp;Log de envío de correos</h3>
                                    <p class="mb-0">Registro de correos enviados para colaboradores creados</p>
                                </div>

                                <div class="card-body">
                                    <div class="mb-4">
                                        <div>
                                            <div class="table-responsive mb-3" id="previewTableContainer">
                                                <table class="preview-table">
                                                    <tbody>
                                                        <tr>
                                                            <th style="text-align: center !important">codigo</th>
                                                            <th style="text-align: center !important">cedula</th>
                                                            <th style="text-align: center !important">nombres</th>
                                                            <th style="text-align: center !important">cargo</th>
                                                            <th style="text-align: center !important">fecha</th>
                                                            <th style="text-align: center !important">estado</th>
                                                            <th style="text-align: center !important">detalle</th>
                                                        </tr>
                                                    </tbody>
                                                    <?php
                                                    foreach ($listaIntentos as $intentos):
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <?php echo $intentos['codigo'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['cedula'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['nombres'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['cargo'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['fecha_envio'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['estado_envio'] == 'Enviado' ? "<span class ='text-success'>Enviado</span>"
                                                                    : "<span class ='text-danger'>Fallido</span>"
                                                                    ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $intentos['detalle'] ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach ?>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="btn-container">
                                        <a href="logEnvioCorreos_Descarga.php">
                                            <button class="btn btn-upload">
                                                <i class="fas fa-downlod me-2"></i>&nbsp;Descargar informe
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
    <?php
} else {
    header('location: login.php');
}
?>