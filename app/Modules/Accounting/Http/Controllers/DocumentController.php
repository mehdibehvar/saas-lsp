<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Http\Filters\DocumentFilter;
use App\Modules\Accounting\Validators\DocumentValidator;
use Illuminate\Http\Request;

class DocumentController
{
    public function list(Request $request)
    {
        $perPage = $request->get('p') ?? config('pagination.default_per_page');
        $users = User::getForSelect();
        $documents = (new DocumentFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return WebResponse::appView(
            'module.accounting.document.list',
            compact('documents', 'users')
        );
    }

    public function add(Request $request)
    {
        $documents = AccountingDocument::getForSelect();
        $accounts = AccountingAccount::getForSelect();

        return WebResponse::appView(
            'module.accounting.document.form',
            compact('documents', 'accounts')
        );
    }

    public function edit(AccountingDocument $accountingDocument)
    {
        $documents = AccountingDocument::getForSelect();
        $accounts = AccountingAccount::getForSelect();

        return WebResponse::appView(
            'module.accounting.document.form',
            compact('accountingDocument', 'documents', 'accounts')
        );
    }

    public function createOrUpdate(Request $request, AccountingDocument $accountingDocument)
    {
        $validator = DocumentValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'doc_id', 'type', 'parent_id', 'payment_id', 'user_id',
                                     'entity_type', 'entity_id', 'description1', 'description2',
                                     'is_temporary', 'paid_at', 'records',
                                 ]);

        $accountingDocument->created_by = UserService::userId();
        $accountingDocument->doc_id = $data['doc_id'];
        $accountingDocument->type = $data['type'] ?? null;
        $accountingDocument->parent_id = ! empty($data['parent_id']) ? $data['parent_id'] : null;
        $accountingDocument->payment_id = $data['payment_id'] ?? null;
        $accountingDocument->user_id = $data['user_id'] ?? null;
        $accountingDocument->entity_type = $data['entity_type'] ?? null;
        $accountingDocument->entity_id = $data['entity_id'] ?? null;
        $accountingDocument->description1 = $data['description1'] ?? null;
        $accountingDocument->description2 = $data['description2'] ?? null;
        $accountingDocument->is_temporary = isset($data['is_temporary']);
        $accountingDocument->paid_at = $data['paid_at'];
        $accountingDocument->save();

        $accountingDocument->records()->delete();
        $records = [];
        foreach ($data['records'] as $record) {
            if (! $record['account_id']) {
                continue;
            }
            $record['document_id'] = $accountingDocument->id;
            $records[] = $record;
        }
        AccountingRecord::query()->insert($records);

        $accountingDocument->sum_amount = $accountingDocument->balanceAmount();
        $accountingDocument->save();

        return JsonResponse::success(
            'سند با موفقیت ذخیره شد.',
            ['backUrl' => route('accounting.document.edit', $accountingDocument->id)]
        );
    }

    public function delete(AccountingDocument $accountingDocument)
    {
        $accountingDocument->delete();

        return JsonResponse::success('سند با موفقیت حذف شد.');
    }
}
