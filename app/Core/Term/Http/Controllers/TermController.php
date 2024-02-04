<?php

namespace App\Core\Term\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Events\TermCreated;
use App\Core\Term\Events\TermDeleted;
use App\Core\Term\Events\TermUpdated;
use App\Core\Term\Utilities\TermUtility;
use App\Core\Term\Validators\CreateTermValidator;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Core\Term\Http\Filters\TermFilter;
use App\Core\Term\Validators\UpdateTermValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;

class TermController extends Controller
{
    private array $children = [];

    public function list(Request $request)
    {
        if (!$request->has('type') || ($request->get('type') != 'tag' && !$request->has('module'))) {
            abort(401);
        }

        $module = $request->get('type') == TermType::Tag->value ? '' : $request->get('module');

        $terms = (new TermFilter)
            ->select(['id', 'name_en', 'name_fa', 'type', 'content', 'module', 'parent_id', 'slug'])
            ->search($request->get('s'))
            ->byType($request->get('type'))
            ->with(['terms'])
            ->byModule($module)
            ->latest()
            ->get();

        foreach ($terms as $term) {
            switch ($request->get('module')) {
                case 'shop':
                    $term->relation_children_link = route('shop.product.list', ['category'=> $term->id]);
                    if ($term->parent_id == null) {
                        $term->load('childrenNodes', 'shopProducts');
                        $term->relation_children_count = collect(
                            TermUtility::flatDescendants($term, 'shopProducts', 'childrenNodes')
                        )
                            ->flatten()
                            ->count();
                    } else {
                        $term->relation_children_count = $term->shopProducts()->count();
                    }
                    break;
            }
        }

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'terms' => $terms,
            ]);
        }

        return WebResponse::view('modules.core.term.list', compact('terms'));
    }

    public function create(Request $request)
    {
        $createTermValidator = CreateTermValidator::validateOrFail($request->all())->all();
        $createTermValidator['meta'] = json_encode([]); // TODO complete this later
        $createTermValidator['parent_id'] = empty($createTermValidator['parent_id']) ? null : $createTermValidator['parent_id'];

        if ($createTermValidator['type'] == 'tag') {
            $createTermValidator['module'] = TermModule::General->value;
        }

        $term = Term::create($createTermValidator);

        event(new TermCreated($term, UserService::user()));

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

        event(new TermUpdated($term, UserService::user()));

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

        event(new TermDeleted($term, UserService::user()));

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
