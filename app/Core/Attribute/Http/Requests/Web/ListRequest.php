<?php

declare(strict_types=1);

namespace App\Core\Attribute\Http\Requests\Web;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ListRequest extends BaseRequest
{
    private array $withWhileList = [
        'categories',
        'values',
    ];

    public function rules()
    {
        return [
            'with' => ['nullable', 'string', Rule::in($this->withWhileList)],
        ];
    }
}
