<?php

namespace Modules\Support\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\Support\Enums\Subject;

class OpenTopicRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        /*if(mb_strlen($title) < 10)
            return ResponseFactory::json(['success' => false,'message' => 'عنوان سوال باید حداقل 10 کاراکتر باشد'],403);

        if(mb_strlen($content) < 30)
            return ResponseFactory::json(['success' => false,'message' => 'توضیحات سوال باید حداقل 30 کاراکتر باشد'],403);*/

        return [
            'title' => 'required|min:10',
            'content' => 'required|min:30',
            'attachment' => 'nullable|file',
            'subject' => 'nullable|in:'.Subject::TIP.','.Subject::QUESTION,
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

    public function attributes()
    {
        return [
            'title' => 'عنوان',
            'content' => 'محتوا',
            'attachment' => 'فایل ضمیمه',
            'subject' => 'موضوع',
        ];
    }

    public function messages()
    {
        return [
            'title.min' => 'عنوان سوال باید حداقل 10 کاراکتر باشد.',
            'content.min' => 'توضیحات سوال باید حداقل 30 کاراکتر باشد.',
        ];
    }
}
