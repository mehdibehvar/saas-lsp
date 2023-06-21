<?php

namespace App\Core\Bank\Validators\API\V1;

use App\Core\Bank\Enums\BankAccountIban;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateBankAccountValidator extends EntityValidator
{
    public function rules(): array
    {
        $validBankAccountIban = collect(BankAccountIban::cases())->pluck('value')->toArray();
        return [
            'bank_id' => 'required|exists:bank_banks,id',
            'owner_name'=> 'required',
            'card_number' => 'required|numeric|digits:16',
            'sheba_number' => 'required|numeric|digits:24',
            'account_number' => 'nullable|numeric',
            'iban' => ['required', Rule::in($validBankAccountIban)],
        ];
    }
}
