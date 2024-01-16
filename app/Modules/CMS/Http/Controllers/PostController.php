<?php

declare(strict_types=1);

namespace App\Modules\CMS\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\DTOs\CreatePostDTO;
use App\Modules\CMS\DTOs\UpdatePostDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use App\Modules\CMS\Events\Posts\PostCreated;
use App\Modules\CMS\Events\Posts\PostDeleted;
use App\Modules\CMS\Events\Posts\PostPublished;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Validators\CreatePostValidator;
use App\Modules\CMS\Validators\PartialUpdatePostValidator;
use App\Modules\CMS\Validators\UpdatePostValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{
    private array $terms = [];

    public function list(Request $request)
    {
        $posts = (new PostFilter())
            ->select(['id', 'title', 'slug', 'type', 'author_id', 'status', 'seo', 'created_at'])
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->byType($request->get('type'))
            ->byCategory($request->get('category'))
            ->with([
                'comments:id,entity_id,entity_type',
                'terms:id,name_fa',
                'user:id,display_name',
            ])
            ->latest()
            ->paginate();

        $postsCount = Post::groupBy('status')->select('status', DB::raw('count(*) as total'));
        if (empty($request->get('type')) || \App\Modules\CMS\Enums\PostType::tryFrom($request->get('type')) === null) {
            $postsCount->where('type', '!=', PostType::Page->value);
        } else {
            $postsCount->where('type', $request->get('type'));
        }

        if (! empty($request->get('category'))) {
            $postsCount->whereHas('terms', function ($query) {
                $query->where('term_id', \request()->get('category'));
            });
        }

        $searchKey = $request->get('s');
        if (! empty($searchKey)) {
            $postsCount->where(function ($query) use ($searchKey) {
                $query->where('title', 'LIKE', "%{$searchKey}%")
                    ->orWhere('slug', 'LIKE', "%{$searchKey}%")
                    ->orWhere('note', 'LIKE', "%{$searchKey}%")
                    ->orWhere('content', 'LIKE', "%{$searchKey}%")
                    ->orWhere('meta', 'LIKE', "%{$searchKey}%");
            });
        }

        $postsCount = $postsCount->toBase()->get();
        $allPostsCount = $postsCount->where('status', '!=', 'trash')->pluck('total', 'status');
        $postsCount = $postsCount->pluck('total', 'status');
        $postStatuses = PostStatus::cases();
        $authors = User::findByPosition(config('allowed_position_ids.authors'));

        $categories = Term::select(['id', 'name_fa', 'parent_id'])->where('module', 'cms')->where('type', TermType::Category->value)->get();

        return WebResponse::view('modules.cms.post.list', compact('posts', 'postsCount', 'allPostsCount', 'categories', 'postStatuses', 'authors'));
    }

    public function contentCalendar(Request $request)
    {
        $posts = (new PostFilter())
            ->select(['id', 'title', 'slug', 'type', 'author_id', 'status', 'deadline', 'content'])
            ->search($request->get('s'))
            ->byMultipleStatus([
                PostStatus::Draft->value,
                PostStatus::Pending->value,
                PostStatus::Verified->value,
            ])
            ->between('deadline', $request->get('start'), $request->get('end'))
            ->with([
                'terms:id,name_fa',
                'user:id,display_name,email,avatar_url',
            ])
            ->orderByDesc('deadline')
            ->latest()
            ->paginate();

        return WebResponse::view('modules.cms.content-calendar.list', compact('posts'));
    }

    public function add()
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        $categories = Term::select(['id', 'name_fa', 'type'])->where('type', TermType::Category->value)->where('module', TermModule::CMS->value)->latest()->get();
        $tags = Term::select(['id', 'name_fa', 'type'])->where('type', TermType::Tag->value)->where('module', TermModule::General->value)->latest()->get();

        $authors = User::findByPosition(config('allowed_position_ids.authors'));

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

        event(new PostCreated($post, UserService::find($post->author_id), UserService::user()));

        return JsonResponse::json('پست با موفقیت ایجاد شد!', Response::HTTP_ACCEPTED, [
            'backUrl' => route('cms.post.edit', $post->id),
        ]);
    }

    public function edit(Post $post)
    {
        $post->load('terms');

        $categories = Term::select(['id', 'name_fa', 'type', 'parent_id'])->where('type', TermType::Category->value)->where('module', TermModule::CMS->value)->latest()->get();
        $tags = Term::select(['id', 'name_fa', 'type'])->where('type', TermType::Tag->value)->where('module', TermModule::General->value)->latest()->get();
        $podcastVideoAttachments = $post->attachments()->whereIn('type', [AttachmentType::VIDEO, AttachmentType::AUDIO])->latest()->get();
        $galleryAttachments = $post->attachments()->whereIn('type', [AttachmentType::ATTACHMENT, AttachmentType::IMAGE])->latest()->get();
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();
        $postTerms = $post->terms->pluck('id')->toArray();
        //        $relatedHooks = DB::table('cms_hooks')
        $relatedHooks = Hook::query()
            ->select('cms_hooks.*')
            ->where('cms_hooks.deleted_at', null)
            ->join('termmables', 'cms_hooks.id', '=', 'termmables.entity_id')
            ->whereIn('termmables.term_id', $postTerms)
            ->where('termmables.entity_type', 'cms_hooks')
            ->groupBy('cms_hooks.id')
            ->orderBy('created_at', 'DESC')
            ->get();

        return WebResponse::view('modules.cms.post.form-edit', compact('post', 'categories', 'tags', 'podcastVideoAttachments', 'galleryAttachments', 'personas', 'relatedHooks'));
    }

    public function show(Post $post)
    {
        do_shortcode($post->content);
    }

    public function update(Request $request, Post $post)
    {
        $updatePostValidators = UpdatePostValidator::validateOrFail($request->all());
        $updatePostDTO = UpdatePostDTO::fromRequest($updatePostValidators->all());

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
            $returnHtml = [
                'html' => "<img class='mt-3 radius-3' width='250' src='{$thumbnailFullUrl}'>",
            ];
            $post->attachments()->attach($attachmentThumbnail);
        }

        $published_at = $post->published_at;
        if ($post->status->value !== PostStatus::Published->value and $request->get('status') === PostStatus::Published->value) {
            $published_at = now();
            event(new PostPublished($post, UserService::user()));
        }
        if (in_array($request->get('type'), [PostType::Video->value, PostType::Podcast->value], true)) {
            $text = sprintf('فایل %s خود را از بخش "پادکست / ویدیو" آپلود نمایید!', PostType::tryFrom($request->get('type'))->toPersian());
            $returnHtml = [
                'html' => "<div class='alert bg-secondary-85 mb-2'><i class='si-info'></i>{$text}</div>",
            ];
        }

        $post->update(
            array_merge(
                $request->all(),
                [
                    'thumbnail' => $thumbnailFullUrl ?? $post->thumbnail,
                    'published_at' => $published_at,
                ]
            )
        );

        if ($request->has('categories') || $request->has('tags')) {
            $this->prepareTerms(TermType::Category, $request->get('categories') ?? [], $request->get('main_category'));
            $this->prepareTerms(TermType::Tag, $request->get('tags') ?? []);
            $post->terms()->sync($this->terms);
        }

        event(new PostUpdated($post, UserService::user()));

        return JsonResponse::json('پست با موفقیت  بروز شد!', Response::HTTP_ACCEPTED, $returnHtml ?? [
            'html' => '',
        ]);
    }

    public function delete(Post $post)
    {
        $post->delete();
        event(new PostDeleted($post, UserService::user()));

        return JsonResponse::json('پست با موفقیت  حذف شد!', Response::HTTP_ACCEPTED);
    }

    public function prepareTerms(TermType $type, array $terms, string $mainTerm = null): void
    {
        foreach ($terms as $term) {
            $this->terms[] = [
                'term_id' => $term,
                'term_type' => $type->value,
                'is_main' => $mainTerm === $term,
            ];
        }
    }

    public function featuredPost(Request $request, Post $post)
    {
        $meta['is_featured'] = filter_var($request->get('is_featured') ?? false, FILTER_VALIDATE_BOOLEAN);
        $post->update([
            'meta' => $meta,
        ]);

        return JsonResponse::json('پست با موفقیت  بروز شد!', Response::HTTP_ACCEPTED);
    }

    public function uploadMedia(Post $post, Request $request)
    {
        $media = json_decode($request->get('media'), true);
        $types = [AttachmentType::ATTACHMENT, AttachmentType::IMAGE];
        $infoTitle = 'نمایش در گالری';
        if (in_array($media['extension'], ['mp3', 'm4a', 'flac', 'wav', 'wma', 'aac', 'ogg'], true)) {
            $media['type'] = 'audio';
        }
        if (in_array($media['extension'], ['mp4', 'mkv', 'mov', 'wmv', 'avi', 'webm', 'flv'], true)) {
            $media['type'] = 'video';
        }
        if (in_array($media['extension'], ['jpg', 'jpeg', 'png', 'gif', 'svg', 'bmp', 'tiff'], true)) {
            $media['type'] = 'image';
        }

        if (in_array($media['type'], ['video', 'audio'], true)) {
            $types = [AttachmentType::VIDEO, AttachmentType::AUDIO];
            $infoTitle = 'نمایش در مقاله';
        }

        $media['payload'] = [
            'is_displayed' => filter_var($request->get('is_displayed') ?? false, FILTER_VALIDATE_BOOLEAN),
            'is_gallery_item' => filter_var($request->get('is_gallery_item') ?? false, FILTER_VALIDATE_BOOLEAN),
        ];

        $attachmentMedia = Attachment::createOrUpdate($media, $request->get('title'));
        $post->attachments()->attach($attachmentMedia);
        $attachments = $post->attachments()->whereIn('type', $types)->latest()->get();
        $returnHtml = WebResponse::view('modules.cms.post.upload-media', compact('attachments', 'post', 'infoTitle'))->render();

        return JsonResponse::json('مدیا با موفقیت آپلود شد!', Response::HTTP_ACCEPTED, [
            'html' => $returnHtml ?? '',
        ]);
    }

    public function updateMediaStatus(Attachment $attachment, Request $request)
    {
        $payload = json_decode($attachment->payload, true);
        $mediaStatus = [
            'is_displayed' => filter_var($request->get('is_displayed') ?? $payload['is_displayed'], FILTER_VALIDATE_BOOLEAN),
            'is_gallery_item' => filter_var($request->get('is_gallery_item') ?? $payload['is_gallery_item'], FILTER_VALIDATE_BOOLEAN),
        ];
        $attachment->update([
            'payload' => json_encode(array_merge($payload, $mediaStatus)),
        ]);

        return JsonResponse::json('با موفقیت بروز شد', Response::HTTP_ACCEPTED);
    }
}
