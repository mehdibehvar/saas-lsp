<?php

namespace Core\WpImporter\Repositories;

use Core\WpImporter\Contracts\WPApi;

class Users extends WPApi
{
    protected string $path = 'users';
}
