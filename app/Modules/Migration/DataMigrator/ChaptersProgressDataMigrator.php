<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Jobs\UpdateChapterProgressPercentJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ChaptersProgressDataMigrator extends Command
{
    protected $signature = 'migrate:chapters-progress';

    protected $description = 'Migrate all chapters progress data';

    public function handle()
    {
        $this->info("Started migrating chapters progress data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $enrollmentsCount = DB::connection('migration_source_db')->table('enrollments')->count();
        $progressBar->start($enrollmentsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Chapters progress data migrated successfully\n");
    }

    public function startMigration(&$progressBar)
    {
        DB::connection('migration_source_db')
            ->table('enrollments')
            ->orderBy('id')
            ->chunk(100, function ($enrollments) use ($progressBar){
            foreach ($enrollments as $enrollment){
                $this->insertChapterProgressPercentForEnrollment($enrollment);

                $progressBar->advance();
            }
        });
    }

    private function insertChapterProgressPercentForEnrollment($enrollment)
    {
        $user = User::find($enrollment->user_id);

//        UpdateChapterProgressPercentJob::dispatch($productItem, $enrollment, $user);
    }
}
