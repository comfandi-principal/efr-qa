<?php
require_once __DIR__ . '/../Models/LogEnvioCorreo.php';
require_once __DIR__ . '/../Models/Colaborador.php';
require_once __DIR__ . '/../conecta.php';
require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';
require_once __DIR__ . '/../PHPMailer/Exception.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailService
{
    private $conexion;
    private $mailer;
    private $colaCorreos = [];
    private $maxReintentos = 3;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
        $this->inicializarMailer();
    }

    // ============== Para Producción ===================

    /* private function inicializarMailer()
    {
        $this->mailer = new PHPMailer(true);
        $this->mailer->SMTPDebug = 0;
        $this->mailer->CharSet = 'UTF-8';
        $this->mailer->Encoding = 'base64';
        $this->mailer->isSMTP();
        $this->mailer->Host = '10.5.100.18';
        $this->mailer->SMTPAuth = false;
        $this->mailer->setFrom('gestionefr@comfandi.com.co', 'Somos efr', true);
        $this->mailer->isHTML(true);
        $this->mailer->AllowEmpty = false;
    } */

    // ============== Para Pruebas ===================

    private function inicializarMailer()
    {
        $this->mailer = new PHPMailer(true);
        $this->mailer->SMTPDebug = 3;
        $this->mailer->CharSet = 'UTF-8';
        $this->mailer->Encoding = 'base64';
        $this->mailer->Debugoutput = 'error_log';
        $this->mailer->isSMTP();
        $this->mailer->Host = 'smtp.gmail.com';
        $this->mailer->Port = 587;
        $this->mailer->SMTPSecure = 'tls';
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = 'camilo.quirogam@gmail.com'; // Poner email (gmail) 
        $this->mailer->Password = 'rsfh bsbl ottb kevs'; // Contraseña de aplicación (configurar en gmail)
        $this->mailer->setFrom('gestionefr@comfandi.com.co', 'Somos efr', true);
        $this->mailer->isHTML(true);
        $this->mailer->AllowEmpty = false;
    }


    public function agregarACola(Colaborador $colaborador, $contrasenaClara)
    {
        $this->colaCorreos[] = [
            'colaborador' => $colaborador,
            'contrasena_clara' => $contrasenaClara,
            'intentos' => 0
        ];
    }

    public function procesarCola()
    {
        $resultados = [];

        foreach ($this->colaCorreos as &$item) {
            $enviado = false;
            $error = '';

            for ($intento = 1; $intento <= $this->maxReintentos; $intento++) {
                try {
                    $enviado = $this->enviarCorreoIndividual(
                        $item['colaborador'],
                        $item['contrasena_clara']
                    );

                    if ($enviado) {
                        $resultados[] = [
                            'codigo' => $item['colaborador']->getCodigo(),
                            'email' => $item['colaborador']->getCorreo(),
                            'estado' => 'Enviado',
                            'intentos' => $intento
                        ];
                        break;
                    }
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }

                // Esperar 2 segundos entre reintentos
                sleep(2);
            }

            if (!$enviado) {
                $resultados[] = [
                    'codigo' => $item['colaborador']->getCodigo(),
                    'email' => $item['colaborador']->getCorreo(),
                    'estado' => 'Fallido',
                    'intentos' => $this->maxReintentos,
                    'error' => $error
                ];
            }
        }

        return $resultados;
    }

    public function enviarCorreoIndividual(Colaborador $colaborador, $contrasenaClara)
    {
        $email = $colaborador->getCorreo();
        $codigoUsuario = $colaborador->getCodigo();

        // Validar dominio permitido
        $dominio = $this->obtenerDominio($email);
        if (!in_array($dominio, ['comfandi.com.co', 'comfandi.edu.co', 'gmail.com'])) { // añadir 'gmail.com' para pruebas
            $this->registrarLog($codigoUsuario, $email, 'Fallido', 'Dominio no permitido: ' . $dominio);
            return false;
        }

        // Verificar si el usuario existe (validación adicional)
        if (!$this->usuarioExiste($codigoUsuario)) {
            $this->registrarLog($codigoUsuario, $email, 'Fallido', 'Usuario no existe en base de datos');
            return false;
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Bienvenida a la plataforma de gestión de beneficios efr';

            // Seleccionar plantilla según dominio
            if ($dominio == 'comfandi.com.co') {
                $this->mailer->Body = $this->plantillaComfandi($colaborador);
            } else {
                $this->mailer->Body = $this->plantillaComfandiEdu($colaborador, $contrasenaClara);
            }

            $this->mailer->send();
            $this->registrarLog($codigoUsuario, $email, 'Enviado', '');
            return true;

        } catch (Exception $e) {
            $errorMsg = $e->getMessage();
            $this->registrarLog($codigoUsuario, $email, 'Fallido', $errorMsg);
            throw new Exception($errorMsg);
        }
    }

    private function plantillaComfandi(Colaborador $colaborador)
    {
        $nombre = htmlspecialchars($colaborador->getNombres(), ENT_QUOTES, 'UTF-8');
        $bodyMail = file_get_contents(__DIR__ . '/../Helpers/mailComfandiTemplate.html');
        if ($bodyMail === false) {
        error_log("Error: No se pudo cargar la plantilla mailComfandiTemplate.html");
        return "Error: Plantilla no encontrada"; // Mensaje de fallback
    }
        $bodyMail = str_replace('{{nombre}}', $nombre, $bodyMail);

        return $bodyMail;
    }

    private function plantillaComfandiEdu(Colaborador $colaborador, $contrasenaClara)
    {
        /* $nombre = $colaborador->getNombres();
        $cedula = $colaborador->getCedula(); */
        /* return "<!DOCTYPE html>
                <html>
                <head>
                    <meta http-equiv=\"Content-Type\" content=\"text/html; charset=UTF-8\">
                </head>
                <body>
                    <p>Estimado $nombre,</p>
                    <p>Te damos la Bienvenida a la plataforma gestión de beneficios efr en la cual podrás gestionar las medidas que Comfandi tiene para ti, a continuación te indicamos cómo acceder:</p>
                    <p><strong>Usuario:</strong> $cedula</p>
                    <p><strong>Contraseña:</strong> $contrasenaClara</p>
                    <p>Te compartimos el <a href='https://comfandi.edu.co/instructivo.pdf'>instructivo</a> para realizar la solicitud de medidas.</p>
                    <p>Quedamos atentos,</p>
                </body>
                </html>"; */
        $nombre = htmlspecialchars($colaborador->getNombres(), ENT_QUOTES, 'UTF-8');
        $cedula = htmlspecialchars($colaborador->getCedula(), ENT_QUOTES, 'UTF-8');
        $contrasenaClara = htmlspecialchars($contrasenaClara, ENT_QUOTES, 'UTF-8');

        $bodyMail = file_get_contents(__DIR__ . '/../Helpers/mailComfandiTemplateEdu.html');
        if ($bodyMail === false) {
        error_log("Error: No se pudo cargar la plantilla mailComfandiTemplateEdu.html");
        return "Error: Plantilla no encontrada"; // Mensaje de fallback
    }
        $bodyMail = str_replace('{{nombre}}', $nombre, $bodyMail);
        $bodyMail = str_replace('{{cedula}}', $cedula, $bodyMail);
        $bodyMail = str_replace('{{contrasenaClara}}', $contrasenaClara, $bodyMail);
        return $bodyMail;
    }

    private function obtenerDominio($email)
    {
        $partes = explode('@', $email);
        return count($partes) > 1 ? end($partes) : '';
    }

    public function usuarioExiste($codigoUsuario)
    {
        $count = 0;

        $query = "SELECT COUNT(*) FROM colaboradores WHERE codigo = ?";
        $stmt = $this->conexion->prepare($query);

        if (!$stmt) {
            error_log("Error preparando consulta: " . $this->conexion->error);
            return false;
        }

        $stmt->bind_param("s", $codigoUsuario);

        if (!$stmt->execute()) {
            error_log("Error ejecutando consulta: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $stmt->store_result();
        $stmt->bind_result($count);
        $stmt->fetch();

        $stmt->close();

        error_log("UsuarioExiste: codigoUsuario=$codigoUsuario, count=$count");

        return $count > 0; // Para pruebas colocar: return true; | Producción return $count > 0;
    }

    private function registrarLog($codigoUsuario, $emailDestino, $estado, $detalleError)
    {
        $log = new LogEnvioCorreo();
        $log->setCodigoUsuario($codigoUsuario);
        $log->setEmailDestino($emailDestino);
        $log->setFechaHora(date('Y-m-d H:i:s'));
        $log->setEstado($estado);
        $log->setDetalleError($detalleError);

        $this->guardarLogBD($log);
    }

    private function guardarLogBD(LogEnvioCorreo $log)
    {
        try {
            $query = "INSERT INTO logs_envio_correo (codigo_usuario, email_destino, fecha_hora, estado, detalle_error) 
                VALUES (?, ?, ?, ?, ?)";

            $stmt = $this->conexion->prepare($query);
            if (!$stmt) {
                throw new Exception("Error preparando query: " . $this->conexion->error);
            }

            // Usar variables temporales
            $codigo = $log->getCodigoUsuario();
            $email = $log->getEmailDestino();
            $fecha = $log->getFechaHora();
            $estado = $log->getEstado();
            $error = $log->getDetalleError();

            $stmt->bind_param(
                "sssss",
                $codigo,
                $email,
                $fecha,
                $estado,
                $error
            );

            if (!$stmt->execute()) {
                throw new Exception("Error ejecutando query: " . $stmt->error);
            }

        } catch (Exception $e) {
            error_log("Error en guardarLogBD: " . $e->getMessage());
        } finally {
            if (isset($stmt)) {
                $stmt->close();
            }
        }
    }
}