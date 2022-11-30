<?php

namespace Core\Term\Http\Controllers\Web;

use Core\Term\Entities\Term;
use Core\Term\Enums\TermType;
use Core\Term\Validators\UpdateCategoryValidator;
use Core\Term\Validators\StoreCategoryValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TermCategoriesController extends Controller
{
    private array $children = [];

    public function index()
    {
        $categories = Term::where('type', TermType::Category->value)->get();
        return dd($categories->toArray());
    }

    public function create()
    {
        $categories = Term::select(['id', 'name_fa', 'name_en'])->where('type', TermType::Category->value)->get();
        return view('cms::category-create', compact('categories'));
    }

    public function store(Request $request)
    {
        // use DTOs after ui
        $storeCategoryValidator = StoreCategoryValidator::validateOrFail($request->all())->all();
        $storeCategoryValidator['is_tech'] = (bool)$storeCategoryValidator['is_tech'] ?? false;
        $storeCategoryValidator['meta'] = json_encode([]); // TODO complete this later
        $storeCategoryValidator['type'] = TermType::Category->value;
        $result = Term::create($storeCategoryValidator);
        return $result->toArray();
    }

    public function edit(Term $category)
    {
        $category->type == TermType::Category->value ?: abort(404, 'دسته بندی انتخاب شده پیدا نشد!');
        $categories = Term::select(['id', 'name_fa', 'name_en'])->where('type', TermType::Category->value)->where('id', '!=', $category->id)->get();
        return view('cms::category-edit', compact('categories', 'category'));
    }

    public function update(Request $request, Term $category)
    {
        $category->type == TermType::Category->value ?: abort(404, 'دسته بندی انتخاب شده پیدا نشد!');
        $UpdateCategoryValidator = UpdateCategoryValidator::validateOrFail($request->all())->all();
        $UpdateCategoryValidator['is_tech'] = (bool)$request->input('is_tech') ?? false;
        $category->update($UpdateCategoryValidator);
        return redirect()->route('cms.categories.edit', $category->id)->with('success', 'دسته بندی با موفقیت آپدیت شد!');
    }

    public function destroy(Term $category)
    {
        $category->type == TermType::Category->value ?: abort(404, 'دسته بندی انتخاب شده پیدا نشد!');
        if (request()->input('deleteChildren') == 'true') {
            $this->findAllChildren($category->id);
            Term::whereIn('id', $this->children)->delete();
        } else {
            Term::where('type', TermType::Category->value)->where('parent_id', $category->id)->update(['parent_id' => null]);
        }

        $category->delete();
        return redirect()->route('cms.categories.index')->with('success', 'دسته بندی با موفقیت حذف شد!');
    }

    public function findAllChildren(int $id)
    {
        $children = Term::select('id')->where('type', TermType::Category->value)->where('parent_id', $id)->get();
        foreach ($children as $child) {
            $this->children[] = $child->id;
            $this->findAllChildren($child->id);
        }
    }
}
