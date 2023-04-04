<?php

namespace App\Modules\LMS\Shared\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LMSSearchController extends Controller
{
    public function search(Request $request)
    {
        $a = [
            'product' => 'type:5'
        ];
    }
}
