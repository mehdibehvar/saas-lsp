<?php

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;
use App\Modules\CMS\Enums\PostType;

class UpdatePostValidator extends EntityValidator
{
    public function rules(): array
    {
        $validPostsTypes = collect(PostType::cases())->pluck('value')->toArray();
        return [
            'title' => 'required|min:2',
            'slug' => ['required', 'regex:/^[A-Za-z0-9.-]+$/', Rule::unique('cms_posts', 'slug')->ignore($this->requestData['id'])],
            'type' => ['required', Rule::in($validPostsTypes)],
            'content' => 'required',
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:20000', // max 20mb filesize
            'media' => 'nullable|mimes:mp3,mp4|max:200000', // max 200mb filesize
            'media_name' => 'required_with:media',
            'tags' => 'required|exists:core_terms,id',
            'categories' => 'required|exists:core_terms,id',
            'main_category' => 'required|exists:core_terms,id',
            // TODO meta data
            // TODO seo keys should be complete
            // TODO properties should be complete
        ];
    }

    public function hasCustomError(): bool
    {
        if (!in_array($this->requestData['main_category'], $this->requestData['categories'])) {
            $this->setError('دسته بندی اصلی باید در لیست دسته بندی انتخابی باشد!');

            return true;
        }

        return false;
    }
}
