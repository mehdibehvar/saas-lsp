<?php

namespace App\Core\Bank\Validators;

use App\Core\Bank\Enums\BankAccountIban;
use App\Core\Bank\Enums\BankAccountStatus;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateOrUpdateBankAccountValidator extends EntityValidator
{
    public function rules(): array
    {
        $validBankAccountIban = collect(BankAccountIban::cases())->pluck('value')->toArray();
        $validBankAccountStatus = collect(BankAccountStatus::cases())->pluck('value')->toArray();
        return [
            'owner_name' => 'required',
            'user_id' => 'required|exists:users,id',
            'bank_id' => 'nullable|exists:bank_banks,id',
            'card_number' => 'required|numeric|digits:16',
            'sheba_number' => 'required|numeric|digits:24',
            'account_number' => 'nullable|numeric',
            'iban' => ['required', Rule::in($validBankAccountIban)],
            'status' => ['required', Rule::in($validBankAccountStatus)],
        ];
    }
}
