<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\Attachment\Enums\AttachmentType;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class AttachmentDataMigrator extends Command
{
    protected $signature = 'migrate:attachments';

    protected $description = 'Migrate all attachment\'s data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating attachments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $attachmentsCount = DB::connection('migration_source_db')->table('attachments')->count();
        $attachmentableCount = DB::connection('migration_source_db')->table('attachmentables')->count();
        $progressBar->start(($attachmentsCount + $attachmentableCount));
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Attachments data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('attachments')->orderBy('id')->chunk(100, function ($attachments) use ($progressBar) {
            foreach ($attachments as $attachment) {
                $attachment = $this->mapOldAttachmentSchemaToNew($attachment);

                $this->persistAttachmentDataToNewSchema($attachment);

                $progressBar->advance();
            }
        });

        DB::connection('migration_source_db')->table('attachmentables')->orderBy('attachment_id')->chunk(100, function ($attachmentables) use ($progressBar) {
            foreach ($attachmentables as $attachmentable) {
                $attachmentable = $this->mapOldAttachmentableSchemaToNew($attachmentable);

                $this->persistAttachmentableDataToNewSchema($attachmentable);

                $progressBar->advance();
            }
        });
    }

    public function mapOldAttachmentSchemaToNew($attachment): array
    {
        return [
            'id' => $attachment->id,
            'title' => $attachment->title,
            'stream_service' => $this->convertStreamService($attachment->item_spot_id, $attachment->item_kavimo_id),
            'stream_id' => $attachment->item_kavimo_id ?? $attachment->item_spot_id,
            'url' => $attachment->url,
            'size' => $attachment->size,
            'duration' => $attachment->duration,
            'type' => $this->convertAttachmentType($attachment->type),
            'created_by' => $attachment->created_by,
            'created_at' => $attachment->created_at,
            'deleted_at' => $attachment->deleted_at,
        ];
    }

    public function mapOldAttachmentableSchemaToNew($attachmentable): array
    {
        return [
            'attachment_id' => $attachmentable->attachment_id,
            'entity_id' => $attachmentable->attachmentable_id,
            'entity_type' => $this->convertAttachmentableType($attachmentable->attachmentable_type),
        ];
    }

    public function persistAttachmentDataToNewSchema($attachment): void
    {
        try {
            DB::table('core_attachments')->insertOrIgnore($attachment);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function persistAttachmentableDataToNewSchema($attachmentable)
    {
        try {
            DB::table('core_entity_has_attachment')->insertOrIgnore($attachmentable);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function convertStreamService($itemSpotId, $itemKavimoId)
    {
        if ($itemSpotId != null) {
            return 'spot';
        }

        if ($itemKavimoId != null) {
            return 'kavimo';
        }

        return null;
    }

    private function convertAttachmentableType($type)
    {
        return match ($type) {
            'topic' => (new Topic())->getMorphClass(),
            'product_item' => (new ProductItem())->getMorphClass(),
            'App\Modules\Support\Models\Reply\Reply' => (new Reply())->getMorphClass(),
        };
    }

    private function convertAttachmentType($type)
    {
        return match ($type) {
            1 => AttachmentType::MAIN_VIDEO->value,
            2 => AttachmentType::VOICE->value,
            3 => AttachmentType::ATTACHMENT->value,
            4 => AttachmentType::ANSWER->value,
            default => null,
        };
    }
}
