<?php

namespace App\Core\User\Http\Controllers;

use App\Services\Access\AccessService;
use App\Core\General\Utilities\Lang;
use App\Core\General\Utilities\ResponseFactory;
use App\Core\User\Entities\User;
use App\Core\User\Entities\UserRequest;
use App\Core\User\Http\Requests\Web\UserRequest\ListRequest;
use Illuminate\Routing\Controller;

class UserRequestsController extends Controller
{
    const PER_PAGE = 20;

    public function __construct()
    {
    }

    public function list(ListRequest $request)
    {
        AccessService::redirectToForbiddenPageIfDoesNotHaveTheRole(['marketing_agent', 'marketing_manager']);

        $searchKeyword = Lang::toEnglish($request->get('s'));

        $userRequests = null;
        if (!empty($searchKeyword) and strlen($searchKeyword) >= 1) {
            $userQuery = User::query();
            $usersId = $userQuery->where('display_name', 'like', "%$searchKeyword%")
                ->orWhere('email', 'like', "%$searchKeyword%")
                ->orWhere('mobile', 'like', "%$searchKeyword%")->pluck('id')->toArray();

            $userRequests = UserRequest::whereIn('user_id', $usersId)->latest('created_at')->paginate(self::PER_PAGE);
        } else {
            $userRequests = UserRequest::where('status', '!=', UserRequestStatus::PENDING)->latest('created_at')->paginate(self::PER_PAGE);
        }

        $pendingRequests = UserRequest::getPendingRequests();
        return ResponseFactory::view('app.customers.requests.index', compact('pendingRequests', 'userRequests'));
    }
}
