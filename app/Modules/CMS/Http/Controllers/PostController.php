<?php

namespace Modules\CMS\Http\Controllers;

use App\Modules\CMS\Utilities\UploadPostMedia;
use Core\Persona\Entities\Persona;
use Core\Term\Entities\Term;
use Core\Term\Enums\TermType;
use Core\User\Entities\User;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CMS\DTOs\CreatePostDTO;
use Modules\CMS\DTOs\UpdatePostDTO;
use Modules\CMS\Entities\Post;
use Modules\CMS\Enums\PostStatus;
use Illuminate\Http\Request;
use Modules\CMS\Enums\PostType;
use Modules\CMS\Http\Filters\PostFilter;
use Modules\CMS\Validators\CreatePostValidator;
use Modules\CMS\Validators\UpdatePostValidator;

class PostController extends Controller
{
    private array $terms = [];

    public function list(Request $request)
    {
        $posts = (new PostFilter)
            ->select(['id', 'title', 'slug', 'type', 'author_id', 'status', 'seo', 'created_at'])
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->with([
                'comments:id,entity_id,entity_type',
                'terms:id,name_fa',
                'user:id,display_name'
            ])
            ->latest();

        if ($request->get('status') != PostStatus::Trash->value)
            $posts->where('status', '!=', PostStatus::Trash->value);

        if (empty($request->get('type')) || is_null(\Modules\CMS\Enums\PostType::tryFrom(request()->get('type'))))
            $posts->where('type', '!=', PostType::Page->value);
        else
            $posts->byType($request->get('type'));

        $posts = $posts->paginate();

        $postsCount = Post::groupBy('status')->select('status', DB::raw('count(*) as total'));

        if (empty($request->get('type')) || is_null(\Modules\CMS\Enums\PostType::tryFrom(request()->get('type'))))
            $postsCount->where('type', '!=', PostType::Page->value);
        else
            $postsCount->where('type', $request->get('type'));

        $postsCount = $postsCount->get();
        $allPostsCount = $postsCount->where('status', '!=', 'trash')->pluck('total', 'status');
        $postsCount = $postsCount->pluck('total', 'status');

        return app_view('module.cms.post.list', compact('posts', 'postsCount', 'allPostsCount'));
    }

    public function add()
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        $terms = Term::select(['id', 'name_fa', 'type'])->latest()->get();

        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);

        $authors = User::select(['id', 'display_name'])->latest()->get();

        return app_view('module.cms.post.form-add', compact('personas', 'categories', 'tags', 'authors'));
    }

    public function create(Request $request)
    {

        $storePostValidator = CreatePostValidator::validateOrFail($request->all());
        $createPostDTO = CreatePostDTO::fromRequest($storePostValidator->all());


        $post = Post::create($createPostDTO->getCreationData());

        $this->prepareTerms(TermType::Category, $createPostDTO->getCategories(), $createPostDTO->getMainCategory());
        $this->prepareTerms(TermType::Tag, $createPostDTO->getTags());
        $post->terms()->sync($this->terms);

        return redirect()->route('cms.post.edit', $post->id)->with('success', 'پست با موفقیت ایجاد شد!');
    }

    public function edit(Post $post)
    {
        $post->load('terms');

        $terms = Term::select(['id', 'name_fa', 'type', 'parent_id'])->latest()->get();
        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);

        return app_view('module.cms.post.form-edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post)
    {

        $updatePostValidators = UpdatePostValidator::validateOrFail($request->all());
        $updatePostDTO = UpdatePostDTO::fromRequest($updatePostValidators->all());

//        if ($request->has('thumbnail')) {
//            $data['thumbnail'] = UploadPostMedia::uploadPostThumbnail($request->file('thumbnail'), $request->input('slug'));
//        }

//        if ($request->has('media')) {
//            $data['media'] = UploadPostMedia::uploadPostMedia($request->file('media'), $request->input('media_name'));
//        }

        $post->update($updatePostDTO->getUpdateData());

        $this->prepareTerms(TermType::Category, $updatePostDTO->getCategories(), $updatePostDTO->getMainCategory());
        $this->prepareTerms(TermType::Tag, $updatePostDTO->getTags());

        $post->terms()->sync($this->terms);

        return redirect()->route('cms.post.edit', $post->id)->with('success', 'پست با موفقیت ایجاد شد!');
    }

    public function delete(Post $post)
    {
        $post->delete();

        return redirect()->route('cms.posts.index')->with('success', 'پست با موفقیت حذف شد.');
    }

    public function prepareTerms(TermType $type, array $terms, string $mainTerm = null): void
    {
        foreach ($terms as $term) {
            $this->terms[] = [
                'term_id' => $term,
                'term_type' => $type->value,
                'is_main' => $mainTerm == $term
            ];
        }
    }
}
