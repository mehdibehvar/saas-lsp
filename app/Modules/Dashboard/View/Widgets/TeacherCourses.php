<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\View\Component;

class TeacherCourses extends Component
{
    public function render()
    {
        $user = UserService::user();
        $products = Product::query()
            ->whereJsonContains('teachers', [['id' => $user->id]])
            ->limit(10)
            ->get();


        return WebResponse::view(
            'modules.dashboard.widgets.teacher-courses',
            compact('products')
        );
    }
}
