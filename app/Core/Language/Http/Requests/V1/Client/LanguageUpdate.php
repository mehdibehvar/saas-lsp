<?php

namespace App\Core\Language\Http\Requests\V1\Client;

use Illuminate\Foundation\Http\FormRequest;

class LanguageUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'key' => 'required|string|min:2',
            'name' => 'required|string|min:3',
            'icon' => 'required|string',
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
