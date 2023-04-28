<?php

namespace App\Core\Bank\Http\Controllers\API\V1;

use App\Core\Bank\Http\Filters\BankAccountFilter;
use App\Core\Bank\Http\Resources\API\V1\BankAccountResource;
use App\Core\Bank\Validators\API\V1\CreateBankAccountValidator;
use App\Core\Bank\Validators\API\V1\UpdateBankAccountValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BankAccountController extends Controller
{
    public function list(Request $request)
    {
        Auth::loginUsingId(5);
        $addresses = (new BankAccountFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->byUserId(auth()->id())
            ->with(['bank','country'])
            ->latest()
            ->paginate();

        return BankAccountResource::collection($addresses);
    }

    public function create(Request $request)
    {
        $storeBankAccountValidator = CreateBankAccountValidator::validateOrFail($request->all());
        auth()->user()->bankAccounts()->create($storeBankAccountValidator->validated());
        return JsonResponse::success('حساب بانکی با موفقیت ذخیره شد.');
    }

    public function edit($id)
    {
        $bankAccount = auth()->user()->bankAccounts()->findOrFail($id);
        return BankAccountResource::make($bankAccount);
    }

    public function update(Request $request, $id)
    {
        $bankAccount = auth()->user()->bankAccounts()->findOrFail($id);
        $updateBankAccountValidators = UpdateBankAccountValidator::validateOrFail($request->all());
        $bankAccount->update($updateBankAccountValidators->validated());
        return JsonResponse::success('حساب بانکی با موفقیت ویرایش شد.');

    }

    public function delete($id)
    {
        $address = auth()->user()->bankAccounts()->findOrFail($id);
        $address->delete();
        return JsonResponse::success('حساب بانکی با موفقیت حذف شد.');
    }
}
