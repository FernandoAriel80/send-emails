<?php
declare(strict_types=1);


namespace App\Services;

use App\Models\EmailScheduleRecipients;
use App\Models\EmailSchedules;
use App\Models\JobHistory;
use RuntimeException;
use Utils\Date;
use Utils\Str;

class CronService
{

    public function __construct(
        private EmailSchedules $emailSchedules,
        private EmailScheduleRecipients $emailScheduleRecipients,
        private JobHistory $jobHistory
    ) {
    }
    public function getHistoryById($id)
    {
        $history = $this->jobHistory->find($id);

        if (!$history)
            throw new RuntimeException('Error al obtener info del historial');

        $history = [
            ...$history,
            'payload' => Str::jsonToArray($history['payload']),
            'created_at' => Date::toLocal($history['created_at']),
            'processed_at' => Date::toLocal($history['processed_at'])
        ];

        return $history;
    }

    public function getLastStories()
    {
        $stories = $this->jobHistory->orderBy('created_at', 'DESC')->limit(5)->get();

        $payload = [];

        foreach ($stories as $value) {
            $payload[] = [
                ...$value,
                'payload' => Str::jsonToArray($value['payload']),
                'created_at' => Date::toLocal($value['created_at']),
                'processed_at' => Date::toLocal($value['processed_at'])
            ];
        }

        return $payload ? $payload : [];
    }
    public function getAllStories($page)
    {
        $stories = $this->jobHistory->orderBy('created_at', 'DESC')->paginate($page, 15);

        $payload = [];

        foreach ($stories['data'] as $value) {
            $payload[] = [
                ...$value,
                'payload' => Str::jsonToArray($value['payload'])
            ];
        }

        $stories['data'] = $payload;

        return $stories ? $stories : [];
    }

    public function deleteEmail($id)
    {
        $deleted = $this->emailScheduleRecipients->delete($id);
        if (!$deleted)
            throw new RuntimeException('Error al eliminar correo.');
        return $deleted;
    }

    public function getLastSchedules()
    {

        $schedules = $this->emailSchedules->orderBy('created_at', 'DESC')->limit(5)->get();
        $payload = [];

        foreach ($schedules as $value) {
            $payload[] = [
                ...$value,
                //'last_run_date' => Date::toLocal($value['last_run_date'], 'd/m/Y'),
                'created_at' => Date::toLocal($value['created_at'])
            ];
        }

        return $payload ? $payload : [];
    }
    public function getAllSchedules($page)
    {
        $schedules = $this->emailSchedules->orderBy('created_at', 'DESC')->paginate($page, 15);

        $payload = [];

        foreach ($schedules['data'] as $value) {
            $payload[] = [
                ...$value,
                'payload' => Str::jsonToArray($value['payload'])
            ];
        }

        $schedules['data'] = $payload;

        return $schedules ? $schedules : [];
    }

    public function getScheduleById($id)
    {
        $schedule = $this->emailSchedules->find($id);
        if (!$schedule)
            throw new RuntimeException('Error al obtener el cronograma');

        $emails = $this->emailSchedules->hasMany('email_schedule_recipients', 'schedule_id', $id);
        $paylaod = [
            ...$schedule,
            'days' => explode(',', $schedule['days_of_week']),
            'emails' => $emails
        ];

        return $paylaod;
    }

    public function active($id)
    {
        $schedule = $this->emailSchedules->find($id, ['is_active']);
        if (!$schedule)
            throw new RuntimeException('Error al obtener el cronograma');

        $update = $this->emailSchedules->update($id, [
            'is_active' => $schedule['is_active'] == 1 ? 0 : 1
        ]);

        return $update;
    }

    public function updateSchedule($id, $data)
    {
        $schedule = $this->emailSchedules->find($id);
        if (!$schedule)
            throw new RuntimeException('Error al obtener el cornograma');


        $newTime = $data['send_time'] ?? '';        // "16:30"
        $newTimeNormalized = $newTime . ':00';        // "16:30:00"

        $oldTime = $schedule['send_time'];            // "16:30:00" (viene de la BD)

        $changedTime = substr($newTime, 0, 5) !== substr($oldTime, 0, 5);


        $newDaysArray = $data['days_of_week'] ?? [];          // ['1','3','5']
        $oldDaysArray = explode(',', $schedule['days_of_week']); // ['1','3','5']
        $newDaysStr = implode(',', array_map('intval', $newDaysArray));
        sort($newDaysArray);
        $newDaysStr = implode(',', $newDaysArray);

        sort($oldDaysArray);
        $oldDaysStr = implode(',', $oldDaysArray);

        $changedDays = $newDaysStr !== $oldDaysStr;

        if ($changedTime || $changedDays) {
            $paylaod = [
                ...$data,
                'days_of_week' => $newDaysStr,
                'template' => $data['template'],
                'body' => $data['body'],
                'send_time' => $newTimeNormalized,
                'last_run_date' => null
            ];
        } else {

            $paylaod = [
                ...$data,
                'days_of_week' => $newDaysStr,
                'template' => $data['template'],
                'body' => $data['body'],
                'send_time' => $newTimeNormalized,
            ];
        }

        $updated = $this->emailSchedules->update($id, $paylaod);
        if (!$updated)
            throw new RuntimeException('Error al actualizar cronograma.');

        return $updated;
    }

    public function createSchedules($data)
    {
        $schedule_name = 'send_email';

        $paylaod = [
            ...$data,
            'name' => $schedule_name,
            'days_of_week' => implode(',', $data['days_of_week']),
            'template' => $data['template'],
            'body' => $data['body'],
            'send_time' => $data['send_time'] . ':00',
            'is_active' => 0
        ];
        $created = $this->emailSchedules->create($paylaod);
        if ($created == false)
            throw new RuntimeException('Error al crear cronograma.');

        return $created;
    }

    public function createSchedulesResipients($id, $data)
    {
        $schedule = $this->emailSchedules->find($id, ['id']);
        if (!$schedule)
            throw new RuntimeException('Error al obtener la tarea');

        $paylaod = [
            'schedule_id' => (int) $id,
            'name' => $data['recipient_name'],
            'email' => $data['recipient']
        ];

        $created = $this->emailScheduleRecipients->create($paylaod);
        if ($created == false)
            throw new RuntimeException('Error al crear el correo del cronograma.');

        return $created;
    }
}