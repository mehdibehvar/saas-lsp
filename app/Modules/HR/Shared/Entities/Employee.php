<?php

namespace App\Modules\HR\Shared\Entities;

use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Modules\HR\Shared\DTOs\EmployeeContractType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    public $table = 'hr_employees';

    protected $casts = [
        'infos' => 'array',
        'contract_type' => EmployeeContractType::class,
    ];

    protected $guarded = [];

    public function position(): HasOne
    {
        return $this->hasOne(Position::class);
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getSalaryInPersianAttribute(): string
    {
        return Lang::toPersianPrice($this->attributes['created_at']);
    }

    public function getMobileInPersianAttribute(): string
    {
        return isset($this->getInfos()['mobile']) ? Lang::toPersian($this->getInfos()['mobile']) : '';
    }

    private function getInfos(): array
    {
        return json_decode($this->attributes['infos']) ?? [];
    }
}
