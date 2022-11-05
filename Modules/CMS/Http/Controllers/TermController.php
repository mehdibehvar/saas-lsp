<?php

namespace Modules\CMS\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Routing\Controller;
use Modules\CMS\Entities\Term;
use Modules\CMS\Enums\TermType;
use Modules\CMS\Http\Requests\StoreCategoryRequest;

class TermController extends Controller
{
    public function create()
    {
        $categories = Term::select(['id', 'name_fa', 'name_en'])->where('type', TermType::Category)->get();
        return view('cms::category-create', compact('categories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->all();
        $data['is_tech'] = (bool)$request->input('is_tech') ?? false;
        $result = Term::create($data);
        dump($result->toArray());
        return 'Term (category) created successfully!';
    }
}
