<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\General\Enums\EntityType;
use App\Core\User\Facades\UserService;
use App\Modules\Accounting\Entities\AccountingCodingNode;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Http\Filters\AccountingRecordFilter;
use App\Modules\Accounting\Validators\AccountingRecordValidator;
use Illuminate\Http\Request;
use App\Modules\Accounting\Http\Filters\AccountingCodingNodeFilter;
use App\Modules\Accounting\Validators\AccountingCodingNodeValidator;

class AccountingCodingNodeController
{
    public function list(Request $request)
    {
        $perPage = $request->get('p') ?? config('pagination.default_per_page');
        $nodes = (new AccountingCodingNodeFilter)->search($request->get('s'))
            ->type($request->get('type'))
            ->bedOrBes($request->get('bedOrBes'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return WebResponse::appView('module.accounting.node.list', compact('nodes'));
    }

    public function createOrUpdate(Request $request, AccountingCodingNode $accountingCodingNode)
    {
        $validator = AccountingCodingNodeValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'title', 'code', 'editable',
                                     'type', 'bed_or_bes',
                                 ]);

        $accountingCodingNode->created_by = UserService::userId();
        $accountingCodingNode->title = $data['title'];
        $accountingCodingNode->code = $data['code'];
        $accountingCodingNode->type = $data['type'];
        $accountingCodingNode->editable = isset($data['editable']);
        $accountingCodingNode->bed_or_bes = $data['bed_or_bes'] ?? null;
        $accountingCodingNode->save();

        return JsonResponse::success('سند با موفقیت ذخیره شد.');
    }

    public function delete(AccountingCodingNode $accountingCodingNode)
    {
        $accountingCodingNode->delete();

        return JsonResponse::success('نود با موفقیت حذف شد.');
    }
}
