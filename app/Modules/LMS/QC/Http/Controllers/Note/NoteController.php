<?php

namespace App\Modules\LMS\QC\Http\Controllers\Note;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Exceptions\Business\NoteApplicationException;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\QC\Entities\Note;
use App\Modules\LMS\QC\Validators\Note\CreateNoteValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NoteController extends Controller
{
    public function add(Request $request)
    {
        $createNoteValidator = CreateNoteValidator::validateOrFail($request->all());

        try {
            $product = Product::whereSlug($createNoteValidator->get('slug'))->first();
            if (!$product) {
                throw ProductApplicationException::couldNotFindProduct();
            }

            if (!Subscription::exists(UserService::userId(), $product->id)) {
                throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
            }

            Note::create([
                'user_id' => UserService::userId(),
                'item_id' => $createNoteValidator->get('product_item_id'),
                'product_id' => $product->id,
                'note' => $createNoteValidator->get('note'),
                'second' => 0,
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success('یادداشت با موفقیت ثبت شد');
    }

    public function remove(Request $request, Note $note)
    {
        try {
            $note = Note::whereUserId(UserService::userId())->whereId($note->id)->first();
            if (!$note) {
                throw NoteApplicationException::noteDoesNotBelongToUser();
            }

            if (!Subscription::exists(UserService::userId(), $note->product->id)) {
                throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
            }

            $note->delete();
        } catch (\Exception $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success('یادداشت با موفقیت حذف شد');
    }
}
