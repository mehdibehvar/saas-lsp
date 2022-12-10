<?php

namespace Modules\CMS\Validators;

use Core\Contracts\EntityValidator;
use Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;
use Modules\CMS\Enums\PostType;

class StorePostValidator extends EntityValidator
{
    public function rules(): array
    {
        $validPostsTypes = collect(PostType::cases())->pluck('value')->toArray();
        return [
            'title' => 'required|min:2',
            'slug' => 'required|regex:/^[A-Za-z0-9.-]+$/|unique:posts,slug',
            'persona_ids' => 'required|exists:personas,id', // TODO add exists rule after marketing module
            'type' => ['required', Rule::in($validPostsTypes)],
            'deadline' => 'required|date|after_or_equal:today',
            'author_id' => 'required|exists:users,id', // TODO add exists rule after user module
            'note' => 'required',
            'categories' => 'required|exists:terms,id', // TODO complete after make relation
        ];
    }
}
