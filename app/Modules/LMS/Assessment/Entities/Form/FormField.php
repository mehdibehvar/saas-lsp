<?php

namespace App\Modules\LMS\Assessment\Entities\Form;

use Illuminate\Database\Eloquent\Model;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read int $id
 * @property-read int $item_id
 * @property-read string $type
 * @property-read string $title
 * @property-read string $subtitle
 * @property-read Option[] $options
 * @property-read Properties[] $properties
 * @property-read int $order
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 *
 * relations
 * @property-read ProductItem $form
 * */
class FormField extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'lms_form_fields';

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Form field', 'فیلد فرم');
	}

    public static function new(ProductItem $item, string $type, string $title, int $order, string $subtitle = '', array $options = [], array $properties = []): self
    {
        $formField = new self();
        $formField->item()->associate($item);
        $formField->type = $type;
        $formField->title = $title;
        $formField->order = $order;
        if (!empty($subtitle))
            $formField->subtitle = $subtitle;
        if (!empty($options))
            $formField->options = $options;
        if (!empty($properties))
            $formField->properties = $properties;

        return $formField;
    }

    public function next()
    {
        return self::where('item_id', $this->attributes['item_id'])
            ->where('order', '>', $this->attributes['order'])
            ->orderBy('order')
            ->first();
    }

    public function prev()
    {
        return self::where('item_id', $this->attributes['item_id'])
            ->where('order', '<', $this->attributes['order'])
            ->orderByDesc('order')
            ->first();
    }

    public static function getNotAnsweredFields(int $item_id)
    {
        $fields = self::where('item_id', $item_id)->get();
        return self::whereNotIn('id', FormFieldValue::whereIn('field_id', $fields->pluck('id')->toArray())
            ->pluck('field_id')
            ->toArray())
            ->where('order', '!=', 0)->orderBy('order')->get();
    }

    /*Relations*/
    public function item(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class);
    }

    /*Attributes*/
    public function setPropertiesAttribute($value)
    {

    }

    public function getPropertiesAttribute(): Properties
    {
        $propertiesAsArray = json_decode($this->attributes['properties'], true);

        return new Properties($propertiesAsArray);
    }

    public function setOptionsAttribute()
    {

    }

    public function getOptionsAttribute(): array
    {
        $optionsAsArray = json_decode($this->attributes['options'], true);
        $options = [];

        foreach ($optionsAsArray as $option => $value) {
            $options[] = new Option($option, $value);
        }

        return $options;
    }
}
