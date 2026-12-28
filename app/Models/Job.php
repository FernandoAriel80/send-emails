<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use Utils\Model;

class Job extends Model
{
    public function __construct(private PDO $connection)
    {
        parent::__construct('jobs', $connection);
    }
}