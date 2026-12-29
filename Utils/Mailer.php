<?php
declare(strict_types=1);

namespace Utils;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public function __construct(
        private array $config
    ) {
    }

    public function render(string $viewPath, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        include $viewPath;
        return (string) ob_get_clean();
    }

    public function send(
        string $toEmail,
        string $toName,
        string $subject,
        string $viewPath,
        array $viewData = []
    ): bool {
        //error_log("Mailer::send() iniciando envío a {$toEmail} via {$this->config['host']}:{$this->config['port']}");
        //error_log("Mailer: From real = " . $this->config['from_address'] . " | FromName = " . $this->config['from_name']);

        $html = $this->render($viewPath, $viewData);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->config['host'];
            $mail->Port = (int) $this->config['port'];

            // Auth solo si hay usuario
            $username = trim((string) ($this->config['username'] ?? ''));
            if ($username !== '') {
                $mail->SMTPAuth = true;
                $mail->Username = $username;
                $mail->Password = (string) ($this->config['password'] ?? '');
            } else {
                $mail->SMTPAuth = false;
            }

            // Cifrado solo si se especificó
            $encryption = strtolower(trim((string) ($this->config['encryption'] ?? '')));
            $mail->SMTPSecure = match ($encryption) {
                'tls' => PHPMailer::ENCRYPTION_STARTTLS,
                'ssl' => PHPMailer::ENCRYPTION_SMTPS,
                default => '',
            };

            $mail->CharSet = 'UTF-8';

            $fromAddress = trim((string) ($this->config['from_address'] ?? ''));
            $fromName = preg_replace('/[\r\n]+/', ' ', (string) ($this->config['from_name'] ?? ''));

            $mail->setFrom($fromAddress, $fromName);
            // Return-Path (MAIL FROM) igual al remitente autenticado en Brevo
            $mail->Sender = $fromAddress;

            error_log("Mailer: Sender (Return-Path) = " . $mail->Sender);

            $mail->addAddress($toEmail, preg_replace('/[\r\n]+/', ' ', $toName));

            $mail->isHTML(true);
            $mail->Timeout = 10;
            $mail->Subject = preg_replace('/[\r\n]+/', ' ', $subject);
            $mail->Body = $html;
            $alt = strip_tags($html);
            $alt = html_entity_decode($alt, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $alt = preg_replace('/[ \t]+/', ' ', $alt);
            $alt = preg_replace('/\n{3,}/', "\n\n", $alt);
            $mail->AltBody = trim($alt);

            $result = $mail->send();

            //error_log("Mailer::send() resultado: " . var_export($result, true));

            return $result;

        } catch (Exception $e) {
            //error_log("Mailer error: {$mail->ErrorInfo}");
            return false;
        }
    }
}