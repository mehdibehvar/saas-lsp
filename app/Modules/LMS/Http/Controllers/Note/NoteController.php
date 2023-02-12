<?php

namespace App\Modules\LMS\Http\Controllers\Note;

use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\LMS\Entities\Enrollment\Enrollment;
use App\Modules\LMS\Entities\Note\Note;
use App\Modules\LMS\Entities\Product\Product;
use App\Modules\LMS\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Exceptions\Business\NoteApplicationException;
use App\Modules\LMS\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Validators\Note\CreateNoteValidator;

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

            if (!Enrollment::exists(UserService::userId(), $product->id)) {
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

            if (!Enrollment::exists(UserService::userId(), $note->product->id)) {
                throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
            }

            $note->delete();
        } catch (\Exception $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success('یادداشت با موفقیت حذف شد');
    }
}
