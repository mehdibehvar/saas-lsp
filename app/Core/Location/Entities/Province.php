<?php

namespace App\Core\Location\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Province extends Model
{
    use HasFactory;

    protected $table = 'location_provinces';
    protected $perPage = 20;
    protected $guarded = [];
}
