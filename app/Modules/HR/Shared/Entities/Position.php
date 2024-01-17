<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\HR\Shared\Entities;

use App\Core\General\Utilities\Lang;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\HR\Shared\Database\factories\PositionFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends BaseModel
{
    use HasFactory;

    public $table = 'hr_positions';

    protected $casts = [
        'team_ids' => 'array',
        'meta'     => 'array',
        'roles'    => 'array',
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

    public function getWorkHoursAttribute(): string
    {
        return isset($this->getMeta()['work_hours']) ? $this->getMeta()['work_hours'] : '';
    }

    public function getWorkHoursInPersianAttribute(): string
    {
        return Lang::toPersian($this->getWorkHoursAttribute());
    }

    public function getMaxSalaryAttribute(): int
    {
        return isset($this->getMeta()['min_salary']) ? (int)$this->getMeta()['min_salary'] : 0;
    }

    public function getMinSalaryAttribute(): int
    {
        return isset($this->getMeta()['min_salary']) ? (int)$this->getMeta()['min_salary'] : 0;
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
        if (\is_array($this->meta)) {
            return $this->meta;
        }

        return json_decode($this->meta ?? '', true) ?? [];
    }
}
