<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use PDO;

class CreateMysqlDatabase extends Command
{
    protected $signature = 'mysql:createdb';

    protected $description = 'Create a new mysql database schema based on the database config file';

    public function handle()
    {
        $db = config('database.connections.mysql.database');
        $host = config('database.connections.mysql.host');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        
        $dsn = "mysql:host=$host;charset=UTF8";
        try {
            $pdo = new PDO($dsn, $username, $password);

            if ($pdo) {
                $this->info("Connected to the $db database successfully!");
            }
        } catch (Exception $e) {
            $this->error($e->getMessage());
            return Command::FAILURE;
        }


        $charset = config('database.connections.mysql.charset', 'utf8mb4');
        $collation = config('database.connections.mysql.collation', 'utf8mb4_unicode_ci');
        $query = "CREATE DATABASE IF NOT EXISTS {$db} CHARACTER SET $charset COLLATE $collation;";

        if (!$pdo->query($query)) {
            $this->error("Error creating database: " . $pdo->errorInfo()[2]);
        }

        return Command::SUCCESS;
    }
}
