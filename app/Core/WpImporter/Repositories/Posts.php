<?php

namespace App\Core\WpImporter\Repositories;

use App\Core\WpImporter\Contracts\WPApi;

class Posts extends WPApi
{
    protected string $path = 'posts';
}
