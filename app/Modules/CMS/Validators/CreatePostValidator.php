<?php

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;
use App\Modules\CMS\Enums\PostType;

class CreatePostValidator extends EntityValidator
{
    public function rules(): array
    {
        $validPostsTypes = collect(PostType::cases())->pluck('value')->toArray();
        return [
            'title' => 'required|min:2',
            'slug' => 'required|unique:cms_posts,slug',
            'persona_ids' => 'nullable|exists:core_personas,id',
            'type' => ['required', Rule::in($validPostsTypes)],
            'deadline' => 'nullable|date|after_or_equal:today',
            'author_id' => 'required|exists:users,id',
            'note' => 'nullable',
            'tags' => 'nullable|exists:core_terms,id',
            'categories' => 'nullable|exists:core_terms,id',
            'main_category' => 'required|exists:core_terms,id',
            'unique_id' => 'string|size:36',
        ];
    }

    public function hasCustomError(): bool
    {
//        if (!in_array($this->requestData['main_category'], $this->requestData['categories'])) {
//            $this->setError('دسته بندی اصلی باید در لیست دسته بندی انتخابی باشد!');
//
//            return true;
//        }

        return false;
    }
}
