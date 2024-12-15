<?php

namespace App\Http\Controllers\API\V3\Client;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Http\Controllers\BaseClientAPIController;
use App\Services\Stats\StatService;
use App\Validators\StatsValidator;
use Illuminate\Http\Request;

class StatsController extends BaseClientAPIController
{
    /**
     * @throws ValidateException
     */
    public function stats(Request $request)
    {
        $validator = StatsValidator::validateOrFail($request->all());

        return resolve(StatService::class)->getStats($validator->only(['keys']));
    }
}
