<?php

namespace App\Modules\HR\Shared\Entities;

use App\Core\General\Utilities\Lang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Team extends Model
{
    public $table = 'hr_teams';

    protected $guarded = [];

    public function manager(): HasOne
    {
        return $this->hasOne(Employee::class, 'id', 'manager_id');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'team_id', 'id');
    }

    public function getEmployeesCountInPersianAttribute(): string
    {
        return Lang::toPersian($this->employees()->count());
    }
}
