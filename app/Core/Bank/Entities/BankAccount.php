<?php

namespace App\Core\Bank\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BankAccount extends Model
{
    use HasFactory;

    protected $table = 'bank_accounts';
    protected $perPage = 20;
    protected $guarded = [];

    public function accounts()
    {
        return $this->hasMany(BankAccount::class);
    }
}
