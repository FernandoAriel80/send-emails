<?php
declare(strict_types=1);

namespace Utils;

use Exception;

class ValidatorException extends Exception
{

    private array $errors;
    public function __construct(array $errors)
    {
        $this->errors = $errors;
        parent::__construct('Error de validación.');
    }

    public function getErrors()
    {
        return $this->errors;
    }
}