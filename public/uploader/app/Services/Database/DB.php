<?php

namespace App\Services\Database;

use App\Contract\Service;
use Medoo\Medoo;

class DB implements Service
{
    protected $medoo;

    public function __construct()
    {
        $this->medoo = new Medoo([
                                     'database_type' => \config('database.type'),
                                     'database_file' => \config('database.file'),
                                 ]);
    }

    public function init()
    {
        $existFileTable = $this->has('sqlite_master', ['name' => 'files']);
        if (! $existFileTable) {
            $this->migrate();
        }
    }

    public function migrate()
    {
        $basePath = \config('database.migrations_path');
        if (file_exists($basePath)) {
            $migrations = scandir($basePath);
            foreach ($migrations as $migration) {
                if ($migration == '.' || $migration == "..") {
                    continue;
                }
                $migrationPath = $basePath.DIRECTORY_SEPARATOR.$migration;
                if (! file_exists($migrationPath)) {
                    continue;
                }
                $schema = file_get_contents($migrationPath);
                $result = $this->exec($schema);
                if (! $result)
                {
                    logger()->error($this->error()[2]);
                }
            }
        }
    }

    public function exec($query, $map = [])
    {
        return $this->medoo->exec($query, $map);
    }

    public function select($table, $join, $columns = null, $where = null)
    {
        return $this->medoo->select($table, $join, $columns, $where);
    }

    public function insert($table, $data)
    {
        return $this->medoo->insert($table, $data);
    }

    public function update($table, $data, $where = null)
    {
        return $this->medoo->update($table, $data, $where);
    }

    public function delete($table, $where)
    {
        return $this->medoo->delete($table, $where);
    }

    public function get($table, $join = null, $columns = null, $where = null)
    {
        return $this->medoo->get($table, $join, $columns, $where);
    }

    public function has($table, $join, $where = null)
    {
        return $this->medoo->has($table, $join, $where);
    }

    public function id()
    {
        return $this->medoo->id();
    }

    public function debug()
    {
        $this->debug_mode = true;

        return $this;
    }

    public function error()
    {
        return $this->medoo->error();
    }
}