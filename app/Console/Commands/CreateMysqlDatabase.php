<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateMysqlDatabase extends Command
{
    protected $signature = 'mysql:createdb';

    protected $description = 'Create a new mysql database schema based on the database config file';

    public function handle()
    {

        $servername = config('database.connections.mysql.host');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $mysqlConnection = new \mysqli($servername, $username, $password);
        if ($mysqlConnection->connect_error) {
            $this->error("Database connection failed: {$mysqlConnection->connect_error}");
            return Command::FAILURE;
        }

        $schemaName = config('database.connections.mysql.database');
        $charset = config('database.connections.mysql.charset', 'utf8mb4');
        $collation = config('database.connections.mysql.collation', 'utf8mb4_unicode_ci');
        $query = "CREATE DATABASE IF NOT EXISTS {$schemaName} CHARACTER SET $charset COLLATE $collation;";

        if (!$mysqlConnection->query($query)) {
            $this->error("Error creating database: {$mysqlConnection->error}");
        }

        return Command::SUCCESS;
    }
}
