<?php

namespace Core\Term\Http\Controllers;

use App\Core\Term\Validators\CreateTermValidator;
use App\Services\ResponseFactory\WebResponse;
use Core\Term\Entities\Term;
use Core\Term\Enums\TermType;
use Core\Term\Http\Filters\TermFilter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TermController extends Controller
{
    public function list(Request $request)
    {
        $paginateTerms = (new TermFilter)
            ->byType($request->get('type'))
            ->search($request->get('s'))
            ->with(['posts', 'term'])
            ->latest()
            ->paginate();

        $allTerms = (new TermFilter)
            ->select(['id', 'name_en', 'name_fa', 'type'])
            ->byType($request->get('type'))
            ->latest()
            ->get();

        return WebResponse::appView('module.core.term.list', compact('paginateTerms', 'allTerms'));
    }

    public function create(Request $request)
    {
        $createTermValidator = CreateTermValidator::validateOrFail($request->all())->all();
        $createTermValidator['is_tech'] = (bool)($createTermValidator['is_tech'] ?? false);
        $createTermValidator['meta'] = json_encode([]); // TODO complete this later

        $result = Term::create($createTermValidator);
        return WebResponse::redirectWithParameter('core.term.list', ['type' => $createTermValidator['type']]);
    }
}
