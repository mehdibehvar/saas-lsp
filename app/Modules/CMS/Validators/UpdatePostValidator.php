<?php

namespace Modules\CMS\Validators;

use Core\Contracts\EntityValidator;
use Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;
use Modules\CMS\Enums\PostType;

class UpdatePostValidator extends EntityValidator
{
    public function rules(): array
    {
        $validPostsTypes = collect(PostType::cases())->pluck('value')->toArray();
        return [
            'title' => 'required|min:2',
            'slug' => ['required', 'regex:/^[A-Za-z0-9.-]+$/', Rule::unique('posts', 'slug')->ignore($this->requestData['id'])],
            'type' => ['required', Rule::in($validPostsTypes)],
            'content' => 'required',
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:20000', // max 20mb filesize
            'media' => 'nullable|mimes:mp3,mp4|max:200000', // max 200mb filesize
            'media_name' => 'required_with:media',
            // 'category', // TODO complete after make relation
            // TODO meta data
            // TODO seo keys should be complete
            // TODO properties should be complete
        ];
    }
}
