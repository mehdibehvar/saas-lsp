<?php

namespace App\Core\Term\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Events\TermCreated;
use App\Core\Term\Events\TermDeleted;
use App\Core\Term\Events\TermUpdated;
use App\Core\Term\Validators\CreateTermValidator;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Core\Term\Http\Filters\TermFilter;
use App\Core\Term\Validators\UpdateTermValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;

class TermController extends Controller
{
    private array $children = [];

    public function list(Request $request)
    {
        if (!$request->has('type') || ($request->get('type') != 'tag' && !$request->has('module')))
            abort(401);

        $module = $request->get('type') == TermType::Tag->value ? '' : $request->get('module');

        $paginateTerms = (new TermFilter)
            ->byType($request->get('type'))
            ->byModule($module)
            ->search($request->get('s'))
            ->with(['posts', 'term'])
            ->latest()
            ->paginate();

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'terms' => $paginateTerms,
            ]);
        }

        $allTerms = (new TermFilter)
            ->select(['id', 'name_en', 'name_fa', 'type'])
            ->byType($request->get('type'))
            ->byModule($request->get('module'))
            ->latest()
            ->get();

        $modules = TermModule::cases();

        return WebResponse::view('modules.core.term.list', compact('paginateTerms', 'allTerms', 'modules'));
    }

    public function create(Request $request)
    {
        $createTermValidator = CreateTermValidator::validateOrFail($request->all())->all();
        $createTermValidator['meta'] = json_encode([]); // TODO complete this later
        $createTermValidator['parent_id'] = empty($createTermValidator['parent_id']) ? null : $createTermValidator['parent_id'];

        if ($createTermValidator['type'] == 'tag') $createTermValidator['module'] = TermModule::General->value;

        $term = Term::create($createTermValidator);

        event(new TermCreated($term));

        return JsonResponse::json('عملیات ایجاد با موفیت انجام شد', Response::HTTP_ACCEPTED, [
            'backUrl' => route('core.term.list', ['type' => $createTermValidator['type'], 'module' => $createTermValidator['module']])
        ]);
    }

    public function edit(Term $term)
    {
        $terms = Term::where('type', $term->type)->where('module', $term->module)->where('id', '!=', $term->id)->select(['id', 'name_en', 'name_fa', 'type'])->latest()->get();
        $modules = TermModule::cases();
        return WebResponse::view('modules.core.term.edit', compact('term', 'terms', 'modules'));
    }

    public function update(Term $term, Request $request)
    {
        $updateTermValidator = UpdateTermValidator::validateOrFail($request->all())->all();
        $updateTermValidator['parent_id'] = empty($updateTermValidator['parent_id']) ? null : $updateTermValidator['parent_id'];
        $term->update($updateTermValidator);

        event(new TermUpdated($term));

        return JsonResponse::json('بروزرسانی با موفیت انجام شد', Response::HTTP_ACCEPTED);
    }

    public function delete(Term $term, Request $request)
    {
        if ($request->get('deleteChildren') == 'true') {
            $this->findAllChildren($term->id);
            Term::whereIn('id', $this->children)->delete();
        } else {
            Term::where('parent_id', $term->id)->update(['parent_id' => null]);
        }

        $term->delete();

        event(new TermDeleted($term));

        return JsonResponse::json('عملیات حذف با موفقیت انجام شد', Response::HTTP_ACCEPTED);
    }

    public function findAllChildren(int $id)
    {
        $children = Term::select('id')->where('parent_id', $id)->get();
        foreach ($children as $child) {
            $this->children[] = $child->id;
            $this->findAllChildren($child->id);
        }
    }
}
