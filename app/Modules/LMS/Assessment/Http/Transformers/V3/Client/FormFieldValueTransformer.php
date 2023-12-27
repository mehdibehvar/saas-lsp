<?php

namespace App\Modules\LMS\Assessment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Assessment\Entities\FormFieldValue;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\FormFieldTransformer;

class FormFieldValueTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'formField',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'form_filed_id',
		'value',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'form_filed_id',
		'value',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'form_filed_id',
		'value',
	];*/

    public function includeFormField(FormFieldValue $formFieldValue): Item
    {
        $formField = $formFieldValue->formField;

        return $this->item($formField, new FormFieldTransformer($this->request), 'formField');
    }

}
