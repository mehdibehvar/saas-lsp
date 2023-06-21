<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductStreamService;
use App\Modules\LMS\Product\Enums\ProductSupportType;
use App\Modules\LMS\Product\Enums\ProductType;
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
        $productsCount = DB::connection('migration_source_db')->table('products')->count();
        $productItemsCount = DB::connection('migration_source_db')->table('product_items')->count();
        $progressBar->start(($productsCount + $productItemsCount));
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
                $product = $this->mapOldProductSchemaToNew($product);

                $this->persistProductDataToNewSchema($product);

                $progressBar->advance();
            }
        });

        DB::connection('migration_source_db')->table('product_items')->orderBy('id')->chunk(100, function ($productItems) use ($progressBar) {
            foreach ($productItems as $productItem) {
                $productItem = $this->mapOldProductItemSchemaToNew($productItem);

                $this->persistProductItemDataToNewSchema($productItem);

                $progressBar->advance();
            }
        });
    }

    public function mapOldProductSchemaToNew($product): array
    {
        return [
            'id' => $product->id,
            'type' => $this->convertOldProductTypeToNewOne($product->type),
            'support_type' => ProductSupportType::Ticketing->value,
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
            'status' => $this->convertWordpressProductStatus($product->status),
            'meta' => json_encode([
                'banner_url' => $product->banner_url,
                'catalogue_url' => $product->catalogue_url
            ]),
            'is_on_sale' => $product->is_on_sale,
            'interviewer_ids' => $product->interviewer_ids,
            'creator_id' => $product->created_by,
            'created_at' => $product->created_at,
            'updated_at' => $product->updated_at,
        ];
    }

    public function mapOldProductItemSchemaToNew($productItem): array
    {
        return [
            'id' => $productItem->id,
            'root_item' => $productItem->root_item,
            'parent_id' => $productItem->parent_id,
            'product_id' => $productItem->product_id,
            'type' => $productItem->type,
            'title' => $productItem->title,
            'description' => $productItem->description,
            'is_demo' => $productItem->is_demo,
            'is_wrapper' => $productItem->is_wrapper,
            'payload' => $productItem->payload,
            'order' => $productItem->order,
            'creator_id' => $productItem->created_by,
            'published_at' => $productItem->published_at,
            'scheduled_for' => $productItem->scheduled_for,
            'created_at' => $productItem->created_at,
        ];
    }

    public function persistProductDataToNewSchema($product): void
    {
        try {
            DB::table('lms_products')->insertOrIgnore($product);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function persistProductItemDataToNewSchema($productItem): void
    {
        try {
            DB::table('lms_product_items')->insertOrIgnore($productItem);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function convertWordpressProductStatus($status): string
    {
        return match ($status) {
            1, 2 => ProductStatus::Holding->value,
            3 => ProductStatus::InProgress->value,
            4 => ProductStatus::Completed->value,
            6 => ProductStatus::Archived->value
        };
    }

    private function convertOldProductTypeToNewOne($type)
    {

        return match ($type) {
            1, 6 => ProductType::OnlineCourse->value,
            2, 3 => ProductType::OnlineWebinar->value,
            4 => ProductType::OnlineAssessment->value,
            5 => ProductType::OnlineContest->value,
            7 => ProductType::SubscriptionChannel->value
        };
    }
}
