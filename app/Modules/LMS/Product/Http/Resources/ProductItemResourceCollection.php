<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Product\Http\Resources;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Media\Enums\MediaCollectionEnum;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductItemResourceCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                      => $this->id,
            'root_item'               => $this->root_item,
            'parent_id'               => $this->parent_id,
            'product_id'              => $this->product_id,
            'type'                    => $this->type,
            'type_en'                 => strtolower($this->type->name),
            'type_fa'                 => $this->type->toPersian(),
            'title'                   => $this->title,
            'description'             => $this->description,
            'is_demo'                 => $this->is_demo,
            'is_wrapper'              => $this->is_wrapper,
            'payload'                 => $this->payload,
            'order'                   => $this->order,
            'creator_id'              => $this->creator_id,
            'published_at'            => $this->published_at,
            'scheduled_for'           => $this->scheduled_for,
            'deleted_at'              => $this->deleted_at,
            'created_at'              => $this->created_at,
            'updated_at'              => $this->updated_at,
            'is_published'            => $this->is_published,
            'items_count'             => $this->published_children_count,
            'attachment_duration_sum' => $this->attachment_duration_sum,
            'main_video'              => $this->getMainVideo(),
            'other_attachments'       => $this->getAttachmentsWithout(AttachmentType::MAIN_VIDEO),
            'watch_item_link'         => route('course.item', [$this->product->slug, $this->parent_id, $this->id]),
            'locked'                  => $this->locked,
        ];
    }

    private function getMainVideo(): array
    {
//        $mainVideo = $this->attachments->where('type', AttachmentType::MAIN_VIDEO)->first();
        $mainVideo = $this->getFirstMedia(MediaCollectionEnum::VIDEO->value);
        if (!$mainVideo) {
            return [];
        }

        return [
            'title'     => $mainVideo->title,
            'full_url'  => $mainVideo->getFullUrl(),
            'stream_id' => $mainVideo->stream_id,
            'duration'  => isset($mainVideo->meta['duration']) ? $mainVideo->meta['duration'] : 0,
        ];
    }

    private function getAttachmentsWithout(AttachmentType ...$type): array
    {
        $otherAttachments = $this->attachments->whereNotIn('type', $type)->toArray();

        foreach ($otherAttachments as $key => $attachment) {
            if (null !== $attachment && null === $otherAttachments[$key]['url']) {
                $otherAttachments[$key]['full_url'] = '';

                continue;
            }

            $otherAttachments[$key]['full_url'] = storage_url($otherAttachments[$key]['url']);
        }

        return $otherAttachments;
    }
}
