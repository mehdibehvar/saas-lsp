<?php

namespace Modules\CMS\Http\Controllers\Web;

use Illuminate\Routing\Controller;
use Modules\CMS\Entities\Term;
use Modules\CMS\Enums\TermType;
use Modules\CMS\Http\Requests\Web\StoreTagRequest;

class TermTagsController extends Controller
{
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
}
