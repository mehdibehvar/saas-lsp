<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Product\Jobs\UploadChapterItemsMainVideoToStreamServiceJob;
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

        return $this->uploadToStreamService();
    }

    private function uploadToStreamService(): bool
    {
        $this->product
            ->items()
            ->where('type', ProductItemType::Chapter)
            ->chunkById(10, function ($chapters) {
                foreach ($chapters as $chapter) {
                    UploadChapterItemsMainVideoToStreamServiceJob::dispatch($chapter, $this->videoStream);
                }
            });

        return true;
    }
}
