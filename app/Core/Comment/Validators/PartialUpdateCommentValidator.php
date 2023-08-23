<?php

namespace App\Core\Comment\Validators;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class PartialUpdateCommentValidator extends EntityValidator
{
    public function rules(): array
    {
        $validStatus = collect(CommentStatus::cases())->pluck('value')->toArray();
        return [
            'author_id' => ['nullable', Rule::exists('users', 'id')],
            'author_email' => 'nullable|email',
            'author_name' => 'nullable|min:3',
            'content' => 'nullable',
            'meta' => 'nullable',
            'status' => ['nullable', Rule::in($validStatus)],
            'parent_id' => ['nullable', Rule::exists('core_comments', 'id')],
            'ip' => 'ipv4|ipv6',
        ];
    }
}
