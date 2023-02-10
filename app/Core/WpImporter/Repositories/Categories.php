<?php

namespace App\Core\WpImporter\Repositories;

use App\Core\WpImporter\Contracts\WPApi;

class Categories extends WPApi
{
    protected string $path = 'categories';
}
