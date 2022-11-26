<?php

namespace Modules\Support\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class EditTopicRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        /*if(!is_null($content) && mb_strlen(strip_tags($content)) < 10)
            return ResponseFactory::json([ 'success' => false, 'message' => 'پاسخ ارسالی باید حداقل ۱۰ حرف باشد' ],403);

        if(!is_null($title) && mb_strlen(strip_tags($title)) < 10)
            return ResponseFactory::json([ 'success' => false, 'message' => 'عنوان تاپیک باید حداقل ۱۰ حرف باشد' ],403);*/

        return [
            'title' => 'nullable|min:10',
            'content' => 'nullable|min:30',
            'attachment' => 'nullable|file',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                                 'message' => $validator->errors(),
                                 'success' => false
                             ], 403));
    }

    public function messages()
    {
        return [
            'title.min' => 'عنوان سوال باید حداقل 10 کاراکتر باشد.',
            'content.min' => 'توضیحات سوال باید حداقل 30 کاراکتر باشد.',
        ];
    }
}
