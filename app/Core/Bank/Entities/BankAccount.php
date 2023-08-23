<?php

namespace App\Core\Bank\Entities;

use App\Core\Location\Entities\Country;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BankAccount extends Model
{
    use HasFactory;

    protected $table = 'bank_accounts';
    protected $perPage = 20;
    protected $guarded = [];

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSearch(Builder $query, ?string $searchKey = null)
    {
        return $query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where(function (Builder $query) use ($searchKey) {
                $query->where('card_number', 'LIKE', "%$searchKey%")
                    ->orWhere('sheba_number', 'LIKE', "%$searchKey%")
                    ->orWhere('account_number', 'LIKE', "%$searchKey%");
            });
        });
    }
}
