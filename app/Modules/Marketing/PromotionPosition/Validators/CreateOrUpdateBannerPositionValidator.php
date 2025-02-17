<?php

namespace App\Modules\Marketing\PromotionPosition\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Marketing\PromotionPosition\Enums\BannerPositionSlidesType;
use App\Modules\Marketing\PromotionPosition\Enums\BannerPositionContainer;
use Illuminate\Validation\Rule;

class CreateOrUpdateBannerPositionValidator extends EntityValidator
{
    public function rules(): array
    {
        $validContainers = collect(BannerPositionContainer::cases())->pluck('value')->toArray();
        $validBannerTypes = collect(BannerPositionSlidesType::cases())->pluck('value')->toArray();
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
