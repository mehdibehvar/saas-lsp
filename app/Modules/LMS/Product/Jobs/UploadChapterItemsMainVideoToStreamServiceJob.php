<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class UploadChapterItemsMainVideoToStreamServiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly ProductItem $chapter, private readonly VideoStream $videoStream)
    {
        if ($this->chapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item must be chapter');
        }
    }

    public function handle()
    {
        return $this->uploadItemsOfChapter($this->chapter);
    }

    private function uploadItemsOfChapter(ProductItem $chapter): bool
    {
        $chapterItemsIds = ProductItem::query()
            ->where('parent_id', $chapter->id)
            ->where('type', ProductItemType::Video)
            ->pluck('id')
            ->toArray();

        HasAttachment::query()
            ->join('lms_product_items', 'core_entity_has_attachment.entity_id', '=', 'lms_product_items.id')
            ->join('core_attachments', 'core_attachments.id', '=', 'core_entity_has_attachment.attachment_id')
            ->where('core_entity_has_attachment.entity_type', 'lms_product_items')
            ->whereIn('core_entity_has_attachment.entity_id', $chapterItemsIds)
            ->where('lms_product_items.product_id', $this->chapter->product->id)
            ->where('lms_product_items.type', ProductItemType::Video)
            ->where('core_attachments.type', AttachmentType::MAIN_VIDEO)
            ->whereNull('core_attachments.stream_id')
            ->whereNotNull('core_attachments.url')
            ->chunkById(10, function ($attachments) {
                foreach ($attachments as $attachment) {
                    $this->createVideoInStreamService($attachment);
                }
            }, 'core_entity_has_attachment.attachment_id');

        return true;
    }

    private function createVideoInStreamService(HasAttachment $attachment): bool
    {
        $response = $this->videoStream->createVideo($this->chapter->product->stream_id, $attachment->title, Storage::url($attachment->url));

        return Attachment::query()->where('id', $attachment->attachment_id)->update([
            'stream_id' => ($response['response']['media_id'] ?? null),
            'stream_service' => $this->chapter->product->stream_service,
        ]);
    }
}
