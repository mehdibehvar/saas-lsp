<?php
namespace App\Core\User\Services\Auth\Types;

use Illuminate\Contracts\Support\Arrayable;

class AuthFieldPattern implements Arrayable
{
    public function __construct(public string $pattern, public string $message)
    {
    }

    public function toArray()
    {
        return [
            'pattern' => $this->pattern,
            'message' => $this->message
        ];
    }
}
