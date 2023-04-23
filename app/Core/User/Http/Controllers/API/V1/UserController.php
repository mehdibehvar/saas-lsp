<?php

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\General\DTOs\APIDTO;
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
        $apiDTO = APIDTO::fromRequest($request);

        $users = $apiDTO->filterInstance(new UsersFilter());

        if ($request->has('order_by')) {
            $users = $users->orderBy('id', $request->get('order_by'));
        }

        $users = $users->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDTO->getColumns());

        return JsonResponse::success('', ($users?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $with = json_decode($request->get('with') ?? '', true) ?? [];
        $usersFilter = new UsersFilter();
        $user = $usersFilter
            ->with($with)
            ->cloneQuery()
            ->orWhere('slug', $id)
            ->orWhere('id', $id)
            ->first();

        return JsonResponse::success('', ($user?->toArray() ?? []));
    }


    public function me(Request $request)
    {
        return JsonResponse::success('', $request->user()->toArray());
    }
}
