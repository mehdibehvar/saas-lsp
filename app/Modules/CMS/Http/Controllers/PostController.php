<?php

namespace App\Modules\CMS\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\Events\PostCreated;
use App\Modules\CMS\Events\PostDeleted;
use App\Modules\CMS\Events\PostPublished;
use App\Modules\CMS\Events\PostUpdated;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Modules\CMS\DTOs\CreatePostDTO;
use App\Modules\CMS\DTOs\UpdatePostDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use Illuminate\Http\Request;
use App\Modules\CMS\Enums\PostType;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Validators\CreatePostValidator;
use App\Modules\CMS\Validators\UpdatePostValidator;
use App\Modules\CMS\Validators\PartialUpdatePostValidator;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{
    private array $terms = [];

    public function list(Request $request)
    {
        $posts = (new PostFilter)
            ->select(['id', 'title', 'slug', 'type', 'author_id', 'status', 'seo', 'created_at'])
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->byType($request->get('type'))
            ->byCategory($request->get('category'))
            ->with([
                'comments:id,entity_id,entity_type',
                'terms:id,name_fa',
                'user:id,display_name'
            ])
            ->latest()
            ->paginate();


        $postsCount = Post::groupBy('status')->select('status', DB::raw('count(*) as total'));
        if (empty($request->get('type')) || is_null(\App\Modules\CMS\Enums\PostType::tryFrom($request->get('type'))))
            $postsCount->where('type', '!=', PostType::Page->value);
        else
            $postsCount->where('type', $request->get('type'));

        if (!empty($request->get('category')))
            $postsCount->whereHas('terms', function ($query) {
                $query->where('term_id', \request()->get('category'));
            });

        if (!empty($searchKey = $request->get('s')))
            $postsCount->where(function ($query) use ($searchKey) {
                $query->where('title', 'LIKE', "%$searchKey%")
                    ->orWhere('slug', 'LIKE', "%$searchKey%")
                    ->orWhere('note', 'LIKE', "%$searchKey%")
                    ->orWhere('content', 'LIKE', "%$searchKey%")
                    ->orWhere('meta', 'LIKE', "%$searchKey%");
            });

        $postsCount = $postsCount->toBase()->get();
        $allPostsCount = $postsCount->where('status', '!=', 'trash')->pluck('total', 'status');
        $postsCount = $postsCount->pluck('total', 'status');

        $categories = Term::select(['id', 'name_fa', 'parent_id'])->where('module', 'cms')->where('type', TermType::Category->value)->get();

        return WebResponse::view('modules.cms.post.list', compact('posts', 'postsCount', 'allPostsCount', 'categories'));
    }

    public function contentCalendar(Request $request)
    {
        $posts = (new PostFilter)
            ->select(['id', 'title', 'slug', 'type', 'author_id', 'status', 'deadline', 'content'])
            ->search($request->get('s'))
            ->byMultipleStatus([
                PostStatus::Draft->value,
                PostStatus::Pending->value,
                PostStatus::Verified->value
            ])
            ->between('deadline', $request->get('start'), $request->get('end'))
            ->with([
                'terms:id,name_fa',
                'user:id,display_name,email'
            ])
            ->orderBy('deadline')
            ->latest()
            ->paginate();
        return WebResponse::view('modules.cms.content-calendar.list', compact('posts'));
    }

    public function add()
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        $categories = Term::select(['id', 'name_fa', 'type'])->where('type', TermType::Category->value)->where('module', TermModule::CMS->value)->latest()->get();
        $tags = Term::select(['id', 'name_fa', 'type'])->where('type', TermType::Tag->value)->where('module', TermModule::General->value)->latest()->get();

        $authors = User::select(['id', 'display_name'])->latest()->get();
        $currentUser = UserService::user();

        return WebResponse::view('modules.cms.post.form-add', compact('personas', 'categories', 'tags', 'authors', 'currentUser'));
    }

    public function create(Request $request)
    {
        $storePostValidator = CreatePostValidator::validateOrFail($request->all());
        $createPostDTO = CreatePostDTO::fromRequest($storePostValidator->all());

        $post = Post::create($createPostDTO->getCreationData());

        $this->prepareTerms(TermType::Category, $createPostDTO->getCategories(), $createPostDTO->getMainCategory());
        $this->prepareTerms(TermType::Tag, $createPostDTO->getTags());
        $post->terms()->sync($this->terms);

        event(new PostCreated($post, UserService::find($post->author_id)));

        return JsonResponse::json('پست با موفقیت ایجاد شد!', Response::HTTP_ACCEPTED, [
            'backUrl' => route('cms.post.edit', $post->id)
        ]);
    }

    public function edit(Post $post)
    {
        $post->load('terms');

        $categories = Term::select(['id', 'name_fa', 'type'])->where('type', TermType::Category->value)->where('module', TermModule::CMS->value)->latest()->get();
        $tags = Term::select(['id', 'name_fa', 'type'])->where('type', TermType::Tag->value)->where('module', TermModule::General->value)->latest()->get();
        $mediaAttachments = $post->attachments()->latest()->get();
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        return WebResponse::view('modules.cms.post.form-edit', compact('post', 'categories', 'tags', 'mediaAttachments', 'personas'));
    }

    public function update(Request $request, Post $post)
    {

        $updatePostValidators = UpdatePostValidator::validateOrFail($request->all());
        $updatePostDTO = UpdatePostDTO::fromRequest($updatePostValidators->all());

        // TODO featured image
        $post->update($updatePostDTO->getUpdateData());

        $this->prepareTerms(TermType::Category, $updatePostDTO->getCategories(), $updatePostDTO->getMainCategory());
        $this->prepareTerms(TermType::Tag, $updatePostDTO->getTags());

        $post->terms()->sync($this->terms);

        return WebResponse::redirectWithParameter('cms.post.edit', $post->id);
    }

    public function partialUpdate(Request $request, Post $post)
    {
        PartialUpdatePostValidator::validateOrFail($request->all());
        if ($request->has('thumbnail')) {
            $thumbnail = json_decode($request->get('thumbnail'), true);
            $thumbnail['type'] = 'thumbnail';
            $attachmentThumbnail = Attachment::createOrUpdate($thumbnail);
            $thumbnailFullUrl = Storage::url($attachmentThumbnail->url);
            $returnHtml = ['html' => "<img class='mt-3 radius-3' width='250' src='$thumbnailFullUrl'>"];
            $post->attachments()->attach($attachmentThumbnail);
        }

        if (in_array($request->get('type'), [PostType::Video->value, PostType::Podcast->value])) {
            $text = sprintf('فایل %s خود را از بخش "پادکست / ویدیو" آپلود نمایید!', PostType::tryFrom($request->get('type'))->toPersian());
            $returnHtml = ['html' => "<div class='alert bg-secondary-85 mb-2'><i class='si-info'></i>$text</div>"];
        }

        $post->update(
            array_merge(
                $request->all(),
                ['thumbnail' => $thumbnailFullUrl ?? $post->thumbnail]
            )
        );

        if ($request->has('categories') || $request->has('tags')) {
            $this->prepareTerms(TermType::Category, $request->get('categories') ?? [], $request->get('main_category'));
            $this->prepareTerms(TermType::Tag, $request->get('tags') ?? []);
            $post->terms()->sync($this->terms);
        }

        event(new PostUpdated($post));

        if ($post->status->value == 'published') event(new PostPublished($post));

        // TODO featured image
        return JsonResponse::json('پست با موفقیت  بروز شد!', Response::HTTP_ACCEPTED, $returnHtml ?? ['html' => '']);
    }

    public function delete(Post $post)
    {
        $post->delete();
        event(new PostDeleted($post));
        return JsonResponse::json('پست با موفقیت  حذف شد!', Response::HTTP_ACCEPTED);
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

    public function featuredPost(Request $request, Post $post)
    {
        $meta = json_decode($post->meta, true);
        $meta['is_featured'] = $request->get('is_featured');
        $post->update(['meta' => json_encode($meta)]);
        return JsonResponse::json('پست با موفقیت  بروز شد!', Response::HTTP_ACCEPTED);
    }


    public function uploadMedia(Post $post, Request $request)
    {
        $media = json_decode($request->get('media'), true);
        $attachmentMedia = Attachment::createOrUpdate($media, $request->get('title'));
        $post->attachments()->attach($attachmentMedia);
        $returnHtml = WebResponse::view('modules.cms.post.upload-media', ['attachments' => $post->attachments()->latest()->get(), 'post' => $post])->render();
        return JsonResponse::json('مدیا با موفقیت قرار گرفت!', Response::HTTP_ACCEPTED, ['html' => $returnHtml ?? '']);
    }
}
