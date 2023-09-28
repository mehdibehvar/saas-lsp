<?php

namespace App\Core\General\Utilities;

trait DatesInFa
{
    public function getCreatedAtFaAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getUpdatedAtFaAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['updated_at']);
    }

    public function getDeletedAtFaAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['deleted_at']);
    }
}
