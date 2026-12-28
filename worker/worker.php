<?php
date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'America/Argentina/Buenos_Aires');
require __DIR__ . '/../env.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Models\EmailSchedules;
use App\Models\Job;
use App\Models\JobHistory;
use Utils\Database;

require __DIR__ . '/../handlers/send_email.php';

$pdo = Database::connect();
$jobModel = new Job($pdo);
$emailSchedulesModel = new EmailSchedules($pdo);
$jobHistoryModel = new JobHistory($pdo);

error_log("worker: iniciado");

while (true) {
    // ------------------------------------------------------------
    // Bloque 1: tomar el job y marcar attempts + 1
    // ------------------------------------------------------------
    $job = null;

    try {
        $pdo->beginTransaction();

        $job = $jobModel->whereGroup(function ($query) {
            $query->where('scheduled_at', '=', null)
                ->orWhere('scheduled_at', '<=', date('Y-m-d H:i:s'));
        })
            ->orderBy('id', 'ASC')
            ->firstForUpdateSkipLocked();

        if (!$job) {
            $pdo->commit();
            sleep(2);
            continue;
        }

        $jobModel->update($job['id'], [
            'attempts' => $job['attempts'] + 1,
        ]);

        $pdo->commit();

        error_log("worker: tomando job {$job['id']} ({$job['task_type']}) attempts={$job['attempts']}");

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("worker: error tomando job: " . $e->getMessage());
        sleep(2);
        continue;
    }

    // ------------------------------------------------------------
    // Bloque 2: ejecutar el job (FUERA de transacción)
    // ------------------------------------------------------------
    $attempts = $job['attempts'] + 1;
    $payload = json_decode($job['payload'], true);

    try {
        switch ($job['task_type']) {
            case 'send_email':
                handleSendEmail($payload, $emailSchedulesModel);
                break;
            default:
                throw new Exception("task_type desconocido: {$job['task_type']}");
        }

        // Éxito: mover a historial y eliminar de jobs
        $pdo->beginTransaction();

        $jobHistoryModel->create([
            'job_id' => $job['id'],
            'task_type' => $job['task_type'],
            'payload' => $job['payload'],
            'status' => 2,
            'attempts' => $attempts,
            'created_at' => $job['created_at'],
        ]);

        $jobModel->delete($job['id']);

        $pdo->commit();

        error_log("worker: job {$job['id']} enviado OK");

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log("worker: job {$job['id']} falló: " . $e->getMessage());

        // Si se agotaron los reintentos, mover a historial con status 3
        if ($attempts >= $job['max_attempts']) {
            try {
                $pdo->beginTransaction();

                $jobHistoryModel->create([
                    'job_id' => $job['id'],
                    'task_type' => $job['task_type'],
                    'payload' => $job['payload'],
                    'status' => 3,
                    'attempts' => $attempts,
                    'error_message' => $e->getMessage(),
                    'created_at' => $job['created_at'],
                ]);

                $jobModel->delete($job['id']);

                $pdo->commit();

                error_log("worker: job {$job['id']} movido a historial con status 3");

            } catch (Throwable $e2) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log("worker: error moviendo job {$job['id']} a historial: " . $e2->getMessage());
            }
        }
        // Si no se agotaron los reintentos, el job queda en jobs y se reintenta
    }
}