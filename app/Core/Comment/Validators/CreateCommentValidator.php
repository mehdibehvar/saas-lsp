<?php

namespace App\Core\Comment\Validators;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateCommentValidator extends EntityValidator
{
    public function rules(): array
    {
        $validStatus = collect(CommentStatus::cases())->pluck('value')->toArray();
        return [
            'author_id' => ['nullable', Rule::exists('users', 'id')],
            'user_code' => ['nullable', Rule::exists('users', 'code')],
            'author_email' => 'required|email',
            'author_name' => 'required|min:3',
            'content' => 'required',
            'meta' => 'nullable',
            'status' => ['nullable', Rule::in($validStatus)],
            'parent_id' => ['nullable', Rule::exists('core_comments', 'id')],
            'ip' => 'nullable|ipv4|ipv6',
            'rate' => 'nullable|numeric|min:0|max:5',
        ];
    }
}
