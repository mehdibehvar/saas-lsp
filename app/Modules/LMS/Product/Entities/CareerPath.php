<?php

namespace App\Modules\LMS\Product\Entities;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\DateTime;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Enums\CareerPathAttachmentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class CareerPath extends Model
{
    use SoftDeletes, HasAttachment;

    public $table = 'lms_career_paths';

    protected $casts = [
        'notes' => 'array',
        'meta' => 'array',
    ];

    protected $guarded = [];

    /*Functions*/
    public function addTextNote(int $userId, string $content): self
    {
        $notes = $this->notes ?? [];

        $notes[] = [
            'id' => count($notes) + 1,
            'user_id' => $userId,
            'full_name' => User::find($userId)->real_name,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'persian_created_at' => DateTime::toJalaliWithPersianNumber(Carbon::now()->format('Y-m-d H:i:s')),
            'type' => CareerPathAttachmentType::Text->value,
            'content' => $content,
            'size' => strlen($content),
        ];


        $this->attributes['notes'] = json_encode($notes);

        $this->save();

        return $this;
    }

    public function updateTextNote(int $id, int $userId, string $content): void
    {
        $notes = $this->notes ?? [];

        foreach ($notes as $key => $note) {
            if ($note['id'] == $id) {
                $notes[$key]['content'] = $content;

                $notes[$key]['size'] = strlen($content);
                $notes[$key]['type'] = CareerPathAttachmentType::Text->value;
                $notes[$key]['user_id'] = $userId;
                $notes[$key]['full_name'] = User::find($userId)->real_name;

                $this->notes = array_values($notes);
                $this->save();
            }
        }
    }

    public function getNotesAndAttachments(): array
    {
        $attachments = array_merge($this->attachments()->get()->toArray() ?? [], $this->notes ?? []);
        foreach ($attachments as $key => $attachment) {
            if (is_int($attachment['type'])) {
                $attachments[$key]['type'] = AttachmentType::valueToEnglish($attachment['type']);
                $attachments[$key]['user_id'] = $attachments[$key]['created_by'];
                $attachments[$key]['content'] = Storage::url($attachments[$key]['url']);
                $attachments[$key]['full_name'] = User::find($attachments[$key]['user_id'])->display_name;
                $attachments[$key]['persian_created_at'] = DateTime::toJalaliWithPersianNumber($attachments[$key]['created_at']);
                unset($attachments[$key]['created_by'], $attachments[$key]['pivot'], $attachments[$key]['url'], $attachments[$key]['stream_service'], $attachments[$key]['stream_id']);
            }
        }

        return $attachments;
    }

    /*Relations*/
    public function careerPathItems(): HasMany
    {
        return $this->hasMany(CareerPathItem::class);
    }

    public function products(): HasManyThrough
    {
        return $this->HasManyThrough(Product::class, CareerPathItem::class, 'career_path_id', 'id', 'id', 'item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
