<?php

namespace App\Core\Platform\Quickbar\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;

class QuickbarLinks extends Component
{
    public function __construct(public $menus)
    {}

    public function render()
    {
        $links = QuickbarLink::query()
            ->with('icon')
            ->where('is_active', '=', true)
            ->where(function (Builder $query) {
                $query->where('is_global', '=', true)
                    ->orWhere('user_id', '=', UserService::userId());
            })
            ->orderBy('order')
            ->select(['icon_class', 'title', 'url', 'order', 'is_external'])
            ->get();
        $menus = $this->menus;
        return WebResponse::view('Component::quickbar', compact('links','menus'));
    }
}
