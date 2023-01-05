<?php

namespace Modules\LMS\Http\Controllers\Note;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Note\Note;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Exceptions\Business\EnrollmentApplicationException;
use Modules\LMS\Exceptions\Business\ProductApplicationException;
use Modules\LMS\Validators\Note\CreateNoteValidator;

class NoteController extends Controller
{
    public function store(Request $request)
    {
        $createNoteValidator = CreateNoteValidator::validateOrFail($request->all());

        try {
            $product = Product::whereSlug($createNoteValidator->get('slug'))->get();
            if (!$product) {
                throw ProductApplicationException::couldNotFindProduct();
            }

            if (!Enrollment::exists(UserService::userId(), $product->id)) {
                throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
            }

            Note::new(UserService::userId(), $createNoteValidator->get('item_id'), $createNoteValidator->get('note'))->save();
        } catch (\Exception $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success('یادداشت با موفقیت ثبت شد');
    }

    public function remove(Request $request)
    {
        $user_id = AuthService::user_id();
        $note = Note::whereUserId($user_id)->whereId(intval($request->request->get('note_id')));

        if (!Enrollment::exists($user_id, $note->product->id))
            throw CouldNotAccessProductItem::causeOfNoEnrollment();

        if (!$note) {
            return ResponseFactory::json(['success' => false, 'message' => 'امکان حذف کردن این یادداشت جزوه وجود ندارد']);
        }
        $note->delete();
        return ResponseFactory::json(['success' => true, 'message' => 'یادداشت با موفقیت حذف شد']);
    }
}
