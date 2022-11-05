<?php

namespace Services\User\Exceptions;

class UserExistsException extends \Exception
{
    public $message = 'User already exists in table';
}
