<?php

namespace App\Core\Filter\Entities;

use App\Core\Bank\Entities\BankAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FilterValue extends Model
{
    use HasFactory;

    protected $table = 'core_filter_values';
    protected $perPage = 20;
    protected $guarded = [];

    public function filter()
    {
        return $this->belongsTo(Filter::class);
    }
}
