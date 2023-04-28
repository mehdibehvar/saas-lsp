<?php

namespace App\Core\Location\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
    use HasFactory;
    protected $table = 'location_countries';
    protected $perPage = 20;
    protected $guarded = [];
}
