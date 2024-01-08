<?php

namespace App\Core\Bank\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bank extends BaseModel
{
    use HasFactory;

    protected $table = 'bank_banks';
    protected $perPage = 20;
    protected $guarded = [];

    public function accounts(): HasMany
    {
        return $this->hasMany(BankAccount::class);
    }
}
