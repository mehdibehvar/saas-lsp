<?php

namespace App\Core\Bank\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bank extends Model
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
