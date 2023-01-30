<?php

namespace Modules\Survey\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return WebResponse::appView('module.survey.list');
    }

    public function add()
    {

        return WebResponse::appView('module.survey.form-add', get_defined_vars());
    }

    public function store()
    {
        
    }

}
