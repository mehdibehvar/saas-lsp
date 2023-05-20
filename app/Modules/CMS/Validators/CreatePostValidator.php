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
            'slug' => 'required|regex:/^[A-Za-z0-9.-]+$/|unique:cms_posts,slug',
            'persona_ids' => 'required|exists:core_personas,id',
            'type' => ['required', Rule::in($validPostsTypes)],
            'deadline' => 'required|date|after_or_equal:today',
            'author_id' => 'required|exists:users,id',
            'note' => 'required',
            'tags' => 'required|exists:core_terms,id',
            'categories' => 'required|exists:core_terms,id',
            'main_category' => 'required|exists:core_terms,id',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!in_array($this->requestData['main_category'][0], $this->requestData['categories'])) {
            $this->setError('دسته بندی اصلی باید در لیست دسته بندی انتخابی باشد!');

            return true;
        }

        return false;
    }
}
