<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class CourseSessionCommentDataMigrator extends Command
{
    protected $signature = 'migrate:course-session-comments';

    protected $description = 'Migrate all course session comments data from old schema to the new one';
}
