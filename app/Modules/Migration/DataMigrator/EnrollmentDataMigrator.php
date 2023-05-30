<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\Shop\Entities\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class EnrollmentDataMigrator extends Command
{
    protected $signature = 'migrate:enrollments';

    protected $description = 'Migrate all enrollments data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating enrollments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $enrollmentsCount = DB::connection('migration_source_db')->table('enrollments')->count();
        $progressBar->start($enrollmentsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Enrollments data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('enrollments')->orderBy('id')->chunk(100, function ($enrollments) use ($progressBar) {
            foreach ($enrollments as $enrollment) {
                $enrollment = $this->mapOldSchemaToNew($enrollment);

                $this->persistDataToNewSchema($enrollment);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($enrollment): array
    {
        //TODO: current paid
        return [
            'id' => $enrollment->id,
            'hash' => $enrollment->hash,
            'type' => $this->convertOldType($enrollment->type),
            'user_id' => $enrollment->user_id,
            'entity_type' => Product::class,
            'entity_id' => $enrollment->product_id,
            'organization_id' => $enrollment->company_id,
            'description' => $enrollment->description,
            'pay_amount' => $enrollment->current_paid,
            'cart_id' => $enrollment->cart_id,
            'access_percent' => $enrollment->access_percent,
            'progress_percent' => $this->calculateProgressPercent($enrollment->completed_count, $enrollment->main_items_count),
            'payload' => json_encode([]),
            'is_active' => $enrollment->is_active,
            'expiration_date' => $enrollment->expiration_date,
            'support_expiration_date' => $enrollment->support_expiration_date,
            'refunded_at' => $enrollment->refunded_at,
            'created_at' => $enrollment->created_at,
            'updated_at' => $enrollment->updated_at,
        ];
    }

    public function persistDataToNewSchema($enrollment): void
    {
        DB::table('lms_enrollments')->insertOrIgnore($enrollment);
    }

    private function convertOldType($type)
    {
        return 1;
    }

    private function calculateProgressPercent($completedCount, $mainItemsCount)
    {
        return 1;
    }
}
