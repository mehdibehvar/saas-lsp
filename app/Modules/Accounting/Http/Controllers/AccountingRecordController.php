<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\General\Enums\EntityType;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Http\Filters\AccountingRecordFilter;
use App\Modules\Accounting\Validators\AccountingRecordValidator;
use Illuminate\Http\Request;

class AccountingRecordController
{
    public function list(Request $request)
    {
        $perPage = $request->get('p') ?? config('pagination.default_per_page');
        $users = User::getUsersForSelect();
        $codings = AccountingCoding::query()->select(['id', 'account_id', 'account_name'])->get()->toArray();
        $records = (new AccountingRecordFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->status($request->get('status'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return WebResponse::appView(
            'module.accounting.record.list',
            compact('records', 'users', 'codings')
        );
    }

    public function createOrUpdate(Request $request, AccountingRecord $accountingRecord)
    {
        $validator = AccountingRecordValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'coding_id', 'payment_id', 'parent_id', 'refunded_at',
                                     'from_id', 'to_id', 'entity_type', 'entity_id',
                                     'type', 'status', 'description', 'amount',
                                 ]);

        $accountingRecord->coding_id = $data['coding_id'];
        $accountingRecord->payment_id = $data['payment_id'] ?? null;
        $accountingRecord->parent_id = $data['parent_id'] ?? null;
        $accountingRecord->from_id = $data['from_id'] ?? null;
        $accountingRecord->to_id = $data['to_id'] ?? null;
        $accountingRecord->entity_type = $data['entity_type'] ? EntityType::find($data['entity_type'])->getNamespace() : null;
        $accountingRecord->entity_id = $data['entity_id'] ?? null;
        $accountingRecord->type = $data['type'];
        $accountingRecord->status = $data['status'];
        $accountingRecord->amount = $data['amount'];
        $accountingRecord->description = $data['description'] ?? null;
        $accountingRecord->refunded_at = $data['refunded_at'] ?? null;
        $accountingRecord->save();

        return JsonResponse::success('سند با موفقیت ذخیره شد.');
    }

    public function delete(AccountingRecord $accountingRecord)
    {
        $accountingRecord->delete();

        return JsonResponse::success('سند با موفقیت حذف شد.');
    }
}
