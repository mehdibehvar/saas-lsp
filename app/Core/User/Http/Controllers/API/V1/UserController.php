<?php

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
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
        $with = json_decode($request->get('with') ?? '', true) ?? [];
        $filter = json_decode($request->get('filter') ?? '', true) ?? [];
        $columns = json_decode($request->get('columns') ?? '', true) ?? [];
        $columns = empty($columns) ? ['*'] : $columns;


        $usersFilter = new UsersFilter();
        $users = $usersFilter
            ->search($request->get('s'))
            ->with($with)
            ->filter($filter)
            ->cloneQuery();

        if ($request->has('order_by')) {
            $users = $users->orderBy('id', $request->get('order_by'));
        }

        $users = $users->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $columns);

        return JsonResponse::success('', $users->toArray());
    }

    public function find(Request $request, $id)
    {
        $with = json_decode($request->get('with') ?? '', true) ?? [];
        $usersFilter = new UsersFilter();
        $user = $usersFilter
            ->with($with)
            ->cloneQuery()
            ->find($id);

        return JsonResponse::success('', $user->toArray());
    }
}
