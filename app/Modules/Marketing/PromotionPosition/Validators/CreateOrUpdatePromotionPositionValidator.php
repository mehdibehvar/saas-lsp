<?php

namespace App\Modules\Marketing\PromotionPosition\Validators;

use App\Core\Bank\Enums\BankAccountIban;
use App\Core\Bank\Enums\BankAccountStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\General\Contracts\EntityValidator;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionBannerType;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionContainer;
use Illuminate\Validation\Rule;

class CreateOrUpdatePromotionPositionValidator extends EntityValidator
{
    public function rules(): array
    {
        $validContainers = collect(PromotionPositionContainer::cases())->pluck('value')->toArray();
        $validBannerTypes = collect(PromotionPositionBannerType::cases())->pluck('value')->toArray();
        return [
            'name_fa' => 'required|string|max:80',
            'name_en' => 'required|string|max:80',
            'slug' => 'required|string',
            'width' => 'required|integer',
            'height' => 'required|integer',
            'container' => ['required', Rule::in($validContainers)],
            'banner_type' => ['required', Rule::in($validBannerTypes)],
        ];
    }
}
