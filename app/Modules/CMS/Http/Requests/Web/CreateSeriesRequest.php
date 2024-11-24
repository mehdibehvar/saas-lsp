<?php

namespace App\Modules\CMS\Http\Requests\Web;

use App\Http\Requests\BaseRequest;


class CreateSeriesRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'slug' => 'required|string',
            'title_fa' => 'required|min:10|max:255|string',
            'title_en' => 'required|min:10|max:255|string',
            'type' => 'required',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|string',
            'status' => 'nullable|string',
            'cache' => 'nullable|json',
            'created_by' => 'required|int',
        ];
    }

    public function messages(): array
    {
        return [
            'title_fa.min' => 'عنوان فارسی سری باید حداقل 10 کاراکتر باشد.',
            'title_en.min' => 'عنوان انگلیسی سری باید حداقل 10 کاراکتر باشد.',
            'slug.required' => 'نامک سری الزامی است.',
            'title_fa.required' => 'عنوان فارسی سری الزامی است.',
            'title_en.required' => 'عنوان انگلیسی سری الزامی است.',
            'type.required' => 'نوع سری الزامی است.',
            'created_by.required' => 'ایجاد کننده سری الزامی است.',
        ];
    }

    public function attributes(): array
    {
        return [
            'slug' => 'نامک',
            'title_fa' => 'عنوان فارسی',
            'title_en' => 'عنوان انگلیسی',
            'type' => 'نوع',
            'description' => 'توضیحات',
            'thumbnail' => 'تصویر',
            'status' => 'وضعیت',
            'cache' => 'کش',
            'created_by' => 'ایجاد کننده',
        ];
    }
}
