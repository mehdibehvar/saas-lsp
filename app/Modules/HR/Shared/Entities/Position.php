<?php

namespace App\Modules\HR\Shared\Entities;

use App\Core\General\Utilities\Lang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\HR\Shared\Database\factories\PositionFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    use HasFactory;

    public $table = 'hr_positions';

    protected $casts = [
        'team_ids' => 'array',
        'meta' => 'array',
        'roles' => 'array',
    ];

    protected $guarded = [];

    public static function newFactory(): PositionFactory
    {
        return PositionFactory::new();
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public static function getForSelect()
    {
        return static::query()->pluck('name_fa', 'name_en')->toArray();
    }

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
