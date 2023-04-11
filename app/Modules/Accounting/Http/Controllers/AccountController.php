<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Accounting\Entities\AccountingCoding;
use Illuminate\Http\Request;
use App\Modules\Accounting\Http\Filters\AccountFilter;
use App\Modules\Accounting\Validators\AccountValidator;

class AccountController
{
    public function list(Request $request)
    {
        $nodes = (new AccountFilter)->search($request->get('s'))
            ->type($request->get('type'))
            ->bedOrBes($request->get('bedOrBes'))
            ->orderBy('created_at', 'desc')
            ->get();

        return WebResponse::appView('module.accounting.node.list', compact('nodes'));
    }

    public function createOrUpdate(Request $request, AccountingAccount $accountingAccount)
    {
        $validator = AccountValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'title', 'code', 'editable',
                                     'type', 'side', 'parent_code',
                                 ]);

        $accountingAccount->code = $data['code'];
        $accountingAccount->parent_code = $data['parent_code'];
        $accountingAccount->created_by = UserService::userId();
        $accountingAccount->title = $data['title'];
        $accountingAccount->type = $data['type'];
        $accountingAccount->editable = isset($data['editable']);
        $accountingAccount->side = $data['side'] && ! empty($data['side']) ? $data['side'] : null;
        $accountingAccount->save();

        return JsonResponse::success('سند با موفقیت ذخیره شد.');
    }

    public function delete(AccountingAccount $accountingAccount)
    {
        $accountingAccount->delete();

        return JsonResponse::success('نود با موفقیت حذف شد.');
    }
}
