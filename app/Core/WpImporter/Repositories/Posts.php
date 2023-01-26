<?php

namespace Core\WpImporter\Repositories;

use Core\WpImporter\Contracts\WPApi;

class Posts extends WPApi
{
    protected string $path = 'posts';
}
