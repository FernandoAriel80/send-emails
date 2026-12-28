<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use Utils\Model;

class JobHistory extends Model
{
    public function __construct(private PDO $connection)
    {
        parent::__construct('job_history', $connection);
    }
}