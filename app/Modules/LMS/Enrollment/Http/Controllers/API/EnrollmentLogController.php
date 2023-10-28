<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Ip;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentLogFilter;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Http\Request;

class EnrollmentLogController extends Controller
{
    private UserProductService $userProductService;
    public function __construct()
    {
        $this->userProductService = new UserProductService();
    }

    public function logs(Request $request, Enrollment $enrollment)
    {
        $productItemLockService = new ProductItemLockService();

        $latestEnrollmentLog = EnrollmentLog::query()
            ->with(['productItem'])
            ->where('enrollment_id', $enrollment->id)
            ->where('user_id', UserService::userId())
            ->orderByDesc('updated_at')
            ->first();

        $items = ProductItem::query()
            ->with(['log'])
            ->where('product_id', $enrollment->entity->id)
            ->whereNotIn('type', [ProductItemType::Heading, ProductItemType::Chapter])
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get()
            ->keyBy('id');
//            ->toArray();

        $items->each(function ($item) use ($enrollment, $productItemLockService) {
            $item->locked = $productItemLockService->isLock($enrollment, $item);
        });

        $data = [
            'enrollment_id' => $enrollment->id,
            'logs' => $items->toArray(),
            'progress_percent' => $enrollment->progress_percent,
            'continue_course' => $latestEnrollmentLog?->product_item_id ?? $items?->first()?->id
        ];
        return JsonResponse::success('', $data);
    }

    public function getItemLog(Request $request, Enrollment $enrollment, $itemId)
    {
        if (!$request->has('user_id') or is_null($request->has('user_id'))) {
            return JsonResponse::unprocessableEntity('user_id اجباری است');
        }
        $productItem = ProductItem::find($itemId);
        if (is_null($productItem)) {
            return JsonResponse::unprocessableEntity('آیتم پیدا نشد');
        }
        $log = EnrollmentLog::with(['productItem'])->where([
            'enrollment_id' => $enrollment->id,
            'product_item_id' => $productItem->id,
            'user_id' => $request->get('user_id'),
        ])->first();

        return JsonResponse::success('', $log->toArray());
    }

    public function getChapterLog(Request $request, Enrollment $enrollment, $chapterId)
    {
        if (!$request->has('user_id') or is_null($request->has('user_id'))) {
            return JsonResponse::unprocessableEntity('user_id اجباری است');
        }
        $productItem = ProductItem::find($chapterId);

        if (is_null($productItem)) {
            return JsonResponse::unprocessableEntity('سرفصل پیدا نشد');
        }
        $user = User::find($request->get('user_id'));
        if (
            ! $this->userProductService->getEnrollment($productItem->product, $user)
            && !$this->userProductService->getEnrollment($productItem, $user)
        ) {
            return JsonResponse::unprocessableEntity('کاربر این دوره را ندارد');
        }

        if ($productItem->type != ProductItemType::Chapter) {
            return JsonResponse::unprocessableEntity('آیتم ارسال شده سرفصل نمیباشد');
        }

        $childrenIds = ProductItem::query()->where('parent_id', $productItem->id)->pluck('id')->toArray();

        $logs = EnrollmentLog::with(['productItem'])
            ->where([
                'enrollment_id' => $enrollment->id,
                'user_id' => $request->get('user_id'),
            ])
            ->whereIn('product_item_id', $childrenIds)
            ->get()
            ->keyBy('product_item_id');

        return JsonResponse::success('', $logs->toArray());
    }

    public function signal(Request $request, Enrollment $enrollment, $productItemId)
    {
        if (!in_array($request->get('signal'), ['visited', 'completed', 'played'])) {
            return JsonResponse::unprocessableEntity('سینگال نادرست می باشد');
        }
        $productItem = ProductItem::find($productItemId);

        try {
            if (!$this->userProductService->getEnrollment($productItem, UserService::user())) {
                if (!$this->userProductService->getEnrollment($enrollment->entity, UserService::user())) {
                    throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
                }
            }

            $enrollmentLogService = new EnrollmentLogService();

            $enrolmentLogDto = new EnrollmentLogDTO(
                $productItem->product,
                $productItem,
                UserService::user(),
                $request->ip(),
                EnrollmentLogType::tryFrom($request->get('signal'))
            );

            $enrollmentLogService->log($enrolmentLogDto);
        } catch (\Exception $exception) {
            return JsonResponse::badRequest($exception->getMessage());
        }

        return JsonResponse::success('انجام شد');
    }

    public function latestLog(Request $request, Enrollment $enrollment)
    {
        $latestLog = EnrollmentLog::query()
            ->with(['productItem'])
            ->where('enrollment_id', $enrollment->id)
            ->where('user_id', UserService::userId())
            ->orderByDesc('updated_at')
            ->first();

        $logsCount = EnrollmentLog::query()
            ->where('enrollment_id', $enrollment->id)
            ->whereHas('productItem',
                fn($query) => $query->whereNotIn('type', [ProductItemType::Heading, ProductItemType::Chapter])
                    ->whereNotNull('published_at')
            )
            ->whereNotNull('completed_at')
            ->count();

        if (!$latestLog) {
            // get first item and first chapter and send response
            /* @var Product $product */
            $product = $enrollment->entity;

            /* @var ProductItem $productItem */
            $productItem = $product->items()
                ->whereNotIn('type', [ProductItemType::Heading, ProductItemType::Chapter])
                ->whereNotNull('published_at')
                ->orderBy('order')
                ->first();

            $productItemChapter = ProductItem::query()
                ->where('type', '=', ProductItemType::Chapter)
                ->where('id', '=', $productItem->parent_id)
                ->whereNotNull('published_at')
                ->orderBy('order')
                ->first();

            return JsonResponse::success('', [
                'chapter' => $productItemChapter,
                'item' => $productItem,
                'logs_count' => $logsCount,
            ]);
        }

        if ($latestLog->productItem->type == ProductItemType::Chapter) {
            $nextItemOfChapter = ProductItem::query()
                ->where('parent_id', $latestLog->productItem->id)
                ->where('product_id', $latestLog->productItem->product_id)
                ->whereNotNull('published_at')
                ->orderBy('order')
                ->first();

            return JsonResponse::success('', [
                'chapter' => $latestLog->productItem->id,
                'item' => $nextItemOfChapter,
                'logs_count' => $logsCount,
            ]);
        }

        $productItemChapter = ProductItem::query()
            ->where('id', $latestLog->productItem->parent_id)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->first();

        return JsonResponse::success('', [
            'chapter' => $productItemChapter,
            'item' => $latestLog->productItem,
            'logs_count' => $logsCount,
        ]);
    }

    public function addNotExistedProductItemLog(Enrollment $enrollment, $enrollmentLogs): array
    {
        $productItems = ProductItem::query()->where('product_id', $enrollment->entity->id)->pluck('id')->toArray();

        $notExistedProductItemLogs = array_diff($productItems, $enrollmentLogs->keys()->toArray());

        foreach ($notExistedProductItemLogs as $log) {
            $enrollmentLogs[$log] = [
                'product_item' => ProductItem::find($log),
            ];
        }

        return $enrollmentLogs->sortKeys()->toArray();
    }

    private function getTheNextKeyValue(&$logs)
    {
        reset($logs);

        while (key($logs) !== 5 && next($logs)) {
        }

        next($logs);
        return key($logs);
    }
}
