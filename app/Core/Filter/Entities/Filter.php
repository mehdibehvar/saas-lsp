<?php

namespace App\Core\Filter\Entities;

use App\Core\Bank\Entities\BankAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Filter extends Model
{
    use HasFactory;

    protected $table = 'bank_banks';
    protected $perPage = 20;
    protected $guarded = [];

    public function accounts()
    {
        return $this->hasMany(BankAccount::class);
    }
}
