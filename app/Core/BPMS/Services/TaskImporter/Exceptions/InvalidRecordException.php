<?php

namespace App\Core\BPMS\Services\TaskImporter\Exceptions;

class InvalidRecordException extends \Exception
{
    public static function invalid(int $key)
    {
        return new self("Invalid task data at index $key");
    }
}
