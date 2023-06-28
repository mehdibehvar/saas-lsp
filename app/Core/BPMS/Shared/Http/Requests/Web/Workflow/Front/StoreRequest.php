<?php

namespace App\Core\BPMS\Shared\Http\Requests\Web\Workflow\Front;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'workflow' => 'required|numeric|exists:bpm_workflows,id',
            'source' => 'nullable|numeric',
            'product_id' => 'required|numeric|exists:products,id',
            'creator_id' => 'nullable|numeric',
            'priority' => 'nullable|string',
            'fullname' => 'required|fullName|string',
            'mobile' => 'required|mobile',
            'email' => 'required|email',
            'description' => 'required',
            'time2call' => 'required',
            'owner' => 'nullable|numeric',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
