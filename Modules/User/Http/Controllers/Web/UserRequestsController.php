<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\Lang;
use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\User\Entities\User;
use Modules\User\Entities\UserRequest;
use Modules\User\Enums\UserRequestStatus;
use Modules\User\Enums\UserRequestType;
use Modules\User\Http\Requests\Web\UserRequest\ListRequest;
use Services\User\UserService;

class UserRequestsController extends Controller
{
    const PER_PAGE = 20;

    public function __construct(private readonly UserService $userService,
                                private readonly Lang        $lang)
    {
        $this->userService->canWithForbiddenPage(['marketing_agent', 'marketing_manager']);
    }

    public function list(ListRequest $request)
    {
        $searchKeyword = $this->lang::toEnglish($request->get('s'));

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
