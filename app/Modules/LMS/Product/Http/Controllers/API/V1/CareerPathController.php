<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\Entities\Setting;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\CareerPath;
use App\Modules\LMS\Product\Entities\CareerPathItem;
use App\Modules\LMS\Product\Enums\CareerPathAttachmentType;
use App\Modules\LMS\Product\Http\Filters\CareerPathsFilter;
use App\Modules\LMS\Product\Validators\CareerPath\AddAttachmentValidator;
use App\Modules\LMS\Product\Validators\CareerPath\AddItemCareerPathValidator;
use App\Modules\LMS\Product\Validators\CareerPath\RemoveCareerPathValidator;
use App\Modules\LMS\Product\Validators\CareerPath\SaveCareerPathValidator;
use Illuminate\Http\Request;

class CareerPathController extends Controller
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $careerPaths = $apiDto->filterInstance(new CareerPathsFilter());

        if ($request->has('order_by')) {
            $careerPaths = $careerPaths->orderBy('id', $request->get('order_by'));
        }

        $careerPaths = $careerPaths->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($careerPaths?->toArray() ?? []));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/career-path/save-info",
     *     summary="Adds or update a product",
     *     tags={"Career path"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="career_path_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="name_fa",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="name_en",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="slug",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="days_to_complete",
     *                     type="int"
     *                 ),
     *                 example={"career_path_id": "2(it's nullable)","name_fa": "تست", "name_en": "test", "slug": "test-1", "days_to_complete": 2}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "ایجاد شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function saveInfo(Request $request)
    {
        $saveCareerPathValidator = SaveCareerPathValidator::fromRequest($request->all());
        if ($saveCareerPathValidator->hasErrors() or $saveCareerPathValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $saveCareerPathValidator->errors());
        }

        try {
            if (!is_null($saveCareerPathValidator->get('career_path_id'))) {
                $careerPath = CareerPath::find($saveCareerPathValidator->get('career_path_id'));
                $careerPath->update([
                    'name_fa' => $saveCareerPathValidator->get('name_fa'),
                    'name_en' => $saveCareerPathValidator->get('name_en'),
                    'slug' => $saveCareerPathValidator->get('slug'),
                    'days_to_complete' => $saveCareerPathValidator->get('days_to_complete'),
                ]);

                return JsonResponse::success('بروزرسانی شد');
            }

            CareerPath::create([
                'name_fa' => $saveCareerPathValidator->get('name_fa'),
                'name_en' => $saveCareerPathValidator->get('name_en'),
                'slug' => $saveCareerPathValidator->get('slug'),
                'days_to_complete' => $saveCareerPathValidator->get('days_to_complete'),
                'created_by' => $request->user()->id,
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::badRequest($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('ایجاد شد');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/career-path/{careerPath:id}",
     *     summary="Show career path detail",
     *     tags={"Career path"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {"slug": "", "name_fa": "", "name_en": "", "description": "", "notes": "", "days_to_complete": 1, "meta": "{}", "created_by": 1,}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function show(Request $request, $id)
    {
        $apiDto = APIDTO::fromRequest($request);
        $careerPathFilter = new CareerPathsFilter();
        $careerPath = $careerPathFilter->
        with($apiDto->getWith())
            ->cloneQuery()
            ->orWhere('slug', $id)
            ->orWhere('id', $id)
            ->first();

        $careerPathAsArray = $careerPath?->toArray();
        $careerPathAsArray['notes'] = $careerPath->getNotesAndAttachments();

        return JsonResponse::success('', $careerPathAsArray);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/career-path/{careerPath:id}/items",
     *     summary="Show career path's items",
     *     tags={"Career path"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {{{ "id": 2, "career_path_id": 1, "item_type": "product", "item_id": 1, "ord": 1, "created_at": "2023-03-13T09:01:11.000000Z" }}}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function showItems(Request $request, CareerPath $careerPath)
    {
        $careerPathProductItems = $careerPath->careerPathItems()
            ->join('lms_product_items', 'lms_career_path_items.item_id', '=', 'lms_product_items.id')
            ->join('lms_products', 'lms_product_items.product_id', '=', 'lms_products.id')
            ->orderBy('ord')
            ->get(['lms_product_items.title', 'lms_products.supertype', 'lms_career_path_items.id', 'lms_career_path_items.career_path_id', 'lms_career_path_items.item_type', 'lms_career_path_items.item_id', 'lms_career_path_items.ord', 'lms_career_path_items.created_at']);

        return JsonResponse::success('', $careerPathProductItems->groupBy('supertype')->toArray());
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/career-path/{careerPath:id}/add-item",
     *     summary="Add an item to career path",
     *     tags={"Career path"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="item_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="item_type",
     *                     type="string"
     *                 ),
     *                 example={"item_id": "1", "item_type": "product|product_item"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "اضافه شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function addItem(Request $request, CareerPath $careerPath)
    {
        $addItemCareerPathValidator = AddItemCareerPathValidator::fromRequest($request->all());
        if ($addItemCareerPathValidator->hasErrors() or $addItemCareerPathValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $addItemCareerPathValidator->errors());
        }

        try {
            $itemExists = $careerPath->careerPathItems()
                ->where('item_type', $addItemCareerPathValidator->get('item_type'))
                ->where('item_id', $addItemCareerPathValidator->get('item_id'))
                ->first();

            if ($itemExists) {
                return JsonResponse::badRequest('آیتم از قبل وجود دارد');
            }

            $careerPath->careerPathItems()->create([
                'item_type' => $addItemCareerPathValidator->get('item_type'),
                'item_id' => $addItemCareerPathValidator->get('item_id'),
                'ord' => $careerPath->careerPathItems()->latest()->first()?->ord + 1,
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::badRequest($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('اضافه شد');
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/lms/career-path/{careerPath:id}/remove-item",
     *     summary="Remove a product to career path",
     *     tags={"Career path"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="item_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="item_type",
     *                     type="string"
     *                 ),
     *                 example={"item_id": "1", "item_type": "product|product_item"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "حذف شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function removeItem(Request $request, CareerPath $careerPath)
    {
        $removeCareerPathValidator = RemoveCareerPathValidator::fromRequest($request->all());
        if ($removeCareerPathValidator->hasErrors() or $removeCareerPathValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $removeCareerPathValidator->errors());
        }

        try {
            $careerPath->careerPathItems()
                ->where('item_type', $removeCareerPathValidator->get('item_type'))
                ->where('id', $removeCareerPathValidator->get('item_id'))
                ->first()
                ->delete();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('حذف شد');
    }

    /**
     * @OA\Put(
     *     path="/api/v1/lms/career-path/{careerPath:id}/reorder",
     *     summary="Reorder career path items",
     *     tags={"Career path"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function reOrder(Request $request, CareerPath $careerPath)
    {
        if (!$request->has('ids')) {
            return JsonResponse::badRequest('آیدی آیتم ها اجباری است');
        }

        $ids = $request->get('ids');
        foreach ($ids as $sortOrder => $id) {
            $careerPathItem = CareerPathItem::where('item_id', $id['id'])->where('item_type', $id['type'])->first();
            if (!$careerPathItem) {
                continue;
            }
            $careerPathItem->ord = $sortOrder + 1;
            $careerPathItem->save();
        }

        return JsonResponse::success('');
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/career-path/{careerPath:id}/add-attachment",
     *     summary="Add or update an attachment to a career path",
     *     tags={"Career path"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="content",
     *                     type="file|text"
     *                 ),
     *                 @OA\Property(
     *                     property="type",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="user_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="attachment_id",
     *                     type="nullable|int"
     *                 ),
     *                 example={"content": "test text", "type": "voice|text", "user_id": 1, "attachment_id": "nullable| pass it if want to update"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "پیوست اضافه شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function addOrUpdateAttachment(Request $request, CareerPath $careerPath)
    {
        $addAttachmentValidator = AddAttachmentValidator::fromRequest($request->all());
        if ($addAttachmentValidator->hasErrors() or $addAttachmentValidator->hasCustomError()) {
            return JsonResponse::badRequest($addAttachmentValidator->errorsForApi()[0]);
        }

        try {
            if (is_null($addAttachmentValidator->get('attachment_id')) and $addAttachmentValidator->get('type') == CareerPathAttachmentType::Voice->value) {
                $fileData = json_decode($addAttachmentValidator->get('content'), true);
                $fileData['user_id'] = $addAttachmentValidator->get('user_id') ?? $request->user()->id;
                $attachment = Attachment::createOrUpdate($fileData);
                $careerPath->attachments()->save($attachment);

                return JsonResponse::success('پیوست اضافه شد', $careerPath->getNotesAndAttachments());
            }

            if (!is_null($addAttachmentValidator->get('attachment_id')) and $addAttachmentValidator->get('type') == CareerPathAttachmentType::Voice->value) {
                $attachment = Attachment::find($addAttachmentValidator->get('attachment_id'));
                $fileData = json_decode($addAttachmentValidator->get('content'), true);
                $fileData['user_id'] = $addAttachmentValidator->get('user_id') ?? $request->user()->id;
                Attachment::createOrUpdate($fileData, $addAttachmentValidator->get('title') ?? '', $attachment);

                return JsonResponse::success('پیوست بروزرسانی شد', $careerPath->getNotesAndAttachments());
            }

            if (is_null($addAttachmentValidator->get('attachment_id')) and $addAttachmentValidator->get('type') == CareerPathAttachmentType::Text->value) {
                $careerPath->addTextNote($addAttachmentValidator->get('user_id') ?? $request->user()->id, $addAttachmentValidator->get('content'));

                return JsonResponse::success('پیوست اضافه شد', [
                    'notes' => $careerPath->getNotesAndAttachments(),
                ]);
            }

            if (!is_null($addAttachmentValidator->get('attachment_id')) and $addAttachmentValidator->get('type') == CareerPathAttachmentType::Text->value) {
                $careerPath->updateTextNote($addAttachmentValidator->get('attachment_id'), $addAttachmentValidator->get('user_id'), $addAttachmentValidator->get('content'));

                return JsonResponse::success('پیوست بروزرسانی شد', [
                    'notes' => $careerPath->getNotesAndAttachments(),
                ]);
            }

        } catch (\Exception $exception) {
            return JsonResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/lms/career-path/{careerPath:id}/remove-attachment",
     *     summary="Remove an attachment of a career path",
     *     tags={"Career path"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="content",
     *                     type="file|text"
     *                 ),
     *                 @OA\Property(
     *                     property="type",
     *                     type="string"
     *                 ),
     *                 example={"content": "test text", "type": "voice|text"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "پیوست حذف شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function removeAttachment(Request $request, CareerPath $careerPath, $id)
    {
        if (!$request->has('type') and !in_array($request->get('type'), ['text', 'voice'])) {
            return JsonResponse::badRequest('مقدار type اجباری است');
        }

        $attachments = $careerPath->getNotesAndAttachments();

        foreach ($attachments as $key => $attachment) {
            if ($attachment['id'] == $id and $attachment['type'] == $request->get('type')) {

                if (in_array($attachment['type'], ['attachment', 'voice'])) {
                    $careerPath->attachments()->delete($attachment['id']);
                } else {

                    $notes = $careerPath->notes ?? [];
                    foreach ($notes as $k => $note) {
                        if ($notes[$k]['id'] == $id) {
                            unset($notes[$k]);

                            $careerPath->notes = array_values($notes);
                            $careerPath->save();
                        }
                    }
                }

                return JsonResponse::success('پیوست حذف شد');
            }
        }

        return JsonResponse::badRequest('پیوست یافت نشد');
    }
}
