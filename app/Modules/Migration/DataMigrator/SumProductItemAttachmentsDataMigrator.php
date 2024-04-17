<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Entities\HasAttachment as HasAttachmentEntity;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class SumProductItemAttachmentsDataMigrator extends Command
{
    protected $signature = 'migrate:sum-product-item-attachments-duration';

    protected $description = 'Sum attachments duration and save them in product item payload';

    public function handle()
    {
        $this->info("Started migrating attachments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $productItemCount = DB::table('lms_product_items')->count();
        $progressBar->start($productItemCount);
        $this->info("\n");

        $this->startMigration($progressBar);
        $this->sumProductAttachmentDuration();

        $progressBar->finish();

        $this->info("\n");
        $this->info("Attachments data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::table('lms_product_items')->orderBy('id')->chunk(100, function ($productItems) use ($progressBar) {
            foreach ($productItems as $productItem) {
                $this->sumAttachmentsDuration($productItem);

                $progressBar->advance();
            }
        });

    }

    public function sumAttachmentsDuration($productItem)
    {
        if (!is_null($productItem) and in_array($productItem->type, [ProductItemType::Video->value, ProductItemType::Chapter->value])) {
            if ($productItem->type == ProductItemType::Video->value) {
                $attachmentIds = HasAttachment::query()
                    ->where('entity_type', 'lms_product_items')
                    ->where('entity_id', $productItem->id)
                    ->pluck('attachment_id')
                    ->toArray();

                $durationSum = Attachment::query()->findMany($attachmentIds)->sum('duration');

                $payload = json_decode($productItem->payload, true);

                if (is_string($payload)) {
                    $payload = json_decode($payload, true);
                }

                $payload['attachment_duration_sum'] = $durationSum;

                ProductItem::find($productItem->id)?->update([
                    'payload' => $payload,
                ]);
            }


            if ($productItem->type == ProductItemType::Chapter->value) {
                $childrenIds = ProductItem::query()
                    ->where('parent_id', $productItem->id)
                    ->pluck('id')
                    ->toArray();

                $attachmentIds = HasAttachment::query()
                    ->where('entity_type', 'lms_product_items')
                    ->whereIn('entity_id', $childrenIds)
                    ->pluck('attachment_id')
                    ->toArray();

                $durationSum = Attachment::query()->findMany($attachmentIds)->sum('duration');

                $payload = json_decode($productItem->payload, true);
                $payload['attachment_duration_sum'] = $durationSum;

                ProductItem::find($productItem->id)?->update([
                    'payload' => $payload,
                ]);
            }
        }


    }

    public function sumProductAttachmentDuration()
    {
        DB::table('lms_products')->orderBy('id')->each(function ($product) {
            $itemIds = ProductItem::where('product_id', $product->id)->whereNotNull('published_at')->pluck('id')->toArray();

            $attachmentIds = HasAttachmentEntity::query()
                ->where('entity_type', 'lms_product_items')
                ->whereIn('entity_id', $itemIds)
                ->pluck('attachment_id');

            $attachmentDurationSum = Attachment::findMany($attachmentIds)->sum('duration');
            $meta = json_decode($product->meta, true);

            if (is_string($meta)) {
                $meta = json_decode($meta, true);
            }

            $meta['attachment_duration_sum'] = $attachmentDurationSum;

            Product::find($product->id)?->update([
                'meta' => $meta,
            ]);
        });
    }
}
