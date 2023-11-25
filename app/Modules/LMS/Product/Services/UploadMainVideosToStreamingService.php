<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use Illuminate\Support\Facades\Storage;

class UploadMainVideosToStreamingService
{
    private VideoStream $videoStream;

    public function __construct(private Product $product)
    {
        $this->videoStream = new VideoStream();
    }

    public function upload(): bool
    {
        if (!$this->product->stream_id || !$this->product->stream_service) {
            throw ProductApplicationException::productMustHaveStreamIdAndService();
        }

        $this->uploadToStreamService();

        return true;
    }

    private function uploadToStreamService(): bool
    {
        HasAttachment::query()
            ->join('lms_product_items', 'core_entity_has_attachment.entity_id', '=', 'lms_product_items.id')
            ->join('core_attachments', 'core_attachments.id', '=', 'core_entity_has_attachment.attachment_id')
            ->where('core_entity_has_attachment.entity_type', 'lms_product_items')
            ->where('lms_product_items.product_id', $this->product->id)
            ->where('lms_product_items.type', ProductItemType::Video)
            ->where('core_attachments.type', AttachmentType::MAIN_VIDEO)
            ->whereNull('core_attachments.stream_id')
            ->whereNotNull('core_attachments.url')
            ->chunkById(10, function ($attachments) {
                foreach ($attachments as $attachment) {
                    $this->createVideoInStreamService($attachment);
                }
            }, 'attachment_id');

        return false;
    }

    private function createVideoInStreamService(HasAttachment $attachment): bool
    {
        $attachment = Attachment::query()->find($attachment->attachment_id);

        $response = $this->videoStream->createVideo($this->product->stream_id, $attachment->title, Storage::url($attachment->url));

        return $attachment->update([
            'stream_id' => ($response['response']['media_id'] ?? null),
            'stream_service' => $this->product->stream_service,
        ]);
    }
}
