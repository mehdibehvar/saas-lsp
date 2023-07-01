<?php

namespace App\Modules\LMS\Assessment\Entities\Form;

use Illuminate\Database\Eloquent\Model;
use App\Modules\LMS\Assessment\Enums\FormType;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read int $int
 * @property-read int $field_id
 * @property-read Value $value
 * */
class FormFieldValue extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'lms_form_field_values';

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Form field value', 'مقادیر فیلد فرم');
	}


    public static function new(int $formFieldId, array $value): self
    {
        $formFieldValue = new self;
        $formFieldValue->field_id = $formFieldId;
        $formFieldValue->value = $value;

        return $formFieldValue;
    }

    public function answer(string $key, $value)
    {
        $formFieldProperties = $this->formField->properties;
        if ($formFieldProperties->hasEditable()) {
            if (!$formFieldProperties->isEditable()) {
                throw new \InvalidArgumentException('فیلد ' . $this->formField->title . ' قابل ویرایش نمی باشد');
            }
        }

        $this->value = [$key => $value];
        $this->save();
    }

    /*Relations*/
    public function formField(): BelongsTo
    {
        return $this->belongsTo(FormField::class, 'field_id');
    }

    /*Attributes*/
    public function getValueAttribute()
    {

    }

    public function setValueAttribute($value)
    {
        $currentValue = json_decode($this->attributes['value'], true) ?? [];

        $fieldKey = FormType::from_value($this->formField->type)->key();
        if ($fieldKey == 'text' or $fieldKey == 'textarea') {
            if (!empty($currentValue)) {
                $currentValue[array_key_last($currentValue)] = $value[array_key_first($value)];
            } else {
                $currentValue[array_key_first($value)] = $value[array_key_first($value)];
            }
        }

        if ($fieldKey == 'check_box' or $fieldKey == 'select_box') {
            $explodedValue = explode('|', $value[array_key_first($value)]);

            if (!empty($currentValue)) {
                $currentValue[array_key_last($currentValue)] += [$explodedValue[0] => $explodedValue[1]];
            } else {
                $currentValue[array_key_first($value)] = [$explodedValue[0] => $explodedValue[1]];
            }
        }

        if ($fieldKey == 'radio_button') {
            if (!empty($currentValue)) {
                $currentValue[array_key_last($currentValue)] = $value[array_key_first($value)];
            } else {
                $currentValue[array_key_first($value)] = $value[array_key_first($value)];
            }
        }

        $this->attributes['value'] = json_encode($currentValue);
    }

    private function handleValueForFormTypes($formType)
    {

    }

}
