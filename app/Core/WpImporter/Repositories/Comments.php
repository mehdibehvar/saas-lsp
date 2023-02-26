<?php

namespace App\Core\WpImporter\Repositories;

use App\Core\WpImporter\Contracts\WPApi;

class Comments extends WPApi
{
    protected string $path = 'comments';
}
