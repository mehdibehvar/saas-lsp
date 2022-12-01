<?php

namespace Modules\CMS\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\User\Entities\User;

class CMSController extends Controller
{
    public function index()
    {
        dd(User::all());
        return 'index';
    }
}
