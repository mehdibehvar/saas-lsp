<?php

namespace App\Core\BI\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class TeacherCourses extends Component
{
    public function render()
    {
        $user = Auth::user();
        $products = Product::query()
            // TODO: check json columns.
            ->whereJsonContains('teachers', ['id' => (string)$user->id])
            ->orWhereJsonContains('teachers', ['id' => $user->id])
            ->get();


        return WebResponse::view(
            'modules.dashboard.widgets.teacher-courses',
            compact('products')
        );
    }
}
