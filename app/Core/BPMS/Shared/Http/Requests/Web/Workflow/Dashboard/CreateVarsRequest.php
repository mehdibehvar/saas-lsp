<?php

namespace App\Core\BPMS\Shared\Http\Requests\Web\Workflow\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class CreateVarsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type' => 'required|in:string,int,float,datetime,boolean',
            'name' => 'required|string',
            'name_fa' => 'required|string',
            'validation' => 'required|string',
            'description' => 'required|string',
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
