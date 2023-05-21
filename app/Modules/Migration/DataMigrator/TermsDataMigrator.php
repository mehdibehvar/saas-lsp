<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;

class TermsDataMigrator extends Command
{
    protected $signature = 'migrate:terms';

    protected $description = 'Migrate all terms\' data from old schema to the new one ';
}
