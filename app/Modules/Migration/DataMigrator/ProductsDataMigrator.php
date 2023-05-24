<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\LMS\Product\Enums\ProductStreamService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ProductsDataMigrator extends Command
{
    protected $signature = 'migrate:products';

    protected $description = 'Migrate all products\' data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating products data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $progressBarStepDependsOnProductsCount = DB::connection('migration_source_db')->table('products')->count();
        $progressBar->start($progressBarStepDependsOnProductsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Products data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('products')->orderBy('id')->chunk(100, function ($products) use ($progressBar) {
            foreach ($products as $product) {
                $product = $this->mapProductOldSchemaToNew($product);

                $this->persistDataToNewSchema($product);

                $progressBar->advance();
            }
        });
    }

    public function mapProductOldSchemaToNew($product): array
    {
        return [
            'id' => $product->id,
            'type' => $product->type,
            'slug' => $product->slug,
            'title' => $product->title,
            'stream_service' => (!is_null($product->product_kavimo_id) ? ProductStreamService::Kavimo->value : ''),
            'stream_id' => ($product->product_kavimo_id ?? $product->product_spot_id),
            'starts_at' => $product->starts_at,
            'category_id' => $product->category_id,
            'pre_reqs' => $product->pre_reqs,
            'tags' => $product->tags,
            'gift_products' => $product->gift_products,
            'estimated_time' => $product->estimated_time,
            'teachers' => json_encode([
                ['id' => $product->teacher_id, 'share' => $product->teacher_share],
                ['id' => $product->teacher2_id, 'share' => $product->teacher2_share],
                ['id' => $product->teacher3_id, 'share' => $product->teacher3_share],
            ]),
            'price' => $product->price,
            'max_discount_percent' => $product->max_discount_percent,
            'status' => $product->status,
            'meta' => json_encode([
                'banner_url' => $product->banner_url,
                'catalogue_url' => $product->catalogue_url
            ]),
            'is_on_sale' => $product->is_on_sale,
            'interviewer_ids' => $product->interviewer_ids,
            'period_months' => $product->period_months,
            'creator_id' => $product->created_by,
            'created_at' => $product->created_at,
            'updated_at' => $product->updated_at,
        ];
    }

    public function persistDataToNewSchema($product): void
    {
        DB::table('lms_products_test')->insertOrIgnore($product);
    }

    public function writeLog()
    {

    }
}
