<?php

namespace Modules\CMS\Http\Controllers;

use App\Modules\CMS\Utilities\UploadPostMedia;
use Core\Term\Entities\Term;
use Core\Term\Enums\TermType;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\CMS\Entities\Post;
use Modules\CMS\Enums\PostStatus;
use Illuminate\Http\Request;
use Modules\CMS\Enums\PostType;
use Modules\CMS\Http\Filters\PostFilter;
use Modules\CMS\Validators\StorePostValidator;
use Modules\CMS\Validators\UpdatePostValidator;

class PostController extends Controller
{
    private array $terms = [];

    public function list(Request $request)
    {
        $posts = (new PostFilter)
            ->select(['id', 'title', 'slug', 'type', 'author_id', 'status', 'seo', 'created_at'])
            ->where('type', '!=', PostType::Page->value)
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->with(['comments:id,entity_id,entity_type', 'terms:id,name_fa', 'user:id,display_name'])
            ->latest()
            ->paginate();
        $postsCount = Post::groupBy('status')
            ->where('type', '!=', PostType::Page->value)
            ->select('status', DB::raw('count(*) as total'))
            ->get()
            ->pluck('total', 'status');

        $pages = (new PostFilter)
            ->select(['id', 'title', 'slug', 'type', 'author_id', 'status', 'seo', 'created_at'])
            ->where('type', '=', PostType::Page->value)
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->with(['comments:id,entity_id,entity_type', 'terms:id,name_fa', 'user:id,display_name'])
            ->latest()
            ->paginate();
        $pagesCount = Post::groupBy('status')
            ->where('type', '=', PostType::Page->value)
            ->select('status', DB::raw('count(*) as total'))
            ->get()
            ->pluck('total', 'status');

        return app_view('module.cms.post.list', compact('posts', 'postsCount', 'pages', 'pagesCount'));
    }

    public function create()
    {
        // TODO add personas list
        // TODO add author role
        // TODO add categories list
        // return view('cms::posts-create');
        dd('create post');
    }

    public function store(Request $request)
    {
        $storePostValidator = StorePostValidator::validateOrFail($request->all())->all();
        $storePostValidator['persona_ids'] = json_encode(['1', '2']);
        $post = Post::create($storePostValidator);
        $categories = Term::select('id')->where('type', TermType::Category)->inRandomOrder()->take(2)->get();
        $this->prepareTerms(TermType::Category, $categories->pluck('id')->toArray()); // TODO Change after ui
        $post->terms()->sync($this->terms);

        return $post->toArray();
    }

    public function edit(Post $post)
    {
        // TODO add categories list
        // TODO add categories relation selected
        dd($post->toArray(), $post->terms->toArray());
        // return view of post second faz
    }

    public function update(Request $request, Post $post)
    {
        $updatePostValidators = UpdatePostValidator::validateOrFail($request->all())->all();
        // TODO use DTOs
        $data = $request->only([
            'title',
            'slug',
            'type',
            'content',
        ]);

        if ($request->has('thumbnail')) {
            $data['thumbnail'] = UploadPostMedia::uploadPostThumbnail($request->file('thumbnail'), $request->input('slug'));
        }

        if ($request->has('media')) {
            $data['media'] = UploadPostMedia::uploadPostMedia($request->file('media'), $request->input('media_name'));
        }

        $data['status'] = PostStatus::Pending->value; // TODO change post status with user permission

        $post->update($data);

        $this->prepareTerms(TermType::Category, [17, 18, 19, 20]); // Category Sample
        $this->prepareTerms(TermType::Tag, [13, 14, 15, 16]); // Tag Sample

        $post->terms()->sync($this->terms);

        return $post->toArray();
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('cms.posts.index')->with('success', 'پست با موفقیت حذف شد.');
    }

    public function prepareTerms(TermType $type, array $terms): void
    {
        foreach ($terms as $term) {
            $this->terms[] = [
                'term_id' => $term,
                'term_type' => $type->value,
            ];
        }
    }
}
