<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Ip;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentLogFilter;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Http\Request;

class EnrollmentLogController extends Controller
{
    public function logs2(Request $request, Enrollment $enrollment)
    {
        $latestEnrollmentLog = EnrollmentLog::query()
            ->with(['productItem'])
            ->where('enrollment_id', $enrollment->id)
            ->where('user_id', UserService::userId())
            ->orderByDesc('id')
            ->first();

        $items = ProductItem::query()
            ->with(['log'])
            ->where('product_id', $enrollment->entity->id)
            ->whereNotIn('type', [ProductItemType::Heading, ProductItemType::Chapter])
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get()
            ->keyBy('id')
            ->toArray();

        $data = [
            'enrollment_id' => $enrollment->id,
            'logs' => $items,
            'progress_percent' => $enrollment->progress_percent,
            'continue_course' => is_null($latestEnrollmentLog?->last_played_at)
                ? $latestEnrollmentLog?->product_item_id ?? 0
                : $this->getTheNextKeyValue($items),
        ];
        return JsonResponse::success('', $data);
    }

    public function logs(Request $request, Enrollment $enrollment)
    {
        $enrollmentLogFilter = new EnrollmentLogFilter();
        $enrollmentLogs = $enrollmentLogFilter
            ->with(['productItem'])
            ->user($request->user()->id)
            ->enrollment($enrollment->id)
            ->productItem($request->get('product_item_id'))
            ->get()
            ->keyBy('product_item_id');

        $latestEnrollmentLog = $enrollmentLogs->last();

        $logs = $this->addNotExistedProductItemLog($enrollment, $enrollmentLogs);

        $data = [
            'enrollment_id' => $enrollment->id,
            'logs' => $logs,
            'progress_percent' => $enrollment->progress_percent,
            'continue_course' => is_null($latestEnrollmentLog?->last_played_at)
                ? $latestEnrollmentLog?->product_item_id ?? 0
                : $this->getTheNextKeyValue($logs),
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

        if (!Enrollment::findByUserAndProduct((int)$request->get('user_id'), $productItem->product_id)) {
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

        try {
            if (!Enrollment::exists($request->user()->id, $enrollment->entity->id, 'lms_products')) {
                if (!Enrollment::exists($request->user()->id, $productItemId, 'lms_product_items')) {
                    throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
                }
                throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
            }

            EnrollmentLog::{$request->get('signal')}(
                ProductItem::find($productItemId),
                $enrollment,
                $request->user(),
                new Ip($request->ip())
            );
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
            ->orderByDesc('id')
            ->first();

        if ($latestLog->productItem->type == ProductItemType::Chapter) {
            $nextItemOfChapter = ProductItem::query()
                ->where('parent_id', $latestLog->productItem->id)
                ->orderBy('order')
                ->first();

            return JsonResponse::success('', [
                'chapter' => $latestLog->productItem->id,
                'item' => $nextItemOfChapter,
            ]);
        }

        $productItemChapter = ProductItem::query()
            ->where('id', $latestLog->productItem->parent_id)
            ->first();

        return JsonResponse::success('', [
            'chapter' => $productItemChapter,
            'item' => $latestLog->productItem,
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
