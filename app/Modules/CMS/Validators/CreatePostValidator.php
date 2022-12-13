<?php

namespace Modules\CMS\Validators;

use Core\Contracts\EntityValidator;
use Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;
use Modules\CMS\Enums\PostType;

class CreatePostValidator extends EntityValidator
{
    public function rules(): array
    {
        $validPostsTypes = collect(PostType::cases())->pluck('value')->toArray();
        return [
            'title' => 'required|min:2',
            'slug' => 'required|regex:/^[A-Za-z0-9.-]+$/|unique:posts,slug',
            'persona_ids' => 'required|exists:personas,id',
            'type' => ['required', Rule::in($validPostsTypes)],
            'deadline' => 'required|date|after_or_equal:today',
            'author_id' => 'required|exists:users,id',
            'note' => 'required',
            'tags' => 'required|exists:terms,id',
            'categories' => 'required|exists:terms,id',
            'main_category' => 'required|exists:terms,id',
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
