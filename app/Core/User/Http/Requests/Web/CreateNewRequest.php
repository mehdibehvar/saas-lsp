<?php

namespace App\Core\User\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class CreateNewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'task_id' => 'required|numeric|exists:tasks,id',
            'fullname' => 'required|string|fullName',
            'email' => 'required|email|exists:users,email',
            'mobile' => 'required|mobile|exists:users,mobile',
            'check' => 'required|numeric|in:0,1',
            'send-infos' => 'required',
            'mobile-verified' => 'required'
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
