<?php

namespace Core\Term\Http\Controllers;

use Core\Term\Entities\Term;
use Core\Term\Enums\TermType;
use Core\Term\Http\Filters\TermFilter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TermController extends Controller
{
    public function list(Request $request)
    {
        $paginateCategories = (new TermFilter)
            ->byType(TermType::Category->value)
            ->search($request->get('s'))
            ->with(['posts', 'term'])
            ->latest()
            ->paginate();

        $paginateTags = (new TermFilter)
            ->byType(TermType::Tag->value)
            ->search($request->get('s'))
            ->with(['posts', 'term'])
            ->latest()
            ->paginate();

        $allTerms = Term::select(['id', 'name_en', 'name_fa', 'type'])->latest()->get();
        return app_view('module.core.term.list', compact('paginateCategories', 'paginateTags', 'allTerms'));
    }
}
