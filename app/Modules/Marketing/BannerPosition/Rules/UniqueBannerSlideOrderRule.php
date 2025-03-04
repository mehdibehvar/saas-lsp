<?php

namespace App\Modules\Marketing\BannerPosition\Rules;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use Illuminate\Contracts\Validation\Rule;

class UniqueBannerSlideOrderRule implements Rule
{
    public function __construct(
        public $banner_position_id,
        public $slide_id = null
    ){}

    public function passes($attribute, $value): bool
    {
        $query = BannerPositionSlides::query()
            ->where([
                ['banner_position_id', $this->banner_position_id],
                ['sort_order', $value],
                ['is_active', 1]
            ]);

        if ($this->slide_id) $query->where('id', '!=', $this->slide_id);

        return !$query->exists();
    }

    public function message(): string
    {
        return 'یک اسلاید با این ترتیب نمایش برای این بنر پوزیشن قبلاً وجود دارد.';
    }
}
