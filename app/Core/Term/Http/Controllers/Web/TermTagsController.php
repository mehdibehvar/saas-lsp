<?php

namespace Core\Term\Http\Controllers\Web;

use Core\Term\Entities\Term;
use Core\Term\Enums\TermType;
use Core\Term\Validators\StoreTagValidator;
use Core\Term\Validators\UpdateTagValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TermTagsController extends Controller
{
    private array $children = [];

    public function index()
    {
        $tags = Term::where('type', TermType::Tag->value)->get();
        return dd($tags->toArray());
    }

    public function create()
    {
        $tags = Term::select(['id', 'name_fa', 'name_en'])->where('type', TermType::Tag->value)->get();
        return view('cms::tag-create', compact('tags'));
    }

    public function store(Request $request)
    {
        $storeTagValidator = StoreTagValidator::validateOrFail($request->all())->all();
        $storeTagValidator['is_tech'] = (bool)$storeTagValidator['is_tech'] ?? false;
        $storeTagValidator['meta'] = json_encode([]); // TODO complete this later
        $storeTagValidator['type'] = TermType::Tag->value;
        $result = Term::create($storeTagValidator);
        return $result->toArray();
    }

    public function edit(Term $tag)
    {
        $tag->type == TermType::Tag->value ?: abort(404, 'تگ انتخاب شده پیدا نشد!');
        $tags = Term::select(['id', 'name_fa', 'name_en'])->where('type', TermType::Tag->value)->where('id', '!=', $tag->id)->get();
        return view('cms::tag-edit', compact('tags', 'tag'));
    }

    public function update(Request $request, Term $tag)
    {
        $tag->type == TermType::Tag->value ?: abort(404, 'تگ انتخاب شده پیدا نشد!');
        $updateTagRequest = UpdateTagValidator::validateOrFail($request->all())->all();
        $updateTagRequest['is_tech'] = (bool)$request->input('is_tech') ?? false;
        $tag->update($updateTagRequest);
        return redirect()->route('cms.tags.edit', $tag->id)->with('success', 'تگ با موفقیت آپدیت شد!');
    }

    public function destroy(Term $tag)
    {
        $tag->type == TermType::Tag->value ?: abort(404, 'تگ انتخاب شده پیدا نشد!');

        if (request()->input('deleteChildren') == 'true') {
            $this->findAllChildren($tag->id);
            Term::whereIn('id', $this->children)->delete();
        } else {
            Term::where('type', TermType::Tag->value)->where('parent_id', $tag->id)->update(['parent_id' => null]);
        }

        $tag->delete();
        return redirect()->route('cms.tags.index')->with('success', 'تگ با موفقیت حذف شد!');
    }

    public function findAllChildren(int $id)
    {
        $children = Term::select('id')->where('type', TermType::Tag->value)->where('parent_id', $id)->get();
        foreach ($children as $child) {
            $this->children[] = $child->id;
            $this->findAllChildren($child->id);
        }
    }
}
