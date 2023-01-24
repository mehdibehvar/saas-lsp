<?php

namespace Core\WpImporter\Repositories;

use Core\WpImporter\Contracts\WPApi;

class User extends WPApi
{
    protected string $path = 'users';
}
