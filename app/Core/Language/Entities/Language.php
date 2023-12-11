<?php

namespace App\Core\Language\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Core\Language\Enums\Status;

/**
 * @property-read int $id
 * @property string $name
 * @property string $icon
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 */
class Language extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'status' => Status::class,
    ];
}
