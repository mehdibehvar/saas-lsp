<?php

namespace App\Modules\HR\Shared\Entities;

use App\Core\General\Utilities\Lang;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    public $table = 'hr_positions';

    protected $casts = [
        'team_ids' => 'array',
        'meta' => 'array',
        'roles' => 'array',
    ];

    protected $guarded = [];


    public function getWorkHoursAttribute(): string
    {
        return isset($this->getMeta()['work_hours']) ? $this->getMeta()['work_hours'] : '';
    }

    public function getWorkHoursInPersianAttribute(): string
    {
        return Lang::toPersian($this->getWorkHoursAttribute());
    }

    public function getMaxSalaryAttribute(): string
    {
        return isset($this->getMeta()['min_salary']) ? $this->getMeta()['min_salary'] : '';
    }

    public function getMinSalaryAttribute(): string
    {
        return isset($this->getMeta()['min_salary']) ? $this->getMeta()['min_salary'] : '';
    }

    public function getMinSalaryInPersianAttribute(): string
    {
        return Lang::toPersianPrice($this->getMaxSalaryAttribute());
    }

    public function getMaxSalaryInPersianAttribute(): string
    {
        return Lang::toPersianPrice($this->getMaxSalaryAttribute());
    }

    private function getMeta(): array
    {
        if (is_array($this->meta)) {
            return $this->meta;
        }
        return json_decode($this->meta ?? '', true) ?? [];
    }
}
