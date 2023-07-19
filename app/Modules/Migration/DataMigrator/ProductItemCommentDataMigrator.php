<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use App\Modules\LMS\QC\Enums\ReviewType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ProductItemCommentDataMigrator extends Command
{
    protected $signature = 'migrate:product-item-comments';

    protected $description = 'Migrate all product item comments data from old schema to the new one';

    public function handle()
    {
        //TODO: Replace product and item id with entity type nad entity od
        $this->info("Started migrating product item comments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $commentsCount = DB::connection('migration_source_db')->table('lo7l_comments')->where('comment_type', '=', 'item-comment')->count();
        $progressBar->start($commentsCount);
        $this->info("\n");

//        $this->startMigration($progressBar);
        $this->addAvgReviewToProducts();

        $progressBar->finish();

        $this->info("\n");
        $this->info("Product item comments data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('lo7l_comments')->where('comment_type', '=', 'item-comment')->orderBy('comment_ID')->chunk(100, function ($reviews) use ($progressBar) {
            foreach ($reviews as $review) {
                $reviewMeta = DB::connection('migration_source_db')->table('lo7l_commentmeta')->where('comment_id', $review->comment_ID)->get();

                $review = $this->mapOldSchemaToNew($review, $reviewMeta);

                $this->persistDataToNewSchema($review);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($review, $reviewMeta): array
    {
        return [
            'id' => $review->comment_ID,
            'type' => ReviewType::ItemReview->value,
            'user_id' => $review->user_id,
            'product_id' => ProductItem::find($review->comment_post_ID)?->product_id ?? null,
            'item_id' => $review->comment_post_ID,
            'comment' => $review->comment_content,
            'criticism' => null,
            'audio_url' => null,
            'video_url' => null,
            'rate' => $reviewMeta->where('meta_key', 'rate')->first()?->meta_value ?? null,
            'parent_id' => $review->comment_parent,
            'status' => $this->convertWordpressCommentStatus($review->comment_approved),
            'created_at' => $review->comment_date,
            'updated_at' => $review->comment_date,
        ];
    }

    public function persistDataToNewSchema($review): void
    {
        try {
            DB::table('lms_reviews')->insertOrIgnore($review);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function addAvgReviewToProducts()
    {
        DB::table('lms_products')->orderBy('id')->each(function ($product) {
            $avgRate = DB::table('lms_reviews')->where('product_id', $product->id)->avg('rate') ?? 0;

            $meta = json_decode($product->meta, true);
            $meta['review_rate_avg'] = $avgRate;

            Product::find($product->id)->update([
                'meta' => json_encode($meta),
            ]);
        });
    }

    private function convertWordpressCommentStatus($status): string
    {
        return match ($status) {
            "0" => ReviewStatus::Pending->value,
            "1" => ReviewStatus::PublicReview->value,
            "post-trashed", "trash", "spam" => ReviewStatus::PrivateReview->value,
        };
    }
}
