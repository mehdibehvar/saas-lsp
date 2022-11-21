<?php

namespace Modules\CMS\Http\Controllers\Web;

use Illuminate\Routing\Controller;
use Modules\CMS\Entities\Term;
use Modules\CMS\Enums\TermType;
use Modules\CMS\Http\Requests\Web\StoreTagRequest;
use Modules\CMS\Http\Requests\Web\UpdateTagRequest;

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

    public function store(StoreTagRequest $request)
    {
        $data = $request->all();
        $data['is_tech'] = (bool)$request->input('is_tech') ?? false;
        $data['meta'] = json_encode([]); // TODO complete this later
        $data['type'] = TermType::Tag->value;
        $result = Term::create($data);
        dump($result->toArray());
        return 'Term (tag) created successfully!';
    }

    public function edit(Term $tag)
    {
        $tag->type == TermType::Tag->value ?: abort(404, 'تگ انتخاب شده پیدا نشد!');
        $tags = Term::select(['id', 'name_fa', 'name_en'])->where('type', TermType::Tag->value)->where('id', '!=', $tag->id)->get();
        return view('cms::tag-edit', compact('tags', 'tag'));
    }

    public function update(UpdateTagRequest $request, Term $tag)
    {
        $tag->type == TermType::Tag->value ?: abort(404, 'تگ انتخاب شده پیدا نشد!');
        $data = $request->all();
        $data['is_tech'] = (bool)$request->input('is_tech') ?? false;
        $tag->update($data);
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
