<?php

namespace Modules\CMS\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\CMS\Entities\Post;
use Modules\CMS\Enums\PostStatus;
use Modules\CMS\Enums\TermType;
use Modules\CMS\Http\Requests\Web\StorePostRequest;
use Modules\CMS\Http\Requests\Web\UpdatePostRequest;

class PostsController extends Controller
{
    private array $terms = [];

    public function index()
    {
        // TODO add comments
        $posts = Post::select(['id', 'title', 'slug', 'author_id', 'status', 'seo', 'created_at'])->where('status', '!=', PostStatus::Trash->value)->latest()->get();
        return view('cms::posts-index', compact('posts'));
    }

    public function create()
    {
        // TODO add personas list
        // TODO add author role
        // TODO add categories list
        // return view('cms::posts-create');
        dd('create post');
    }

    public function store(StorePostRequest $request)
    {
        $data = $request->all();
        $data['persona_ids'] = json_encode(['1', '2']);
        $post = Post::create($data);
        $this->prepareTerms(TermType::Category, $request->category);
        $post->terms()->sync($this->terms);
        return $post->toArray();
    }

    public function edit(Post $post)
    {
        // TODO add categories list
        // TODO add categories relation selected
        dd($post->toArray());
        // return view of post second faz
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        // TODO make seo fields into one json structure
        $data = $request->only([
            'title',
            'slug',
            'type',
            'content'
        ]);

        if ($request->has('thumbnail')) {
            $thumbnailPath = Storage::disk('uploads')->putFileAs('', $request->file('thumbnail'), $request->input('slug') . '-thumbnail.' . $request->file('thumbnail')->getClientOriginalExtension());
            $thumbnailUrl = Storage::disk('uploads')->url($thumbnailPath);
            $data['thumbnail'] = $thumbnailUrl;
        }

        if ($request->has('media')) {
            $mediaPath = Storage::disk('uploads')->putFileAs('', $request->file('media'), Str::slug($request->input('media_name')) . '.' . $request->file('media')->getClientOriginalExtension());
            $mediaUrl = Storage::disk('uploads')->url($mediaPath);
            $data['media'] = json_encode([
                'url' => $mediaUrl,
                'name' => $request->media_name,
            ]);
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
        $post->update([
            'status' => PostStatus::Trash->value
        ]);
        return redirect()->route('cms.posts.index')->with('success', 'پست با موفقیت به زباله‌دان اضافه شد.');
    }

    public function prepareTerms(TermType $type, array $terms): void
    {
        foreach ($terms as $term) {
            $this->terms[] = [
                'term_id' => $term,
                'term_type' => $type->value
            ];
        }
    }
}
