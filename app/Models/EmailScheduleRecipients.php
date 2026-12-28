<?php
declare(strict_types=1);


namespace App\Models;

use PDO;
use Utils\Model;

class EmailScheduleRecipients extends Model
{
    public function __construct(PDO $connection)
    {
        parent::__construct('email_schedule_recipients ', $connection);
    }
}