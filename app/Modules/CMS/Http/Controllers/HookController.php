<?php

namespace App\Modules\CMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Persona\Entities\Persona;
use App\Core\Platform\Entities\Setting;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\DTOs\HookDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Events\Hooks\HookDeleted;
use App\Modules\CMS\Events\Hooks\HookPublished;
use App\Modules\CMS\Excel\HookDownloadExcel;
use App\Modules\CMS\Http\Filters\HookFilter;
use App\Modules\CMS\Http\Resources\Web\HookAddOrEditResourceTransformer;
use App\Modules\CMS\Services\HookService;
use App\Modules\CMS\Validators\CreateHookValidator;
use App\Modules\CMS\Validators\UpdateHookValidator;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class HookController extends Controller
{
    public function list(Request $request)
    {
        $hooks = (new HookFilter)
            ->search($request->get('s'))
            ->with('terms')
            ->latest()
            ->paginate();

        $hookUrl = Setting::query()
            ->select(['value'])
            ->where('key', 'hook_url_variabled')
            ->first()
            ->value;

        return WebResponse::view('modules.cms.hooks.list', compact('hooks', 'hookUrl'));
    }

    public function addOrEdit(Request $request, Hook $hook)
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();
        $terms = Term::select(['id', 'name_fa', 'type'])->latest()->get();
        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);

        $transformer = (new HookAddOrEditResourceTransformer($request, $hook))
            ->setPersonas($personas)
            ->setTags($tags)
            ->setCategories($categories)
            ->transform();

        if ($request->is('*/edit')) {
            return WebResponse::view('modules.cms.hooks.edit-new', compact('transformer'));
        }

        return WebResponse::view('modules.cms.hooks.add-new', compact('transformer'));
    }

    public function create(Request $request)
    {
        CreateHookValidator::validateOrFail($request->all());

        $hookDto = HookDTO::fromRequest($request);
        $hookService = new HookService($hookDto);
        $hook = $hookService->save();

        return JsonResponse::json('قلاب با موفقیت ایجاد شد', Response::HTTP_ACCEPTED, [
            'backUrl' => route('cms.hook.edit', $hook->id),
        ]);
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

    public function delete(Request $request, Hook $hook)
    {
        $hook->delete();

        event(new HookDeleted($hook, UserService::user()));

        return JsonResponse::json('قلاب با موفقیت حذف شد!', Response::HTTP_ACCEPTED);
    }

    public function exportLog(Request $request, Hook $hook)
    {
        $fileExtension = strtolower($request->get('extension', config('cms.default-hook-export-extensions')));
        $allowedExtension = config('cms.allowed-hook-export-extensions');
        if (!in_array($fileExtension, $allowedExtension)) {
            throw ValidationException::withMessages([
                'extension' => ['پسوند فایل انتخاب شده اشتباه است'],
            ]);
        }

        if($hook->downloads()->count() == 0){
            throw ValidationException::withMessages([
                'extension' => ['لاگی وجود ندارد'],
            ]);
        }

        return Excel::download(
            (new HookDownloadExcel($hook)),
            sprintf('log-file-%s.%s', $hook->slug, $fileExtension),
            ucfirst($fileExtension),
        );
    }
}
