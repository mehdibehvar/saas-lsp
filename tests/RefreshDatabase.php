<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase as MainRefreshDatabase;

trait RefreshDatabase
{
    use MainRefreshDatabase;

    protected $seeder = 'TestDatabaseSeeder';

    protected $seed = true;
}
