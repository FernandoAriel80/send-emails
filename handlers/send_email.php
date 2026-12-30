<?php
date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'America/Argentina/Buenos_Aires');
require __DIR__ . '/../env.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Models\EmailSchedules;
use PHPMailer\PHPMailer\Exception;
use Utils\Mailer;

function handleSendEmail(array $payload, EmailSchedules $emailSchedules): void
{
    //error_log("handleSendEmail: procesando schedule {$payload['schedule_id']} para {$payload['recipient_email']}");

    // Obtener schedule
    $schedule = $emailSchedules->find($payload['schedule_id']);

    if (!$schedule) {
        throw new Exception("Schedule no encontrado: {$payload['schedule_id']}");
    }

    $config = [
        'host' => getenv('MAIL_HOST'),
        'port' => getenv('MAIL_PORT'),
        'username' => getenv('MAIL_USERNAME'),
        'password' => getenv('MAIL_PASSWORD'),
        'encryption' => getenv('MAIL_ENCRYPTION'),
        'from_address' => getenv('MAIL_FROM_ADDRESS'),
        'from_name' => getenv('MAIL_FROM_NAME'),
        'app_name' => getenv('APP_NAME'),
    ];
    $mailer = new Mailer($config);

    $data = [
        'body' => $schedule['body']
    ];

    $template = $schedule['template'];
    //$file = __DIR__ . "/../views/email/{$template}.php";
    $customFile = __DIR__ . "/../views/email/templates/{$template}.html";
    $codeFile = __DIR__ . "/../views/email/templates/{$template}.php";

    $file = '';

    $file = ($template === 'default') ? $codeFile : $customFile;

    error_log("[EMAIL] Plantilla seleccionada: {$file}");

    if (!is_file($file)) {
        throw new Exception("No existe la plantilla: {$file}");
    }
    //error_log("handleSendEmail: usando template {$file}, host {$config['host']}:{$config['port']}");

    $sent = $mailer->send(
        toEmail: $payload['recipient_email'],
        toName: $payload['recipient_name'],
        subject: $schedule['subject'],
        viewPath: $file,
        viewData: $data
    );

    //error_log("handleSendEmail: Mailer::send() retornó " . var_export($sent, true));

    if (!$sent) {
        throw new Exception("Mailer::send() falló para {$payload['recipient_email']}");
    }
}