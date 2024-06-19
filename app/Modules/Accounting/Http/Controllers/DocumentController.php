<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Http\Filters\DocumentFilter;
use App\Modules\Accounting\Listeners\RegisterAccountingDocument;
use App\Modules\Accounting\Validators\DocumentValidator;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController
{
    public function list(Request $request)
    {
        $documents = (new DocumentFilter())
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.accounting.document.list',
            compact('documents')
        );
    }

    public function getForSelect(Request $request)
    {
        $searchKey         = $request->get('s');
        $key               = $request->get('key', 'id');
        $value             = $request->get('value', 'description1');
        $currentDocumentId = $request->get('currentDocument');

        $data = AccountingDocument::query()
            ->when($searchKey, static function (Builder $query) use ($searchKey): void {
                $query->where('id', '=', $searchKey)
                    ->orWhere('doc_id', '=', $searchKey)
                    ->orWhereHas('user', static function (Builder $query) use ($searchKey): void {
                        $query->search($searchKey);
                    })
                ;
            })
            ->when($currentDocumentId, static function (Builder $query) use ($currentDocumentId): void {
                $query->where('id', '!=', $currentDocumentId);
            })
            ->select(["{$key} as key", "{$value} as value"])
            ->paginate($request->get('p', config('pagination.default_per_page')))
            ->toArray()
        ;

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
        $data      = $validator->only([
            'doc_id', 'type', 'parent_id', 'payment_id', 'user_id',
            'entity_type', 'entity_id', 'description1', 'description2',
            'is_temporary', 'paid_at', 'records',
        ]);

        $accountingDocument->created_by   = Auth::user()->id;
        $accountingDocument->doc_id       = $data['doc_id'];
        $accountingDocument->type         = $data['type']         ?? null;
        $accountingDocument->parent_id    = $data['parent_id']    ?? null;
        $accountingDocument->payment_id   = $data['payment_id']   ?? null;
        $accountingDocument->user_id      = $data['user_id']      ?? null;
        $accountingDocument->description1 = $data['description1'] ?? null;
        $accountingDocument->description2 = $data['description2'] ?? null;
        $accountingDocument->is_temporary = $data['is_temporary'];
        $accountingDocument->paid_at      = !empty($data['paid_at']) ? $data['paid_at'] : null;
        $accountingDocument->save();

        $accountingDocument->records()->forceDelete();
        $records = [];
        foreach ($data['records'] as $record) {
            if (!isset($record['account_id'])) {
                continue;
            }
            unset($record['related_entity'], $record['related_id']);

            $record['document_id'] = $accountingDocument->id;
            $records[]             = $record;
        }
        AccountingRecord::query()->insert($records);

        $accountingDocument->sum_amount = $accountingDocument->balance_amount;
        $accountingDocument->save();

        return JsonResponse::success(
            'سند با موفقیت ذخیره شد.',
            [
                'backUrl' => route('accounting.document.edit', $accountingDocument->id),
            ]
        );
    }

    public function delete(AccountingDocument $accountingDocument)
    {
        $accountingDocument->delete();

        return JsonResponse::success('سند با موفقیت حذف شد.');
    }

    public function getRelatedEntities(Request $request)
    {
        /** @var AccountingAccount $account */
        $account = AccountingAccount::query()->find($request->get('account'));
        if (!$account) {
            return JsonResponse::error('حساب انتخاب شده نامعتبر است.');
        }

        $closure = $account->account_related_entity?->getRelatedEntities();
        $data    = $closure ? $closure($request->get('s')) : [];
        $table   = $account->account_related_entity?->toTableName();

        return JsonResponse::success('', compact('data', 'table'));
    }

    public function manualRegistration(Payment $payment)
    {
        RegisterAccountingDocument::registerDocuments(
            $payment->cart->items()->with(['cart', 'entity', 'cart.payments', 'cart.payments.gateway'])->get(),
            $payment->cart->user
        );

        return JsonResponse::success('سند پرداخت با موفقیت ثبت شد.');
    }
}
