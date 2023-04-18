<?php

namespace App\Modules\LMS\Product\Entities;

use App\Core\General\Utilities\DateTime;
use App\Core\User\Entities\User;
use App\Core\General\Utilities\Lang;
use App\Modules\LMS\Product\Enums\CareerPathAttachmentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class CareerPath extends Model
{
    use SoftDeletes;

    public $table = 'lms_career_paths';

    protected $casts = [
        'notes' => 'array',
        'meta' => 'array',
    ];

    protected $guarded = [];

    /*Functions*/
    public function addAttachment(array $data, string $type)
    {
        $notes = $this->notes ?? [];

        if (CareerPathAttachmentType::Voice->value == $type) {
            $notes[] = [
                'id' => count($notes) + 1,
                'user_id' => $data['user_id'],
                'full_name' => User::find($data['user_id'])->real_name,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'persian_created_at' => DateTime::toJalaliWithPersianNumber(Carbon::now()->format('Y-m-d H:i:s')),
                'type' => CareerPathAttachmentType::Voice->value,
                'content' => $data['url'],
                'size' => $data['size']
            ];
        } elseif (CareerPathAttachmentType::Text->value == $type) {
            $notes[] = [
                'id' => count($notes) + 1,
                'user_id' => $data['user_id'],
                'full_name' => User::find($data['user_id'])->real_name,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'persian_created_at' => DateTime::toJalaliWithPersianNumber(Carbon::now()->format('Y-m-d H:i:s')),
                'type' => CareerPathAttachmentType::Text->value,
                'content' => $data['content'],
                'size' => strlen($data['content']),
            ];
        }

        $this->attributes['notes'] = json_encode($notes);

        $this->save();
        return $this;
    }


    public function updateAttachment(int $id, $data, string $type)
    {
        $notes = $this->notes ?? [];

        foreach ($notes as $key => $note) {
            if ($note['id'] == $id) {
                if ($note['type'] != $type) {
                    throw new \InvalidArgumentException('نوع پیوست نمیتواند متفاوت باشد');
                }
                $notes[$key]['content'] = $data['content'];
                if (CareerPathAttachmentType::Voice->value == $type) {
                    $notes[$key]['size'] = $data['size'];
                    $notes[$key]['type'] = CareerPathAttachmentType::Voice->value;
                    $notes[$key]['user_id'] = $data['user_id'];
                    $notes[$key]['full_name'] = User::find($data['user_id'])->real_name;
                } else {
                    $notes[$key]['size'] = strlen($data['content']);
                    $notes[$key]['type'] = CareerPathAttachmentType::Text->value;
                    $notes[$key]['user_id'] = $data['user_id'];
                    $notes[$key]['full_name'] = User::find($data['user_id'])->real_name;
                }

                $this->notes = array_values($notes);
                $this->save();
            }
        }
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
