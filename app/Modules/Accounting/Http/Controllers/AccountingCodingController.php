<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Http\Filters\AccountingCodingFilter;
use App\Modules\Accounting\Validators\AccountingCodingValidator;
use Illuminate\Http\Request;

class AccountingCodingController
{
    public function list(Request $request)
    {
        $perPage = $request->get('p') ?? config('pagination.default_per_page');
        $codings = (new AccountingCodingFilter)
            ->search($request->get('s'))
            ->group($request->get('group'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return WebResponse::appView(
            'module.accounting.coding.list',
            compact('codings')
        );
    }

    public function createOrUpdate(Request $request, AccountingCoding $accountingCoding)
    {
        $validator = AccountingCodingValidator::validateOrFail($request->all());
        $data = $validator->only(['account_name', 'account_id', 'account_group']);

        $accountingCoding->creator_id = UserService::userId();
        $accountingCoding->account_id = $data['account_id'];
        $accountingCoding->account_group = $data['account_group'];
        $accountingCoding->account_name = $data['account_name'];
        $accountingCoding->save();

        return JsonResponse::success('کدینگ با موفقیت ذخیره شد.');
    }

    public function delete(AccountingCoding $accountingCoding)
    {
        $accountingCoding->delete();

        return JsonResponse::success('کدینگ با موفقیت حذف شد.');
    }
}
