<?php

namespace Core\Term\Http\Controllers;

use Core\Term\Enums\TermType;
use Core\Term\Http\Filters\TermFilter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TermController extends Controller
{
    public function list(Request $request)
    {
        $terms = (new TermFilter)
            ->search($request->get('s'))
            ->with(['posts', 'term'])
            ->latest()
            ->paginate();
        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);
        return app_view('module.core.term.list', compact('categories', 'tags'));
    }
}
