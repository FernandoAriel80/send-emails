<?php
date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'America/Argentina/Buenos_Aires');
require __DIR__ . '/../env.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Models\EmailScheduleRecipients;
use App\Models\EmailSchedules;
use App\Models\Job;
use Utils\Database;


$pdo = Database::connect();
$emailSchedulesModel = new EmailSchedules($pdo);
$emailScheduleRecipientsModel = new EmailScheduleRecipients($pdo);
$jobModel = new Job($pdo);

$now = date('H:i');
$today = date('N'); // 1=Lunes ... 7=Domingo
$currentDate = date('Y-m-d'); // 2026-12-26

$qb = $emailSchedulesModel;
$qb->where('is_active', '=', 1)
    ->where('send_time', '=', $now . ':00')
    ->whereFindInSet('days_of_week', $today);

$qb->whereGroup(function (EmailSchedules $q) use ($currentDate) {
    $q->where('last_run_date', '=', null)
        ->orWhere('last_run_date', '<', $currentDate);
});

$schedules = $qb->get();

if (!$schedules) {
    exit; // Nada que encolar este minuto
}

error_log("check_schedules: {$now} encolando " . count($schedules) . " schedule(s)");

foreach ($schedules as $s) {
    $pdo->beginTransaction();
    try {
        $recipients = $emailScheduleRecipientsModel->where('schedule_id', '=', $s['id'])->where('is_active', '=', 1)->get(['id', 'email', 'name']);

        foreach ($recipients as $r) {
            $payload = json_encode([
                'schedule_id' => (int) $s['id'],
                'recipient_id' => (int) $r['id'],
                'recipient_email' => $r['email'],
                'recipient_name' => $r['name'] ?? '',
                'send_time' => $s['send_time']
            ]);

            $jobModel->create([
                'task_type' => 'send_email',
                'payload' => $payload,
                'scheduled_at' => date('Y-m-d H:i:s')
            ]);

            error_log("check_schedules: job creado para schedule {$s['id']} / recipient {$r['email']}");
        }

        $emailSchedulesModel->update($s['id'], [
            'last_run_date' => $currentDate
        ]);
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("check_schedules error schedule {$s['id']}: " . $e->getMessage());
    }
}