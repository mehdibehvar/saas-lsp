<?php

namespace App\Modules\CMS\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Persona\Entities\Persona;
use App\Core\ShortLink\Listeners\CreateShortLink;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\DTOs\HookDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Enums\HookStatus;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookDeleted;
use App\Modules\CMS\Events\Hooks\HookPublished;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use App\Modules\CMS\Http\Filters\HookFilter;
use App\Modules\CMS\Services\HookService;
use App\Modules\CMS\Validators\CreateHookValidator;
use App\Modules\CMS\Validators\UpdateHookValidator;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HookController extends Controller
{
    private array $terms = [];

    public function list(Request $request)
    {
        $hooks = (new HookFilter)
            ->search($request->get('s'))
            ->with('terms')
            ->latest()
            ->paginate();

        return WebResponse::view('modules.cms.hooks.list', compact('hooks'));
    }

    public function add()
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        $terms = Term::select(['id', 'name_fa', 'type'])->latest()->get();

        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);

        $hookStatus = HookStatus::cases();

        return WebResponse::view('modules.cms.hooks.add', compact('personas', 'categories', 'tags', 'hookStatus'));
    }

    public function addNew()
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        $terms = Term::select(['id', 'name_fa', 'type'])->latest()->get();

        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);

        $hookStatus = HookStatus::cases();

        return WebResponse::view('modules.cms.hooks.add-new', compact('personas', 'categories', 'tags', 'hookStatus'));
    }

    public function create(Request $request)
    {
        CreateHookValidator::validateOrFail($request->all());

        /*  list($attachmentFile, $attachmentBanner) = $this->setAttachment($request);
         $hook = Hook::create(array_merge(
             $request->all(),
             [
                 'file' => $attachmentFile->url,
                 'banner' => $attachmentBanner->url,
                 'persona_ids' => json_encode($request->get('persona_ids')),
             ]
         ));
         $this->syncAttachments($hook, $attachmentFile, $attachmentBanner);

         $this->syncTerms($request, $hook);

         event(new HookCreated($hook, UserService::user()));*/

        $hookDto = HookDTO::fromRequest($request);
        $hookService = new HookService($hookDto);
        $hook = $hookService->save();

        return JsonResponse::json('قلاب با موفقیت ایجاد شد', Response::HTTP_ACCEPTED, [
            'backUrl' => route('cms.hook.edit', $hook->id),
        ]);
    }

    public function edit(Hook $hook)
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        $terms = Term::select(['id', 'name_fa', 'type'])->latest()->get();

        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);

        $hookStatus = HookStatus::cases();

        return WebResponse::view('modules.cms.hooks.edit', compact('personas', 'categories', 'tags', 'hookStatus', 'hook'));

    }

    public function editNew(Hook $hook)
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        $terms = Term::select(['id', 'name_fa', 'type'])->latest()->get();

        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);

        $hookStatus = HookStatus::cases();

        return WebResponse::view('modules.cms.hooks.edit-new', compact('personas', 'categories', 'tags', 'hookStatus', 'hook'));

    }

    public function update(Request $request, Hook $hook)
    {
        UpdateHookValidator::validateOrFail($request->all());

        list($attachmentFile, $attachmentBanner) = $this->setAttachment($request);
        $hook->update(
            array_merge(
                $request->all(),
                [
                    'file' => $attachmentFile->url ?? $hook->file,
                    'banner' => $attachmentBanner->url ?? $hook->banner,
                    'persona_ids' => json_encode($request->get('persona_ids')),
                ]
            )
        );
        $this->syncAttachments($hook, $attachmentFile, $attachmentBanner);

        $this->syncTerms($request, $hook);


        if ($hook->status->value == 'published') event(new HookPublished($hook, UserService::user()));

        return JsonResponse::json('قلاب با موفقیت بروز شد!', Response::HTTP_ACCEPTED);
    }

    public function delete(Hook $hook)
    {
        $hook->delete();

        event(new HookDeleted($hook, UserService::user()));

        return JsonResponse::json('قلاب با موفقیت حذف شد!', Response::HTTP_ACCEPTED);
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

    /**
     * @param Hook $hook
     * @param Attachment|null $attachmentFile
     * @param Attachment|null $attachmentBanner
     * @return void
     */
    public function syncAttachments(Hook $hook, ?Attachment $attachmentFile, ?Attachment $attachmentBanner): void
    {
        $hook->attachments()->sync($attachmentFile);
        $hook->attachments()->sync($attachmentBanner);
    }

    /**
     * @param Request $request
     * @return array
     */
    public function setAttachment(Request $request): array
    {
        if ($request->has('file')) {
            $file = json_decode($request->get('file'), true);
            $attachmentFile = Attachment::createOrUpdate($file);
        }
        if ($request->has('banner')) {
            $banner = json_decode($request->get('banner'), true);
            $attachmentBanner = Attachment::createOrUpdate($banner);
        }
        return array($attachmentFile ?? null, $attachmentBanner ?? null);
    }

    /**
     * @param Request $request
     * @param Hook $hook
     * @return void
     */
    public function syncTerms(Request $request, Hook $hook): void
    {
        $categories = $request->get('categories');
        if (!in_array($request->main_category, $request->categories ?? []))
            $categories[] = $request->main_category;
        $this->prepareTerms(TermType::Category, $categories, $request->get('main_category'));
        $this->prepareTerms(TermType::Tag, $request->get('tags') ?? []);
        $hook->terms()->sync($this->terms);
    }
}
