<?php

namespace App\Core\General\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class GloballySearchController
{
    private const itemsPerPage = 20;

    public function search(Request $request)
    {
        $searchKey = $request->get('s');
        if (empty($searchKey)) {
            return JsonResponse::unprocessableEntity('نتیجه ای یافت نشد!');
        }


    }
}
