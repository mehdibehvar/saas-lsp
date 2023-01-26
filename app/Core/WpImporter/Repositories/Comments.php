<?php

namespace Core\WpImporter\Repositories;

use Core\WpImporter\Contracts\WPApi;

class Comments extends WPApi
{
    protected string $path = 'comments';
}
