<?php

namespace Core\Shortlinks\Http\Controllers;

use App\Core\User\Facades\UserService;
use Core\Persona\Http\Filters\AttachmentFilter;
use Core\Persona\Validators\BulkDeleteValidator;
use Core\Shortlinks\Entities\Shortlink;
use Core\Shortlinks\Facades\Link;
use Core\Shortlinks\Validator\ShortlinkValidator;
use Illuminate\Http\Request;

class ShortlinkController
{
    public function list(Request $request)
    {
        $pageSize = 10;
        $personas = (new AttachmentFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        dd($personas);
    }

    public function editForm($id)
    {
        $shortlink = Shortlink::query()->findOrFail($id);

        dd($shortlink);
    }

    public function createOrUpdate(Request $request)
    {
        $shortlinkValidator = ShortlinkValidator::validateOrFail($request->all());
        $user = UserService::user();
        $data = $shortlinkValidator->only(['alias', 'domain', 'password', 'description']);

        $id = $request->route('id');
        if ($id) {
            $shortlink = Shortlink::new($shortlinkValidator->get('url'), $user->id, $data);
        }else {
            $shortlink = Shortlink::query()->findOrFail($id);
            $shortlink = Shortlink::edit($shortlink, $shortlinkValidator->get('url'), $data);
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
