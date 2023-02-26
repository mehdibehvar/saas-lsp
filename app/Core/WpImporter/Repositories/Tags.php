<?php

namespace App\Core\WpImporter\Repositories;

use App\Core\WpImporter\Contracts\WPApi;

class Tags extends WPApi
{
    protected string $path = 'tags';
}
