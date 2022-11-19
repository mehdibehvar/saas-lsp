<?php

namespace Modules\CMS\Http\Controllers\Web;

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
