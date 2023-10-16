<?php

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentFilter;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentLogFilter;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Http\Request;
use function PHPUnit\Framework\at;

class EnrollmentRichCollector extends RichCollector
{
    public function find(Request $request, array $data)
    {
        $enrollmentFilter = new EnrollmentFilter();
        $enrollments = $enrollmentFilter
            ->with((isset($data['with']) ? (array)$data['with'] : []))
            ->cloneQuery()
            ->whereNull('refunded_at')
            ->find($data['id']);

        $this->data['find'] = $enrollments?->toArray() ?? [];
    }

    public function logs(Request $request, array $data)
    {
        if (is_numeric($data['enrollment_id'])) {
            $enrollment = Enrollment::find($data['enrollment_id']);
        } else {
            $enrollment = $data['enrollment_id'];
        }

        $enrollmentLogFilter = new EnrollmentLogFilter();
        $enrollmentLogs = $enrollmentLogFilter
            ->with(['productItem'])
            ->user(UserService::userId())
            ->enrollment($enrollment->id)
            ->productItem(($data['product_item_id'] ?? null))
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

        $this->data['logs'] = $data;
    }

    public function latestLog(Request $request, array $data)
    {
        if (is_numeric($data['enrollment_id'])) {
            $enrollment = Enrollment::find($data['enrollment_id']);
        } else {
            $enrollment = $data['enrollment_id'];
        }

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

            $this->data['latest_log'] = [
                'chapter' => $latestLog->productItem->id,
                'item' => $nextItemOfChapter,
            ];

            return;
        }

        $productItemChapter = ProductItem::query()
            ->where('id', $latestLog->productItem->parent_id)
            ->first();

        $this->data['latest_log'] = [
            'chapter' => $productItemChapter,
            'item' => $latestLog->productItem,
        ];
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

    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return null;
    }
}
