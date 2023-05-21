<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;

class UserDataMigrator extends Command
{
    protected $signature = 'migrate:users';

    protected $description = 'Migrate all users\' data from old schema to the new one ';
}
