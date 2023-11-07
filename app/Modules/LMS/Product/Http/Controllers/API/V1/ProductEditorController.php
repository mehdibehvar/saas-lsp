<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentSteps;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Http\Filters\ProductItemsFilter;
use App\Modules\LMS\Product\Validators\Product\AddChapterValidator;
use App\Modules\LMS\Product\Validators\Product\AddItemValidator;
use App\Modules\LMS\Product\Validators\Product\ImportChapterValidator;
use App\Modules\LMS\Product\Validators\Product\UpdateOrdersValidator;
use App\Modules\LMS\Product\Validators\ProductItem\AddAssessmentValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductEditorController extends Controller
{
    public function rich(Request $request, Product $product)
    {
        $allItems = $this->getAllItemsAsFlat($product, [], false, ['attachments']);
        $assessment = $this->getAssessment($product);
        $allItems['items_type'] = ProductItemType::casesWithName();
        $allItems['items_type_in_persian'] = [
            ProductItemType::Video->toPersian() => ProductItemType::Video->value,
            ProductItemType::Podcast->toPersian() => ProductItemType::Podcast->value,
            ProductItemType::Text->toPersian() => ProductItemType::Text->value,
            ProductItemType::Kata->toPersian() => ProductItemType::Kata->value,
            ProductItemType::Quiz->toPersian() => ProductItemType::Quiz->value,
        ];
        $allItems['assessment'] = $assessment;
        $allItems['upload_types'] = AttachmentType::caseWithPersianName();
        $allItems['assessment_types'] = CertificationAssessmentSteps::allExceptCertification();
        $allItems['assessment_types_in_persian'] = CertificationAssessmentSteps::englishNameWithPersianValue();
        $allItems['storage_api_key'] = generateStorageJWTToken(auth()->id());

        return JsonResponse::success('', $allItems);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product/{product:id}/item",
     *     summary="Adds a new item",
     *     tags={"Product"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="chapter_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="type",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     type="int"
     *                 ),
     *                 example={"type": "2", "title": "New episode", "description": "This is a new episode"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "با موفقیت ایجاد گردید", "data": {"title": "", "description": "", "type": ""}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function addItem(Request $request, Product $product)
    {
        $addItemValidator = AddItemValidator::fromRequest($request->all());
        if ($addItemValidator->hasErrors() or $addItemValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($addItemValidator->errorsForApi()[0]);
        }

        $chapter = ProductItem::find($addItemValidator->get('chapter_id'));
        if (in_array($chapter->type, [ProductItemType::Contest, ProductItemType::Assessment])) {
            $nextItemOrder = ProductItem::where('parent_id', $chapter->id)->count();
            if ($nextItemOrder > 0) {
                $nextItemOrder += 1;
            }
            $productItem = new ProductItem([
                'type' => ProductItemType::from($addItemValidator->get('type')),
                'title' => $addItemValidator->get('title'),
                'creator_id' => $request->user()->id,
                'parent_id' => intval($chapter->id),
                'published_at' => null,
                'scheduled_for' => null,
                'is_demo' => false,
                'order' => $nextItemOrder,
            ]);
        } else {
            $nextItemOrder = ProductItem::where('parent_id', $chapter->id)->count();
            if ($nextItemOrder > 0) {
                $nextItemOrder += 1;
            }
            $productItem = new ProductItem([
                'type' => ProductItemType::from($addItemValidator->get('type')),
                'title' => $addItemValidator->get('title'),
                'creator_id' => $request->user()->id,
                'published_at' => null,
                'scheduled_for' => null,
                'is_demo' => false,
                'parent_id' => intval($addItemValidator->get('chapter_id')),
                'order' => $nextItemOrder,
            ]);
        }

        $product->items()->save($productItem);
//        Enrollment::updateMainItemsCount($product);

        return JsonResponse::successfullyCreated('با موفقیت اضافه شد', [
            'title' => $productItem->title,
            'description' => $productItem->description,
            'type' => $productItem->type->name,
            'product_item' => $productItem,
            'stats' => $this->getAllItems($product)['stats']
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product/{product:id}/chapter",
     *     summary="Adds a new chapter",
     *     tags={"Product"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="type",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="description",
     *                     type="string"
     *                 ),
     *                 example={"type": "1|8", "title": "New episode", "description": "This is a new episode"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "با موفقیت ایجاد گردید", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function addChapter(Request $request, Product $product)
    {
        $addChapterValidator = AddChapterValidator::fromRequest($request->all());
        if ($addChapterValidator->hasErrors() or $addChapterValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($addChapterValidator->errorsForApi()[0]);
        }

        try {
            $orderValue = $product->items->max('order') + 1;

            $type = $addChapterValidator->get('type') ?
                ProductItemType::from($addChapterValidator->get('type')) :
                ProductItemType::Chapter;

            $params = [
                'type' => $type,
                'title' => $addChapterValidator->get('title'),
                'order' => $orderValue,
                'creator_id' => $request->user()->id,
                'description' => $addChapterValidator->get('description'),
                'is_demo' => false,
                'published_at' => null,
                'scheduled_for' => null,
                'is_wrapper' => 1,
            ];

            $productItem = $product->items()->create($params);
            if ($productItem) {
                return JsonResponse::successfullyCreated('با موفقیت ایجاد گردید', [
                    'product_item' => $productItem
                ]);
            }

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
        return JsonResponse::serviceUnavailable('خطایی در ایجاد بخش اتفاق افتاده است');
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product/{product:id}/assessment",
     *     summary="Adds a new chapter",
     *     tags={"Product"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="type",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="description",
     *                     type="string"
     *                 ),
     *                 example={"type": "10|11", "title": "New episode", "description": "This is a new assessment"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "با موفقیت ایجاد گردید", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function addAssessment(Request $request, Product $product)
    {
        $addAssessmentValidator = AddAssessmentValidator::fromRequest($request->all());
        if ($addAssessmentValidator->hasErrors() or $addAssessmentValidator->hasCustomError()) {
            return JsonResponse::badRequest($addAssessmentValidator->errorsForApi()[0]);
        }

        $finialAssessmentChapterExists = ProductItem::where('product_id', $product->id)->whereIn('type', [ProductItemType::Assessment, ProductItemType::Contest])->first();
        if ($addAssessmentValidator->get('type') == ProductItemType::Assessment->value and $finialAssessmentChapterExists) {
            return JsonResponse::forbidden('سرفصل آزمون پایانی وجود دارد');
        }

        $orderValue = $product->items->max('order') + 1;
        $type = $addAssessmentValidator->get('type');

        $params = [
            'type' => $type,
            'title' => $addAssessmentValidator->get('title'),
            'order' => $orderValue,
            'creator_id' => $request->user()->id,
            'description' => $addAssessmentValidator->get('description'),
            'is_wrapper' => 1,
        ];

        $productItem = $product->items()->create($params);
        if ($productItem) {
            $this->addDefaultAssessmentItems($request, $product, $productItem, $type);

            $data = $productItem->toArray();
            $data['items'] = $productItem->items()->get()->toArray();
            return JsonResponse::successfullyCreated('با موفقیت ایجاد گردید', $data);
        }

        return JsonResponse::serviceUnavailable('خطایی در ایجاد بخش اتفاق افتاده است');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/{product:id}/sort",
     *     summary="Sort product's items",
     *     tags={"Product"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "اطلاعات با موفقیت به روز رسانی شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function sort(Request $request, Product $product)
    {
        $updateOrdersValidator = UpdateOrdersValidator::fromRequest($request->all());
        if ($updateOrdersValidator->hasErrors() or $updateOrdersValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($updateOrdersValidator->errorsForApi()[0]);
        }

        foreach ($updateOrdersValidator->get('items') as $position => $productItemId) {
            ProductItem::where('id', $productItemId)
                ->where('product_id', $product->id)
                ->first()
                ->update([
                    'order' => intval($position) + 1
                ]);
        }

        return JsonResponse::success('مرتب سازی انجام شد');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/search-chapters",
     *     summary="Search throgh all chapters",
     *     tags={"Product"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function searchThroughTheChapters(Request $request, Product $product)
    {
        $productItemsFiler = new ProductItemsFilter();

        $chapters = $productItemsFiler
            ->searchWithoutRelation($request->get('s'))
            ->cloneQuery()
            ->where('type', ProductItemType::Chapter)
            ->where('product_id', '!=', $product->id)
            ->get()
            ->toArray();

        return JsonResponse::success('', $chapters);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product/{product:id}/import-chpater",
     *     summary="Adds a new chapter",
     *     tags={"Product"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="chapter_ids",
     *                     type="array",
     *                      @OA\Items(
     *
     *                      )
     *                 ),
     *                 example={"type": "[1,2,3]"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function importChapter(Request $request, Product $product)
    {
        $importChapterValidator = ImportChapterValidator::fromRequest($request->all());
        if ($importChapterValidator->hasErrors()) {
            return JsonResponse::unprocessableEntity($importChapterValidator->errorsForApi()[0]);
        }

        $chapterIDs = $importChapterValidator->get('chapter_ids');
        $chapters = ProductItem::whereIn('id', $chapterIDs)->get();
        $newChapters = [];
        foreach ($chapters as $sourceChapter) {
            $params = [
                'root_item' => $sourceChapter->id,
                'type' => $sourceChapter->type,
                'title' => $sourceChapter->title,
                'order' => $product->items->max('order') + 1,
                'creator_id' => $sourceChapter->creator_id,
                'description' => $sourceChapter->description,
                'published_at' => null,
                'scheduled_for' => null,
                'is_demo' => false,
            ];
            $newChapter = $product->items()->create($params);

            # add items
            $i = 1;
            foreach ($sourceChapter->items as $sourceItem) {
                $params = [
                    'root_item' => $sourceItem->id,
                    'parent_id' => $newChapter->id,
                    'type' => $sourceItem->type,
                    'title' => $sourceItem->title,
                    'order' => $product->items->max('order') + ($i++),
                    'creator_id' => $sourceItem->creator_id,
                    'description' => $sourceItem->description,
                    'published_at' => null,
                    'scheduled_for' => null,
                    'is_demo' => false,
                ];
                $newItem = $product->items()->create($params);

                # add attachments
                foreach ($sourceItem->attachments as $attachment) {
                    $newItem->attachments()->save($attachment);
                }
            }
            $newChapters[] = $newChapter->load('items');
        }

        return JsonResponse::success('', [
            'new_chapters' => $newChapters,
        ]);
    }

    public function getAllItems(Product $product): array
    {
        $productItems = $product->items()->get();
        $headings = ProductItem::query()->where('product_id', $product->id)->where('type', ProductItemType::Heading)->whereNull('root_item')->get()->toArray();
        $nextHeading = null;
        $items = [];
        $stats = [
            'headings_count' => count($headings),
            'chapters_count' => 0,
            'items_count' => 0,
            'katas_count' => 0,
            'quiz_count' => 0,
            'webinars_count' => 0,
            'videos_count' => 0,
        ];

        foreach ($productItems as $item) {
            if ($item->type == ProductItemType::Heading) {
                $nextHeading = next($headings);
                $item['chapters'] = $this->getChaptersOfHeading($product, $item, $nextHeading, $stats);
                $items['headings'][] = $item;

                $stats['chapters_count'] += count($item['chapters']);
            }
        }

        $items['stats'] = $stats;

        return $items;
    }

    public function getAllItemsAsFlat(Product $product, array $types = [], $justPublished = false, array $with = [], $withStats = true): array
    {
        $stats = [];
        if ($withStats) {
            $stats = [
                'headings_count' => $product->items()->where('type', ProductItemType::Heading)->count(),
                'chapters_count' => $product->items()->where('type', ProductItemType::Chapter)->count(),
                'katas_count' => $product->items()->where('type', ProductItemType::Kata)->count(),
                'quiz_count' => $product->items()->where('type', ProductItemType::Quiz)->count(),
                'webinars_count' => $product->items()->where('type', ProductItemType::Webinar)->count(),
                'videos_count' => $product->items()->where('type', ProductItemType::Video)->count(),
            ];
        }

        $defaultType = !empty($types) ? $types : [ProductItemType::Chapter, ProductItemType::Heading, ProductItemType::Contest, ProductItemType::Assessment];

        $items = $product
            ->items()
            ->with($with)
            ->whereIn('type', $defaultType)
            ->orderBy('order');

        if ($justPublished) {
            $items = $items->whereNotNull('published_at')->get();
        } else {
            $items = $items->get();
        }


        $items = $items->each(function ($item) use ($justPublished, $with, $product) {
            if (in_array($item->type, [ProductItemType::Chapter, ProductItemType::Contest, ProductItemType::Assessment])) {
                $items = $item->items()->with($with)->orderBy('order');
                if ($justPublished) {
                    $items = $items->whereNotNull('published_at')->get();
                } else {
                    $items = $items->get();
                }

                $item->items = $items->each(function ($item) use ($with, $product) {
                    $item->chapter_url = $item->chapter_url;
                    $item->item_url = $item->item_url;
                    $item->watch_item_link = route('course.item', [$product->slug, $item->parent_id, $item->id]);
                    $item->persian_scheduled_for = is_null($item->scheduled_for) ? null : nice_date($item->scheduled_for, 'Y-m-d H:i:s');
                    if (!empty($with) and !is_null($with)) {
                        $attachments = $item->attachments;
                        $attachmentsCount = [];
                        foreach ($attachments as $attachment) {
                            if (!is_null($attachment->url)) {
                                $attachment->full_url = Storage::url($attachment->url);
                            }
                            isset($attachmentsCount[$attachment->type->value]) ?
                                $attachmentsCount[$attachment->type->name] += 1 :
                                $attachmentsCount[$attachment->type->name] = 1;
                        }
                        $item->attachments_count = $attachmentsCount;
                    }

                })->toArray();
            }
        })->toArray();

        return [
            'stats' => $stats,
            'items' => $items
        ];
    }

    private function getChaptersOfHeading(Product $product, ProductItem $item, $nextHeading, &$stats): array
    {
        $chaptersOfHeading = ProductItem::where('product_id', $product->id)
            ->where('type', ProductItemType::Chapter)
            ->where('order', '>', $item->order);
        if (!is_bool($nextHeading)) {
            $chaptersOfHeading = $chaptersOfHeading->where('order', '<', $nextHeading['order'])->orderBy('order')->get()->toArray();
        } else {
            $chaptersOfHeading = $chaptersOfHeading->orderBy('order')->get()->toArray();
        }

        foreach ($chaptersOfHeading as $key => $chapter) {
            $chaptersOfHeading[$key]['items'] = $this->getItemsOfChapter($product, $chapter);
            $stats['items_count'] += count($chaptersOfHeading[$key]['items']);

            $this->getDifferentItemsCount($chaptersOfHeading[$key]['items'], $stats);
        }

        return $chaptersOfHeading;
    }

    private function getDifferentItemsCount(array $items, &$stats)
    {
        foreach ($items as $productItem) {
            switch ($productItem['type']) {
                case ProductItemType::Webinar->value:
                    $stats['webinars_count'] += 1;
                    break;
                case ProductItemType::Quiz->value :
                    $stats['quiz_count'] += 1;
                    break;
                case ProductItemType::Kata->value :
                    $stats['katas_count'] += 1;
                    break;
                case ProductItemType::Video->value :
                    $stats['videos_count'] += 1;
                    break;
            };
        }
    }

    private function getItemsOfChapter(Product $product, array $chapter): array
    {
        return ProductItem::query()->with('attachments')->where('product_id', $product->id)->where('parent_id', $chapter['id'])->orderBy('order')->get()->each(function ($item) {
            $item->persian_scheduled_for = is_null($item->scheduled_for) ? null : nice_date($item->scheduled_for, 'Y-m-d H:i:s');
            $attachments = $item->attachments;
            $attachmentsCount = [];
            foreach ($attachments as $attachment) {
                isset($attachmentsCount[$attachment->type->value]) ?
                    $attachmentsCount[$attachment->type->name] += 1 :
                    $attachmentsCount[$attachment->type->name] = 1;
            }
            $item->attachments_count = $attachmentsCount;
        })->toArray();
    }

    private function getAssessment(Product $product): array
    {
        return [
            'final_assessment_exists' => ProductItem::where('product_id', $product->id)->whereIn('type', [ProductItemType::Assessment, ProductItemType::Contest])->count()
        ];
    }

    private function addDefaultAssessmentItems(Request $request, Product $product, ProductItem $chapter, $type)
    {
        if (!in_array($type, [ProductItemType::Assessment->value, ProductItemType::Contest->value])) {
            return;
        }

        foreach ($request->get('certification_items') as $selectedItem) {
            $request->request->add([
                'type' => CertificationAssessmentSteps::toProductItem($selectedItem),
                'title' => CertificationAssessmentSteps::from($selectedItem)->toPersian(),
                'chapter_id' => $chapter->id
            ]);

            $this->addItem($request, $product);
        }
    }
}
