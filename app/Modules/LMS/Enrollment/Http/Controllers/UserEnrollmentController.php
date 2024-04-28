<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Http\Resources\FreeProductForEmployeeResourceTransformer;
use App\Modules\LMS\Enrollment\Http\Resources\StartItemTransformerResourceCollection;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use App\Modules\LMS\QC\DTOs\ReviewDTO;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewStatus;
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
        if (! $employee) {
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
            ->with(['mainTeacherFaculty'])
            ->get();

        foreach ($freeProductsForCurrentUser as $product) {
            $product->main_teacher = $product->mainTeacherFaculty->first();
        }

        $freeProductsForCurrentUser = FreeProductForEmployeeResourceTransformer::collection($request, $freeProductsForCurrentUser);

        return WebResponse::view('modules.me.enrollment.list.index', compact('enrollments', 'freeProductsForCurrentUser'));
    }

    public function start(Request $request, Product $product)
    {
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        if (! $enrollment) {
            return redirect()->route('me.enrollment.list');
        }

        $chapterService = (new ProductItemNavigationService());
        $chapter = $chapterService->firstChapterOfProduct($product);
        $course = $chapterService->firstCourseOfChapter($chapter);

        return redirect()->route('course.item', [$product->slug, $chapter['id'], $course['id']]);
    }

    public function resume(Request $request, Product $product)
    {
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        if (! $enrollment) {
            return redirect()->route('me.enrollment.list');
        }

        $chapterService = (new ProductItemNavigationService());
        $course = $chapterService->resumeCourse($enrollment, UserService::user());

        if (! $course) {
            return redirect()->route('course.chapters', $product->slug);
        }

        return redirect()->route('course.item', [$product->slug, $course['parent_id'], $course['id']]);
    }

    public function chapters(Request $request, Product $product)
    {
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        if (! $enrollment) {
            return redirect()->route('me.enrollment.list');
        }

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
            'mainTeacherFaculty',
            'publishedItems' => fn ($query) => $query
                ->where('type', ProductItemType::Chapter)
                ->with('log')
                ->withCount(['publishedItems'])
                ->orderBy('order')
        ]);

        $product->main_teacher = $product->mainTeacherFaculty->first();
        $product->publishedChapters = $product->publishedItems;

        return WebResponse::view('modules.lms.product.chapters.index', compact('product'));
    }

    public function startChapter(Request $request, Product $product, $chapterId)
    {
        $chapter = ProductItem::query()->findOrFail($chapterId);

        $chapterService = (new ProductItemNavigationService());
        $item = $chapterService->firstCourseOfChapter($chapter);

        return redirect()->route('course.item', [$product->slug, $chapterId, $item?->id]);
    }

    public function startItem(Request $request, Product $product, $chapterId, $itemId)
    {
        $user = UserService::user();
        $enrollment = Enrollment::findByUserAndProduct($user->id, $product->id);

        if (! $enrollment) {
            abort(403, 'شما به این دوره دسترسی ندارید');
        }

        $chapter = ProductItem::query()
            ->whereNotNull('published_at')
            ->with([
                'publishedItems' => fn ($query) => $query
                    ->with([
                        'log' => fn ($query) => $query->whereNotNull('completed_at'),
                        'publishedItems'
                    ])
                    ->orderBy('order'),
                'log' => fn ($query) => $query->whereNotNull('progress_percent')
            ])
            ->findOrFail($chapterId);

        $productItemLockService = new ProductItemLockService($enrollment);

        $item = $chapter->publishedItems->where('id', $itemId)->first();
        if (is_null($item) || $productItemLockService->isLock($item)) {
            abort(403, 'شما به کل محتوای دوره دسترسی ندارید');
        }

        $eagerCount = ['reviews' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)];
        foreach (ReviewRate::cases() as $case) {
            $name = str($case->name)->snake()->value();
            $eagerCount["reviews as {$name}"] = fn ($query) => $query
                ->where('status', ReviewStatus::PublicReview)
                ->where('rate', $case);
        }

        $item->load([
            'attachments',
            'reviews' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)->orderByDesc('id'),
            'topics' => fn ($query) => $query->with(['lastReplier', 'resolver', 'creator'])->orderByDesc('id')
        ])->loadCount($eagerCount);

        $chapterService = (new ProductItemNavigationService($productItemLockService));
        $nextChapter = $chapterService->nextChapter($chapter, $user);
        $prevChapter = $chapterService->prevChapter($chapter, $user);
        $nextItem = $chapterService->nextCourse($item, $user);
        $prevItem = $chapterService->prevCourse($item, $user);

        $enrollmentLogDto = new EnrollmentLogDTO(
            $product,
            $item,
            $user,
            $request->ip(),
            EnrollmentLogType::Visited,
        );
        $this->enrollmentLogService->log($enrollmentLogDto);

        $startItemTransformer = new StartItemTransformerResourceCollection($request, $item, $chapter);
        $startItemTransformer
            ->setEnrollment($enrollment)
            ->setProduct($product)
            ->setUser($user)
            ->setNextChapter($nextChapter)
            ->setPrevChapter($prevChapter)
            ->setNextItem($nextItem)
            ->setPrevItem($prevItem);

        $startItemTransformer = $startItemTransformer->transform();

        return WebResponse::view('modules.lms.product.screen.index', compact('startItemTransformer'));
    }

    public function completeItem(Request $request, Product $product, $itemId)
    {
        $user = UserService::user();
        $enrollment = Enrollment::findByUserAndProduct($user->id, $product->id);

        if (! $enrollment) {
            return JsonResponse::forbidden('شما به این قسمت دسترسی ندارید',);
        }

        $productItem = ProductItem::query()->find($itemId);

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

        return JsonResponse::success('نظر شما با موفقیت ثبت شد');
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
        if (! $employee) {
            return JsonResponse::forbidden('شما کارمند سازمان نیستید');
        }

        $employeeAllPositions = $employee->allPositions()->pluck('name_en')->toArray();
        if (empty(array_intersect($employeeAllPositions, ($product->free_access ?? [])))) {
            return JsonResponse::forbidden('شما برای ثبت نام به این محصول دسترسی ندارید');
        }

        $enrollmentService = new EnrollmentService($product, UserService::user(), EnrollmentType::Product);
        $enrolled = $enrollmentService->save();

        if (! $enrolled) {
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
}
