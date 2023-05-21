<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;

class PostsDataMigrator extends Command
{
    protected $signature = 'migrate:posts';

    protected $description = 'Migrate all posts\'s data from old schema to the new one ';
}
