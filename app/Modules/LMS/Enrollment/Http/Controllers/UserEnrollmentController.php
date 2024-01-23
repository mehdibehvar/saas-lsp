<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Http\Resources\FreeProductForEmployeeResourceTransformer;
use App\Modules\LMS\Enrollment\Http\Resources\StartItemTransformerResourceCollection;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\QC\DTOs\ReviewDTO;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\LMS\QC\Repositories\ReviewRepository;
use App\Modules\Support\Entities\Topic;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class UserEnrollmentController
{
    private EnrollmentLogService $enrollmentLogService;

    public function __construct()
    {
        $this->enrollmentLogService = new EnrollmentLogService();
    }

    public function list(Request $request)
    {
        $enrollments = Enrollment::query()
            ->has('entity')
            ->where('entity_type', 'lms_products')
            ->with(['entity'])
            ->where('user_id', $request->user()->id)
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->orderByDesc('last_log_date')
            ->get();

        $employee = Employee::findByUserId(UserService::userId());
        if (!$employee) {
            $freeProductsForCurrentUser = null;

            return WebResponse::view('modules.me.enrollment.list.index', compact('enrollments', 'freeProductsForCurrentUser'));
        }

        $employeeCurrentPositionsName = $employee->allPositions()->pluck('name_en')->toArray();

        $freeProductsForCurrentUser = Product::query()
            ->where('is_on_sale', 1)
            ->where(function (Builder $query) use ($employeeCurrentPositionsName) {
                foreach ($employeeCurrentPositionsName as $name) {
                    $query->orWhereJsonContains('free_access', $name);
                }
            })
            ->where(function (Builder $query) use ($enrollments) {
                $query->whereNotIn('id', $enrollments->pluck('entity_id')->toArray());
            })
            ->with([
                'userFaculty' => fn ($query) => $query->wherePivot('is_main', true)
                    ->wherePivot('type', FacultyType::Teacher)
                    ->with('employee.position', 'resume')
            ])
            ->get();

        $freeProductsForCurrentUser->each(function ($product) {
            $product->main_teacher = $product->userFaculty->first();
        });

        $freeProductsForCurrentUser = FreeProductForEmployeeResourceTransformer::collection($request, $freeProductsForCurrentUser);

        return WebResponse::view('modules.me.enrollment.list.index', compact('enrollments', 'freeProductsForCurrentUser'));
    }

    public function start(Request $request, Product $product)
    {
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        if (!$enrollment) {
            return redirect()->route('me.enrollment.list');
        }
        $item = $this->getLastVisitedItem($enrollment);
        if (is_null($item['item_id']) && is_null($item['chapter_id'])) {
            return redirect()->route('me.enrollment.list');
        }

        return redirect()->route('course.item', [$product->slug, $item['chapter_id'], $item['item_id']]);
    }

    public function chapters(Request $request, Product $product)
    {
        $product->loadCount([
            'items as chapters_count' => function ($query) {
                $query->where('type', ProductItemType::Chapter)
                    ->whereNotNull('published_at');
            },
            'items' => function ($query) {
                $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                    ->whereNotNull('published_at');
            }
        ])->load([
            'userFaculty' => fn ($query) => $query->wherePivot('type', FacultyType::Teacher)->wherePivot('is_main', true)
        ]);
        $product->main_teacher = $product->userFaculty->first();

        $chapters = ProductItem::query()
            ->withCount(['items'])
            ->where('product_id', $product->id)
            ->where('type', ProductItemType::Chapter)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get();

        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        if (!$enrollment) {
            return redirect()->route('me.enrollment.list');
        }

        $chaptersLog = EnrollmentLog::query()
            ->whereIn('product_item_id', $chapters->pluck('id')->toArray())
            ->where('enrollment_id', $enrollment->id)
            ->where('user_id', UserService::userId())
            ->get()
            ->keyBy('product_item_id');

        return WebResponse::view(
            'modules.lms.product.chapters.index',
            compact('product', 'chapters', 'chaptersLog')
        );
    }

    public function startChapter(Request $request, Product $product, $chapterId)
    {
        $chapter = ProductItem::query()->findOrFail($chapterId);

        return redirect()->route('course.item', [$product->slug, $chapterId, $chapter->firstItemOfChapter()?->id]);
    }

    public function startItem(Request $request, Product $product, $chapterId, $itemId)
    {
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);

        if (!$enrollment) {
            abort(403);
        }

        $chapterItems = ProductItem::query()
            ->with(['attachments', 'log'])
            ->where('parent_id', $chapterId)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get();
        $chapterItemsLogCount = EnrollmentLog::query()
            ->where('user_id', UserService::userId())
            ->where('enrollment_id', $enrollment->id)
            ->whereIn('product_item_id', $chapterItems->pluck('id')->toArray())
            ->whereNull('progress_percent')
            ->count();

        $chapter = ProductItem::query()->whereNotNull('published_at')->findOrFail($chapterId);
        $userChapterLog = EnrollmentLog::query()
            ->where('user_id', UserService::userId())
            ->where('enrollment_id', $enrollment->id)
            ->where('product_item_id', $chapter->id)
            ->whereNotNull('progress_percent')
            ->first();

        $nextChapter = $chapter->next();
        $prevChapter = $chapter->prev();

        $eagerCount = ['reviews' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)];
        foreach (ReviewRate::cases() as $case) {
            $name = str($case->name)->snake()->value();
            $eagerCount["reviews as {$name}"] = fn ($query) => $query->where('status', ReviewStatus::PublicReview)->where('rate', $case);
        }
        $item = ProductItem::with([
            'attachments',
            'log',
            'reviews' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)
        ])
            ->withCount($eagerCount)
            ->whereNotNull('published_at')
            ->findOrFail($itemId);
        $nextItem = $item->next();
        $prevItem = $item->prev();

        if ($nextItem) {
            $nextItem->is_lock = (new ProductItemLockService($enrollment))->isLock($nextItem);
        }

        $topics = Topic::query()
            ->with(['lastReplier', 'resolver', 'creator'])
            ->where('entity_type', 'lms_product_items')
            ->where('entity_id', $item->id)
            ->orderByDesc('id')
            ->get();

        $enrollmentLogDto = new EnrollmentLogDTO(
            $product,
            $item,
            UserService::user(),
            $request->ip(),
            EnrollmentLogType::Visited,
        );
        $this->enrollmentLogService->log($enrollmentLogDto);
        $user = UserService::user();

        $startItemTransformer = new StartItemTransformerResourceCollection($request, $item);
        $startItemTransformer
            ->setEnrollment($enrollment)
            ->setProduct($product)
            ->setChapterItems($chapterItems)
            ->setChapterItemsLogCount($chapterItemsLogCount)
            ->setChapter($chapter)
            ->setTopics($topics)
            ->setUser($user);

        if ($nextChapter) {
            $startItemTransformer->setNextChapter($nextChapter);
        }
        if ($prevChapter) {
            $startItemTransformer->setPrevChapter($prevChapter);
        }
        if ($nextItem) {
            $startItemTransformer->setNextItem($nextItem);
        }
        if ($prevItem) {
            $startItemTransformer->setPrevItem($prevItem);
        }
        if($userChapterLog){
            $startItemTransformer->setUserChapterLog($userChapterLog);
        }

        $startItemTransformer = $startItemTransformer->transform();

        return WebResponse::view('modules.lms.product.screen.index', compact('startItemTransformer'));
    }

    public function completeItem(Request $request, Product $product, $itemId)
    {
        /** @var ProductItem $productItem */
        $productItem = ProductItem::query()->find($itemId);
        $user = UserService::user();

        $enrollmentLogDto = new EnrollmentLogDTO(
            $product,
            $productItem,
            $user,
            $request->ip(),
            EnrollmentLogType::Completed,
        );
        $this->enrollmentLogService->log($enrollmentLogDto);

        if ($request->has('rate')) {
            $dto = new ReviewDTO(
                $productItem,
                UserService::userId(),
                ReviewRate::tryFrom($request->get('rate')),
                $request->get('comment'),
            );
            resolve(ReviewRepository::class)->createReview($dto);
        }

        $chapter = ProductItem::query()
            ->where('id', $productItem->parent_id)
            ->first();
        $nextItem = $productItem->next();
        if ($nextItem === null || $nextItem->parent_id != $chapter->id) {
            $chapter = $chapter->next();
        }

        return JsonResponse::success(
            'نظر شما با موفقیت ثبت شد',
            ['backUrl' => route('course.item', [$product->slug, $chapter->id, $nextItem->id])]
        );
    }

    public function stats(Request $request)
    {
        $user = UserService::user();

        $coursesCount = Enrollment::where('user_id', $user->id)->count();
        $questionsCount = Topic::where('creator_id', $user->id)->count();
        $commentsCount = Comment::where('author_id', $user->id)->count();
        $daysWith7learn = Carbon::parse($user->created_at)->diffInDays(Carbon::now());

        $enrollments = Enrollment::with(['entity'])->where('user_id', UserService::user()->id)->get();

        return WebResponse::view('modules.me.stats.index', compact('coursesCount', 'questionsCount', 'commentsCount', 'daysWith7learn', 'enrollments'));
    }

    public function enrollFreely(Request $request, Product $product)
    {
        if (Enrollment::exists(UserService::userId(), $product->id, 'lms_products')) {
            return JsonResponse::badRequest('شما در این دوره ثبت نام کرده اید');
        }

        $employee = Employee::findByUserId(UserService::userId());
        if (!$employee) {
            return JsonResponse::forbidden('شما کارمند سازمان نیستید');
        }

        $employeeAllPositions = $employee->allPositions()->pluck('name_en')->toArray();
        if (empty(array_intersect($employeeAllPositions, ($product->free_access ?? [])))) {
            return JsonResponse::forbidden('شما برای ثبت نام به این محصول دسترسی ندارید');
        }

        $enrollmentService = new EnrollmentService($product, UserService::user(), EnrollmentType::Product);
        $enrolled = $enrollmentService->save();

        if (!$enrolled) {
            return JsonResponse::badRequest('لطفا مجدد تلاش کنید');
        }

        $productPublishedChaptersCount = $product
            ->items()
            ->where('type', ProductItemType::Chapter)
            ->whereNotNull('published_at')
            ->count();

        if ($productPublishedChaptersCount == 1) {
            return JsonResponse::success('ثبت نام انجام شد', [
                'backUrl' => route('course.start', $product->slug)
            ]);
        }

        return JsonResponse::success('ثبت نام انجام شد', [
            'backUrl' => route('course.chapters', $product->slug)
        ]);
    }

    private function addProgressPercentToChapter($chapter, $enrollment)
    {
        $chapterItemsLog = collect();
        foreach ($chapter->items as $item) {
            $log = EnrollmentLog::where('user_id', UserService::userId())
                ->where('product_item_id', $item->id)
                ->where('enrollment_id', $enrollment->id)
                ->first();

            if (!is_null($log)) {
                $chapterItemsLog->push($log);
            }
        }
        $chapter->progress_percent = PercentageCalculation::part($chapterItemsLog->count())->whole($chapter->items->count())->calculate();

        return $chapter;
    }

    private function getLastVisitedItem(Enrollment $enrollment)
    {
        $lastVisitedItem = EnrollmentLog::query()
            ->where('enrollment_id', $enrollment->id)
            ->where('user_id', $enrollment->user_id)
            ->whereNull('progress_percent')
            ->orderByDesc('id')
            ->first();

        if ($lastVisitedItem) {
            return [
                'item_id' => $lastVisitedItem->product_item_id,
                'chapter_id' => ProductItem::find($lastVisitedItem->product_item_id)->parent_id,
            ];
        }

        $lastVisitedItem = ProductItem::query()
            ->where('product_id', $enrollment->entity->id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->first();

        return [
            'item_id' => $lastVisitedItem?->id,
            'chapter_id' => $lastVisitedItem?->parent_id,
        ];
    }
}
