<?php

namespace App\Modules\Marketing\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MarketingController extends Controller
{
    public function index()
    {
        //return view('marketing::index');
    }

    public function create()
    {
        //return view('marketing::create');
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //return view('marketing::show');
    }

    public function edit($id)
    {
        //return view('marketing::edit');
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
