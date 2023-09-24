<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;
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
            'entity_type' => 'lms_products',
            'entity_id' => $enrollment->product_id,
            'organization_id' => $enrollment->company_id,
            'description' => $enrollment->description,
            'pay_amount' => $enrollment->current_paid,
//            'cart_id' => $enrollment->cart_id,
            'cart_id' => null,
            'access_percent' => $enrollment->access_percent,
            'progress_percent' => $this->calculateProgressPercent($enrollment->product_id, $enrollment->completed_count),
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
        try {
            if (!User::find($enrollment['user_id'])) {
                return;
            }

            $userId = $enrollment['user_id'];
            $entityId = $enrollment['entity_id'];
            $enrollmentId = $enrollment['id'];
            unset($enrollment['user_id']);
            unset($enrollment['entity_id']);
            unset($enrollment['id']);

            DB::table('lms_enrollments')->updateOrInsert(
                [
                    'id' => $enrollmentId,
                    'user_id' => $userId,
                    'entity_type' => 'lms_products',
                    'entity_id' => $entityId
                ],
                $enrollment);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function convertOldType($type)
    {
        return EnrollmentType::Product->value;
    }

    private function calculateProgressPercent($productId, $completedCount)
    {
        $publishedItemsCount = Product::find($productId)->items()->where('type', ProductItemType::Video)->whereNotNull('published_at')->count();

        if ($publishedItemsCount) {
            $product = Product::find($productId);
            if ($product->isCompleted()) {
                $percent = ceil(($completedCount / $publishedItemsCount) * 100);
            } else {
                $percent = ceil(($completedCount / $product->items()->count()) * 100);
            }

            if ($percent > 100)
                return 100;

            return $percent ?? 0;
        }

        return 0;
    }
}
