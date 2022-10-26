<?php

namespace Modules\CMS\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CMSController extends Controller
{
    public function index()
    {
        dd(User::all());
        return 'index';
    }
}
