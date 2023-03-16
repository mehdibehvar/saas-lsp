<?php

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Http\Filters\UsersFilter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function list(Request $request)
    {
        $usersFilter = new UsersFilter();

        $users = $usersFilter
            ->search($request->get('s'))
            ->get(['id', 'real_name', 'email', 'mobile']);

        return JsonResponse::success('', $users->toArray());
    }
}
