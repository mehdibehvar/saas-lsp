<?php

namespace App\Core\WpImporter\Repositories;

use App\Core\WpImporter\Contracts\WPApi;

class Users extends WPApi
{
    protected string $path = 'users';
}
