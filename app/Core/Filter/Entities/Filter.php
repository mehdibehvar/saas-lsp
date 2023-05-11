<?php

namespace App\Core\Filter\Entities;

use App\Core\Bank\Entities\BankAccount;
use App\Core\Filter\Enums\FilterEntity;
use App\Core\Filter\Enums\FilterType;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Filter extends Model
{
    use HasFactory;

    protected $table = 'core_filters';
    protected $perPage = 20;
    protected $guarded = [];

    protected $casts = [
        'type' => FilterType::class,
        'entity' => FilterEntity::class,
    ];

    public function values()
    {
        return $this->hasMany(FilterValue::class);
    }

    public function categories()
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables');
    }
}
