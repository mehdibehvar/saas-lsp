<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\BaseRequest;

class StatsRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
//            "keys" => ["required", "array", "min:1"],
//            "keys.*" => ["string"],
        ];
    }
}
