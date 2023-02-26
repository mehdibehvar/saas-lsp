<?php

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;
use App\Modules\CMS\Enums\PostType;

class PartialUpdatePostValidator extends EntityValidator
{
    public function rules(): array
    {
        $validPostsTypes = collect(PostType::cases())->pluck('value')->toArray();
        return [
            'title' => 'nullable|min:2',
            'slug' => ['nullable', 'regex:/^[A-Za-z0-9.-]+$/', Rule::unique('cms_posts', 'slug')->ignore($this->requestData['id'])],
            'type' => ['nullable', Rule::in($validPostsTypes)],
            'content' => 'nullable',
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:20000', // max 20mb filesize
            'media' => 'nullable|mimes:mp3,mp4|max:200000', // max 200mb filesize
            'media_name' => 'required_with:media',
            'tags' => 'nullable|exists:core_terms,id',
            'categories' => 'nullable|exists:core_terms,id',
            'main_category' => 'nullable|exists:core_terms,id',
            // TODO meta data
        ];
    }

    public function hasCustomError(): bool
    {
        if (!empty($this->requestData['main_category']) and !empty($this->requestData['categories']) and !in_array($this->requestData['main_category'], $this->requestData['categories'])) {
            $this->setError('دسته بندی اصلی باید در لیست دسته بندی انتخابی باشد!');

            return true;
        }

        return false;
    }
}
