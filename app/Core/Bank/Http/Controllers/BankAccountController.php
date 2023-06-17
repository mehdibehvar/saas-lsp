<?php

namespace App\Core\Bank\Http\Controllers;

use App\Core\Bank\Entities\BankAccount;
use App\Core\Bank\Enums\BankAccountIban;
use App\Core\Bank\Enums\BankAccountStatus;
use App\Core\Bank\Http\Filters\BankAccountFilter;
use App\Core\Bank\Http\Resources\API\V1\BankAccountResource;
use App\Core\Bank\Validators\API\V1\CreateBankAccountValidator;
use App\Core\Bank\Validators\API\V1\UpdateBankAccountValidator;
use App\Core\Bank\Validators\CreateOrUpdateBankAccountValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Location\Validators\CreateOrUpdateAddressValidator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BankAccountController extends Controller
{
    public function list(Request $request)
    {
        $accounts = (new BankAccountFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->with(['bank','country','user'])
            ->latest()
            ->paginate();
        $statuses = BankAccountStatus::persianList();
        $ibans = BankAccountIban::persianList();

        return WebResponse::view(
            'modules.core.bank.account.list',
            get_defined_vars()
        );
    }

    public function save(Request $request)
    {
        $storeBankAccountValidator = CreateOrUpdateBankAccountValidator::validateOrFail($request->all());
        if ($request->filled('bank_account_id')) {
            $account = BankAccount::find($request->get('bank_account_id'));
            $account->update($storeBankAccountValidator->validated());
        } else {
            BankAccount::create($storeBankAccountValidator->validated());
        }
        return JsonResponse::success('حساب های بانکی با موفقیت ذخیره شد.');
    }


    public function delete($id)
    {

        $account =  BankAccount::find($id);
        $account->delete();
        return JsonResponse::success('حساب بانکی با موفقیت حذف شد.');
    }
}
