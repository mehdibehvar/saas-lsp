<?php

namespace App\Modules\Survey\Entities;

use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class SurveyItem extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;


    protected $guarded = ['id'];
    protected $table = 'survey_items';

    protected $casts = [
        'validation_rules' => 'array',
        'payload' => 'array',
    ];

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Survey item', 'آیتم ارزیابی');
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(SurveyOption::class);
    }

    public function getIsPaidAttribute()
    {
        $type = $this->attributes['type'];
        if ($type !== SurveyItemType::Payment->value || !auth()->check())
            return false;
        return CartItem::where('entity_type', $this->table)->whereEntityId($this->attributes['id'])->whereHas('cart', function ($q) {
            $q->where('user_id', auth()->id())->where('status', CartStatus::PAID->value);
        })->exists();
    }
}
