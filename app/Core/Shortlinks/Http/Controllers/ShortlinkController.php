<?php

namespace Core\Shortlinks\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\WebResponse;
use Core\Persona\Validators\BulkDeleteValidator;
use Core\Shortlinks\Entities\Shortlink;
use Core\Shortlinks\Facades\Link;
use Core\Shortlinks\Http\Filters\ShortlinkFilter;
use Core\Shortlinks\Validator\ShortlinkValidator;
use Illuminate\Http\Request;

class ShortlinkController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $shortlinks = (new ShortlinkFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        dd($shortlinks);
        return WebResponse::appView('module.core.link-shorter.list', compact('shortlinks'));
    }

    public function edit(Shortlink $shortlink)
    {
        dd($shortlink);
    }

    public function createOrUpdate(Request $request, Shortlink $shortlink)
    {
        $shortlinkValidator = ShortlinkValidator::validateOrFail($request->all());
        $user = UserService::user();
        $data = $shortlinkValidator->only(['alias', 'domain', 'password', 'description']);

        if ($shortlink->exists) {
            $shortlink = Shortlink::edit($shortlink, $shortlinkValidator->get('url'), $data);
        }else {
            $shortlink = Shortlink::new($shortlinkValidator->get('url'), $user->id, $data);
        }

        dd($shortlink);
    }

    public function delete($id)
    {
        $shortlink = Shortlink::query()->findOrFail($id);

        // Delete form zaya
        Link::delete($shortlink->zaya_id);
        $shortlink->delete();

        dd('لینک کوتاه با موفقیت حذف شد.');
    }

    public function bulkDelete(Request $request)
    {
        $bulkDeleteValidator = BulkDeleteValidator::validateOrFail($request->all());

        foreach ($bulkDeleteValidator->get('ids') as $id) {
            $shortlink = Shortlink::query()->find($id);
            if (! $shortlink) {
                continue;
            }
            Link::delete($shortlink->zaya_id);
            $shortlink->delete();
        }

        dd('لینک های کوتاه با موفقیت حذف شدند.');
    }
}
