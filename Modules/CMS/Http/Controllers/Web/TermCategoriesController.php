<?php

namespace Modules\CMS\Http\Controllers\Web;

use Illuminate\Routing\Controller;
use Modules\CMS\Entities\Term;
use Modules\CMS\Enums\TermType;
use Modules\CMS\Http\Requests\Web\StoreCategoryRequest;
use Modules\CMS\Http\Requests\Web\UpdateCategoryRequest;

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

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->all();
        $data['is_tech'] = (bool)$request->input('is_tech') ?? false;
        $data['meta'] = json_encode([]); // TODO complete this later
        $data['type'] = TermType::Category->value;
        $result = Term::create($data);
        dump($result->toArray());
        return 'Term (category) created successfully!';
    }

    public function edit(Term $category)
    {
        $category->type == TermType::Category->value ?: abort(404, 'دسته بندی انتخاب شده پیدا نشد!');
        $categories = Term::select(['id', 'name_fa', 'name_en'])->where('type', TermType::Category->value)->where('id', '!=', $category->id)->get();
        return view('cms::category-edit', compact('categories', 'category'));
    }

    public function update(UpdateCategoryRequest $request, Term $category)
    {
        $category->type == TermType::Category->value ?: abort(404, 'دسته بندی انتخاب شده پیدا نشد!');
        $data = $request->all();
        $data['is_tech'] = (bool)$request->input('is_tech') ?? false;
        $category->update($data);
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
