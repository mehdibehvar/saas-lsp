<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Http\Filters\DocumentFilter;
use App\Modules\Accounting\Listeners\RegisterAccountingDocumentAfterSalesFlowCompleted;
use App\Modules\Accounting\Validators\DocumentValidator;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DocumentController
{
    public function list(Request $request)
    {
        $documents = (new DocumentFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::view(
            'modules.accounting.document.list',
            compact('documents')
        );
    }

    public function getForSelect(Request $request)
    {
        $currentDocumentId = $request->get('currentDocument');
        $data = AccountingDocument::query()
            ->when($currentDocumentId, function (Builder $query) use ($currentDocumentId) {
                $query->where('id', '!=', $currentDocumentId);
            })
            ->select(['doc_id', 'id', 'description1'])
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'))
            ->toArray();

        return JsonResponse::success('', compact('data'));
    }

    public function add()
    {
        return WebResponse::view('modules.accounting.document.form');
    }

    public function edit(AccountingDocument $accountingDocument)
    {
        $accountingDocument->load('records', 'records.account', 'records.account.parent', 'records.entity');

        return WebResponse::view(
            'modules.accounting.document.form',
            compact('accountingDocument')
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
        $accountingDocument->parent_id = $data['parent_id'] ?? null;
        $accountingDocument->payment_id = $data['payment_id'] ?? null;
        $accountingDocument->user_id = $data['user_id'] ?? null;
        $accountingDocument->description1 = $data['description1'] ?? null;
        $accountingDocument->description2 = $data['description2'] ?? null;
        $accountingDocument->is_temporary = $data['is_temporary'];
        $accountingDocument->paid_at = ! empty($data['paid_at']) ? $data['paid_at'] : null;
        $accountingDocument->save();

        $accountingDocument->records()->forceDelete();
        $records = [];
        foreach ($data['records'] as $record) {
            if (!isset($record['account_id'])) {
                continue;
            }
            unset($record['related_entity']);
            unset($record['related_id']);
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

    public function getRelatedEntities(Request $request)
    {
        /* @var AccountingAccount $account */
        $account = AccountingAccount::query()->find($request->get('account'));
        if (!$account) {
            return JsonResponse::error('حساب انتخاب شده نامعتبر است.');
        }

        $closure = $account->account_related_entity?->getRelatedEntities();
        $data = $closure ? $closure($request->get('s')) : [];
        $table = $account->account_related_entity?->toTableName();

        return JsonResponse::success('', compact('data', 'table'));
    }

    public function manualRegistration(Payment $payment)
    {
        $event = new \stdClass();
        $event->cart = $payment->cart;
        $event->user = $payment->cart->user;

        try {
            (new RegisterAccountingDocumentAfterSalesFlowCompleted())->handle($event);
        } catch (Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15));

            return JsonResponse::unprocessableEntity('مشکلی رخ داده است');
        }

        return JsonResponse::success('سند پرداخت با موفقیت ثبت شد.');
    }
}
