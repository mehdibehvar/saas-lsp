<?php

namespace App\Core\Platform\Quickbar\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;

class QuickbarLinks extends Component
{
    public function render()
    {
        $userId = UserService::userId();
        $links = QuickbarLink::query()
            ->with('icon')
            ->where('is_active', '=', 1)
            ->where(function (Builder $query) use ($userId) {
                $query->where('is_global', '=', 1)
                    ->orWhere('user_id', '=', $userId);
            })
            ->orderBy('order')
            ->select(['icon_class', 'title', 'url', 'order', 'is_external'])
            ->get();

        return WebResponse::view('Component::quickbar', compact('links'));
    }
}
