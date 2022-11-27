<?php

namespace Core\Shortlinks\Http\Controllers;

use Core\Persona\Validators\BulkDeleteValidator;
use Core\Shortlinks\Entities\Shortlink;
use Core\Shortlinks\Facades\Link;
use Illuminate\Http\Request;

class DeleteShortlinksController
{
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
