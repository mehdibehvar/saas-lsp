<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ChapterEnrollmentDataMigrator extends Command
{
    protected $signature = 'migrate:chapter-enrollments';

    protected $description = 'Migrate all chapter enrollments data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating chapter enrollments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $progressBarStepDependsOnChapterEnrollmentsCount = DB::connection('migration_source_db')->table('chapter_enrollments')->count();
        $progressBar->start($progressBarStepDependsOnChapterEnrollmentsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Chapter enrollments data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('chapter_enrollments')->orderBy('id')->chunk(100, function ($chapterEnrollments) use ($progressBar) {
            foreach ($chapterEnrollments as $chapterEnrollment) {
                $chapterEnrollment = $this->mapOldSchemaToNew($chapterEnrollment);

                $this->persistDataToNewSchema($chapterEnrollment);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($chapterEnrollment): array
    {
        return [
            'id' => $chapterEnrollment->id,
            'user_id' => $chapterEnrollment->user_id,
            'chapter_id' => $chapterEnrollment->chapter_id,
            'category_id' => $chapterEnrollment->category_id,
            'created_at' => $chapterEnrollment->created_at,
        ];
    }

    public function persistDataToNewSchema($chapterEnrollment): void
    {
        try {
            DB::table('lms_chapter_enrollments')->insertOrIgnore($chapterEnrollment);
        }catch (\Exception $exception){
            dd($exception->getMessage());
        }
    }
}
