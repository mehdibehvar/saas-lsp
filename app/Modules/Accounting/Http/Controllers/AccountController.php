<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Enums\AccountType;
use App\Modules\Accounting\Validators\AccountImportValidator;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Modules\Accounting\Http\Filters\AccountFilter;
use App\Modules\Accounting\Validators\AccountValidator;
use Illuminate\Support\Facades\Storage;

class AccountController
{
    public function list(Request $request)
    {
        $accounts = (new AccountFilter)
            ->with(['children', 'children.children', 'children.children.children', 'children.children.children.children'])
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->bedOrBes($request->get('bedOrBes'))
            ->orderBy('code', 'asc')
            ->get();
        $accountCodes = AccountingAccount::query()
            ->select('parent_code', 'code')->get();

        return WebResponse::view(
            'modules.accounting.account.list',
            compact('accounts', 'accountCodes')
        );
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $data = AccountingAccount::query()
            ->with(['parent:title,code,parent_code'])
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->where(function (Builder $query) use ($searchKey) {
                    $query->where('code', 'LIKE', "%$searchKey%")
                        ->orWhere('title', 'LIKE', "%$searchKey%");
                });
            })
            ->where(function (Builder $query) {
                $query->where('type', '=', AccountType::Tafsili)
                    ->orWhere(function (Builder $query) {
                        $query->where('type', '=', AccountType::Moein)
                            ->doesntHave('children');
                    });
            })
            ->select(['title', 'code', 'parent_code', 'account_related_entity'])
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'))
            ->toArray();

        return JsonResponse::success('', compact('data'));
    }

    public function createOrUpdate(Request $request, AccountingAccount $accountingAccount)
    {
        $validator = AccountValidator::validateOrFail($request->all());
        $data = $validator->only([
            'title', 'code', 'editable', 'description',
            'type', 'side', 'parent_code', 'account_related_entity',
        ]);

        $accountingAccount->code = $data['code'];
        $accountingAccount->parent_code = $data['parent_code'];
        $accountingAccount->created_by = UserService::userId();
        $accountingAccount->title = $data['title'];
        $accountingAccount->type = $data['type'];
        $accountingAccount->description = $data['description'] ?? null;
        $accountingAccount->account_related_entity = $data['account_related_entity'] ?? null;
        $accountingAccount->editable = isset($data['editable']);
        $accountingAccount->side = $data['side'] ?? null;
        $accountingAccount->save();

        return JsonResponse::success('سند با موفقیت ذخیره شد.');
    }

    public function delete(AccountingAccount $accountingAccount)
    {
        $accountingAccount->delete();

        return JsonResponse::success('نود با موفقیت حذف شد.');
    }

    public function export()
    {
        $accounts = AccountingAccount::all()->toJson();
        Storage::disk('local')->put('accounts.json', $accounts);
        $file = Storage::disk('local')->path('accounts.json');

        return WebResponse::download($file)->deleteFileAfterSend();
    }

    public function import(Request $request)
    {
        AccountImportValidator::validateOrFail($request->all());

        try {
            $accounts = json_decode($request->file('json-file')->getContent(), true);
        } catch (Exception $e) {
            return WebResponse::redirectFailed('accounting.account.list', 'فایل ارسالی معتبر نمی باشد.');
        }

        AccountingAccount::query()->forceDelete();
        AccountingAccount::query()->insert($accounts);

        return WebResponse::redirectSuccess('accounting.account.list', 'اطلاعات با موفقیت ثبت شد.');
    }
}
