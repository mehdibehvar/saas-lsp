<?php

declare(strict_types=1);

namespace App\Modules\LMS\Product\Services;

use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Http\Resources\UserResourceCollection;
use App\Exceptions\LSPInvalidData;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentException;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\DTOs\DemoVideosDTO;
use App\Modules\LMS\Product\DTOs\ProductParamDTO;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ChapterResourceCollection;
use App\Modules\LMS\Product\Http\Resources\ProductItemResourceCollection;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
use App\Modules\Support\Http\Filters\TopicsFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ProductRichCollector extends RichCollector
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $productsFilter = (new ProductsFilter())
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                },
                'enrollments',
            ])
            ->with(['terms'])
            ->dontList();
        $products = $apiDto->filterInstance($productsFilter);

        if ($request->has('condition')) {
            foreach ($request->get('condition') as $method => $condition) {
                $products->{$method}(($condition[0] ?? null), ($condition[1] ?? null), ($condition[2] ?? null));
            }
        }

        if($request->get('orderBy') !== null){
            $products = $products->orderBy('created_at', 'desc');
        }


        if ($request->has('count') && $request->get('count') !== null) {
            $products = $products->take($request->get('count'))->get();
            $products = ProductsResource::collection($products);
        } else {
            $products = $products->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());
            ProductsResource::collection($products);
        }

        $this->data['list'] = ($products?->toArray($request) ?? []);
    }

    public function param(Request $request, ProductParamDTO $productParamDTO)
    {
        $productParamService = new ProductParamService($productParamDTO);

        $this->data[$productParamDTO->getAs()] = $productParamService->result();
    }

    public function find(Request $request, array $data)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $product = (new ProductsFilter())
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                },
                'enrollments',
            ])
            ->with(array_merge(['terms'], $apiDTO->getWith()))
            ->cloneQuery()
            ->where('slug', $data['id'])
            ->orWhere('id', $data['id'])
            ->first();

        if (!$product) {
            return $this->data['find'] = [];
        }

        $this->data['find'] = (new ProductsResource($product))->toArray($request);
    }

    public function prevItem(Request $request, array $data)
    {
        $productItem = $this->findProductItem($data['product_item_id']);

        $prevItem = (new ProductItemNavigationService())->prevCourse($productItem, Auth::user());

        if (!$prevItem) {
            $this->data['prev_item'] = null;

            return;
        }

        $this->data['prev_item'] = (new ProductItemResourceCollection($prevItem))->toArray($request);
    }

    public function nextItem(Request $request, array $data)
    {
        $productItem = $this->findProductItem($data['product_item_id']);

        $nextItem = (new ProductItemNavigationService())->nextCourse($productItem, Auth::user());

        if (!$nextItem) {
            $this->data['next_item'] = null;

            return;
        }

        $this->data['next_item'] = (new ProductItemResourceCollection($nextItem))->toArray($request);
    }

    public function prevChapter(Request $request, array $data)
    {
        $service = new ProductItemNavigationService();

        $productItem = $this->findProductItem($data['product_item_id']);

        $prevChapter = $service->prevChapter($productItem, Auth::user());

        if (!$prevChapter) {
            $this->data['prev_chapter'] = null;

            return;
        }

        $firstItem = $service->firstCourseOfChapter($prevChapter, Auth::user());
        if ($firstItem) {
            $prevChapter->first_item = $firstItem;
        }

        $this->data['prev_chapter'] = (new ChapterResourceCollection($prevChapter, false))->toArray($request);
    }

    public function nextChapter(Request $request, array $data)
    {
        $service = new ProductItemNavigationService();

        $productItem = $this->findProductItem($data['product_item_id']);

        $nextChapter = $service->nextChapter($productItem, Auth::user());

        if (!$nextChapter) {
            $this->data['next_chapter'] = null;

            return;
        }

        $firstItem = $service->firstCourseOfChapter($nextChapter, Auth::user());
        if ($firstItem) {
            $nextChapter->first_item = $firstItem;
        }

        $this->data['next_chapter'] = (new ChapterResourceCollection($nextChapter, false))->toArray($request);
    }

    public function chapterStats(Request $request, array $data)
    {
        $userId = Auth::id();
        $product = Product::find($data['product_id']);
        $productItem = ProductItem::find($data['chapter_id']);
        $enrollment = Enrollment::findByUserAndProduct($userId, $product->id);
        if(!$product){
            throw new InvalidArgumentException('Invalid product id');
        }
        if(!$productItem){
            throw new InvalidArgumentException('Invalid product item id');
        }
        if ($enrollment === null) {
            throw EnrollmentException::userDoesNotHaveAccessToProduct();
        }

        $progressPercent = EnrollmentLog::query()
            ->where('enrollment_id', $enrollment->id)
            ->where('product_item_id', $productItem->id)
            ->where('user_id', $userId)
            ->first()?->progress_percent ?? 0;

        $this->data['chapter_stats'] = [
            'chapter_complete_percentage' => $progressPercent,
        ];
    }

    public function chapters(Request $request, array $data)
    {
        $product = Product::find($data['product_id']);
        if (!$product) {
            $this->data['chapters'] = ['items' => []];
            return;
        }

        $chapters = isset($data['without_headers']) && $data['without_headers']
            ? ProductItem::query()->has('publishedChildren')->with(['publishedChildren', 'media'])
            : ProductItem::query()->with(['publishedChildren', 'media']);

        $chapters = $chapters
            ->withCount(['publishedChildren'])
            ->where('product_id', $product->id)
            ->whereIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get();

        $chapters = ChapterResourceCollection::collection($chapters);

        $this->data['chapters'] = ['items' => $chapters->toArray($request)];
    }

    public function productItemTopics(Request $request, array $data)
    {
        $topicsFilter = new TopicsFilter();
        $topics = $topicsFilter
            ->withCount('replies')
            ->with(['creator', 'attachments', 'community', 'lastReplier', 'resolver'])
            ->search(($data['s'] ?? null))
            ->entityItem($data['entity_type'], $data['entity_id'])
            ->paginate($data['per_page'] ?? config('pagination.default_per_page'));

        $topics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        $this->data['topics'] = $topics->toArray();
    }

    public function productItemReviews(Request $request, array $data)
    {
        if (!in_array($data['type'], [ReviewType::ItemReview->value, ReviewType::ProductReview->value], true)) {
            return JsonResponse::notFound('');
        }

        $reviewFilter = new ReviewFilter();
        $review = $reviewFilter
            ->with(
                is_array($data['with']) ? $data['with'] : (json_decode($data['with'], true) ?? [])
            )
            ->cloneQuery();

        if ($data['type'] === ReviewType::ItemReview->value) {
            $review = $review->where('type', ReviewType::ItemReview->value)->where('item_id', $data['id'])->get();
        } else {
            $review = $review->where('type', ReviewType::ProductReview->value)->where('product_id', $data['id'])->get();
        }

        $this->data['reviews'] = $review->toArray();
    }

    public function enrollmentSignalVisited(Request $request, array $data)
    {
        $user = Auth::user();

        $enrollment = Enrollment::findByUserAndProduct($user->id, $data['product_id']);

        EnrollmentLog::visited(ProductItem::find($data['product_item_id']), $enrollment, $user, $request->ip());

        $this->data['enrollment'] = $enrollment;
    }

    public function faculty(Request $request, array $data)
    {
        /** @var Product $product */
        $product = Product::query()->find($data['product_id']);

        $faculty = $product->userFaculty()
            ->with('employee.position', 'resume')
            ->get();

        $mainTeacher = $faculty->where('pivot.is_main', true)
            ->where('pivot.type', FacultyType::Teacher->value)
            ->first();

        $others = [];
        $otherTeacher = $faculty->where('pivot.is_main', false)->values();
        foreach ($otherTeacher as $index => $item) {
            $others[$index]['type'] = $item->pivot->type === FacultyType::Teacher->value ? 'teacher' : 'mentor';
            $others[$index]['user'] = $item->toArray();
            $others[$index]['user']['avatar'] = MediaTransformUtility::handle($item, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE);
        }

        $this->data['faculty'] = [
            'main_teacher' => null !== $mainTeacher ? new UserResourceCollection($mainTeacher) : [],
            'others' => $others,
        ];
    }

    public function demoVideos(Request $request, DemoVideosDTO $demoVideosDTO)
    {
        /** @var null|Product $product */
        $product = Product::query()->find($demoVideosDTO->getProductId());

        if (!$product) {
            $this->data['demo_videos'] = null;

            return;
        }

        if (isset($product->meta['demo_video_urls']) && !empty($product->meta['demo_video_urls'])) {
            $this->data['demo_videos'] = array_values(array_filter($product->meta['demo_video_urls'], 'is_valid_url'));

            return;
        }

        $demoVideoItems = HasAttachment::query()
            ->join('lms_product_items', 'core_entity_has_attachment.entity_id', '=', 'lms_product_items.id')
            ->join('core_attachments', 'core_attachments.id', '=', 'core_entity_has_attachment.attachment_id')
            ->where('core_entity_has_attachment.entity_type', 'lms_product_items')
            ->where('lms_product_items.product_id', $product->id)
            ->where('lms_product_items.is_demo', 1)
            ->whereNotNull('lms_product_items.published_at')
            ->where('lms_product_items.type', ProductItemType::Video)
            ->where('core_attachments.type', AttachmentType::MAIN_VIDEO)
            ->take(($demoVideosDTO->getVideoCount() ?? 5))
            ->get();

        $demoVideoItems = $demoVideoItems->shuffle();

        $videosLink = [];

        foreach ($demoVideoItems as $item) {
            $videosLink[] = Storage::url($item->url);
        }

        $this->data['demo_videos'] = $videosLink;
    }

    public function stats(Request $request)
    {
        $onSaleProducts = Product::query()
            ->selectRaw('type, COUNT(type) as count')
            ->whereIn('type', ProductType::cases())
            ->where('dont_list', false)
            ->groupBy('type')
            ->get()
            ->each(function ($item) {
                $item->type_name = Str::snake($item->type->name);
            })
            ->keyBy('type_name')
            ->toArray();

        $this->data['stats'] = [
            'on_sale_products_count' => $onSaleProducts,
        ];
    }

    public function result(string $key = null): array
    {
        return $key === null ? $this->data : ($this->data[$key] ?? []);
    }

    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return match ($methodName) {
            'demoVideos' => DemoVideosDTO::arguments($requestData),
            'param' => ProductParamDTO::init(Request::capture(), $requestData),
            default => null,
        };
    }

    private function findProductItem($productItemId): ProductItem
    {
        $productItem = ProductItem::find($productItemId);

        if (!$productItem) {
            throw new LSPInvalidData('Product item not found');
        }

        return $productItem;
    }
}
