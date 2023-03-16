<?php

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Http\Filters\UsersFilter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/users",
     *     summary="List of users",
     *          *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="s",
     *                     type=""
     *                 ),
     *                 example={"s": "1"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {"id", 1, "real_name", "amir", "email": "amir@gmail.com", "mobile": "09121112222"}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function list(Request $request)
    {
        $usersFilter = new UsersFilter();

        $users = $usersFilter
            ->search($request->get('s'))
            ->get(['id', 'real_name', 'email', 'mobile']);

        return JsonResponse::success('', $users->toArray());
    }
}
