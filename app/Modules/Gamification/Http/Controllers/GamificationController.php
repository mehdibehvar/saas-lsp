<?php

namespace Modules\Gamification\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GamificationController extends Controller
{
    public function index()
    {
        return view('gamification::index');
    }

    public function create()
    {
        return view('gamification::create');
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        return view('gamification::show');
    }

    public function edit($id)
    {
        return view('gamification::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
