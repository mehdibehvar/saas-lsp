<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ProductStatService
{
    public function __construct(private Product $product)
    {
    }

    public function uploadedMainVideosToStreamServiceCount(): int
    {
        return HasAttachment::query()
            ->join('lms_product_items', 'core_entity_has_attachment.entity_id', '=', 'lms_product_items.id')
            ->join('core_attachments', 'core_attachments.id', '=', 'core_entity_has_attachment.attachment_id')
            ->where('core_entity_has_attachment.entity_type', 'lms_product_items')
            ->where('lms_product_items.product_id', $this->product->id)
            ->where('lms_product_items.type', ProductItemType::Video)
            ->where('core_attachments.type', AttachmentType::MAIN_VIDEO)
            ->whereNotNull('core_attachments.stream_id')
            ->count();
    }

    public function productItemsThatHaveMainVideoCount(): int
    {
        return HasAttachment::query()
            ->join('lms_product_items', 'core_entity_has_attachment.entity_id', '=', 'lms_product_items.id')
            ->join('core_attachments', 'core_attachments.id', '=', 'core_entity_has_attachment.attachment_id')
            ->where('core_entity_has_attachment.entity_type', 'lms_product_items')
            ->where('lms_product_items.product_id', $this->product->id)
            ->where('lms_product_items.type', ProductItemType::Video)
            ->where('core_attachments.type', AttachmentType::MAIN_VIDEO)
            ->count();
    }
}
