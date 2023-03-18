<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Http\Filters\AccountingRecordFilter;
use App\Modules\Accounting\Validators\AccountingRecordValidator;
use Illuminate\Http\Request;

class AccountingRecordController
{
    public function list(Request $request)
    {
        $perPage = $request->get('p') ?? config('pagination.default_per_page');
        $accountingRecords = (new AccountingRecordFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return WebResponse::appView(
            'module.accounting.accountingRecords.list',
            compact('accountingRecords')
        );
    }

    public function createOrUpdate(Request $request, AccountingRecord $accountingRecord)
    {
        $validator = AccountingRecordValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'from_id', 'to_id', 'entity_type', 'entity_id',
                                     'coding_id', 'payment_id', 'parent_id',
                                     'type', 'status', 'description',
                                 ]);

        $accountingRecord->coding_id = $data['coding_id'];
        $accountingRecord->payment_id = $data['payment_id'];
        $accountingRecord->parent_id = $data['parent_id'] ?? null;
        $accountingRecord->from_id = $data['from_id'] ?? null;
        $accountingRecord->to_id = $data['to_id'] ?? null;
        $accountingRecord->entity_type = $data['entity_type'] ?? null;
        $accountingRecord->entity_id = $data['entity_id'] ?? null;
        $accountingRecord->type = $data['type'];
        $accountingRecord->status = $data['status'];
        $accountingRecord->description = $data['description'] ?? null;
        $accountingRecord->save();

        return JsonResponse::success('رکورد با موفقیت ذخیره شد.');
    }

    public function delete(AccountingRecord $accountingRecord)
    {
        $accountingRecord->delete();

        return JsonResponse::success('رکورد با موفقیت حذف شد.');
    }
}
