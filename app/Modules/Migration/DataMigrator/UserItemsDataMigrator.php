<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UserItemsDataMigrator extends Command
{
    protected $signature = 'migrate:user-items';

    protected $description = 'Migrate users\'s visit logs for enrollments data from old schema to the new one ';


    public function handle()
    {
        $this->info("Started migrating user items data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $progressBar->start(DB::connection('migration_source_db')->table('user_items')->count());
        $this->info("\n");

        $this->startMigration($progressBar);
        $this->updateEnrollmentProgress();
        $progressBar->finish();

        $this->info("\n");
        $this->info("Products data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('user_items')->orderBy('id')->chunk(100, function ($userItems) use ($progressBar) {
            foreach ($userItems as $userItem) {
                $userItem = $this->mapOldUserItemSchemaToNew($userItem);

                $this->persistUserItemDataToNewSchema($userItem);

                $progressBar->advance();
            }
        });
    }

    public function mapOldUserItemSchemaToNew($userItem): array
    {
        return [
            'id' => $userItem->id,
            'product_item_id' => $userItem->item_id,
            'enrollment_id' => $userItem->enrollment_id,
            'user_id' => $userItem->user_id,
            'visit_count' => $userItem->visit_count,
            'first_visited_at' => $userItem->visited_at,
            'last_visited_at' => $userItem->visited_at,
            'first_played_at' => $userItem->started_at,
            'last_played_at' => $userItem->started_at,
            'completed_at' => $userItem->completed_at,
            'ip' => $userItem->ip,
        ];
    }

    public function persistUserItemDataToNewSchema(array $userItem): void
    {
        try {
            DB::table('lms_enrollment_logs')->insertOrIgnore($userItem);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function updateEnrollmentProgress(): void
    {
        Enrollment::query()->orderBy('id')->chunk(100, function ($enrollments){
            foreach ($enrollments as $enrollment){
//                $enrollment->updateProgressPercent()->save();
            }
        });
    }
}
