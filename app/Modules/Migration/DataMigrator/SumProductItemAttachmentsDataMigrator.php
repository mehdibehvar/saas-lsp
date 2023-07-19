<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class SumProductItemAttachmentsDataMigrator extends Command
{
    protected $signature = 'migrate:sum-product-item-attachments-duration';

    protected $description = 'Migrate all attachment\'s data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating attachments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
//        $attachmentsCount = DB::connection('migration_source_db')->table('attachments')->count();
//        $attachmentableCount = DB::connection('migration_source_db')->table('attachmentables')->count();
//        $progressBar->start(($attachmentsCount + $attachmentableCount));
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Attachments data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::table('lms_product_items')->orderBy('id')->chunk(100, function ($productItems) use ($progressBar) {
            foreach ($productItems as $productItem) {
                $this->sumAttachmentsDuration($productItem);

//                $progressBar->advance();
            }
        });

    }

    public function sumAttachmentsDuration($productItem)
    {
        if (in_array($productItem->type, [ProductItemType::Video->value, ProductItemType::Chapter->value])) {
            if ($productItem->type == ProductItemType::Video->value) {
                $attachmentIds = HasAttachment::query()
                    ->where('entity_type', 'lms_product_items')
                    ->where('entity_id', $productItem->id)
                    ->pluck('attachment_id')
                    ->toArray();

                $durationSum = Attachment::query()->findMany($attachmentIds)->sum('duration');

                $payload = json_decode($productItem->payload, true);
                $payload['attachment_duration_sum'] = $durationSum;

                ProductItem::find($productItem->id)->update([
                    'payload' => json_encode($payload),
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

                ProductItem::find($productItem->id)->update([
                    'payload' => json_encode($payload),
                ]);
            }
        }


    }

}

