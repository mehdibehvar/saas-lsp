<?php

namespace App\Modules\Dashboard\Entities;

use App\Modules\Dashboard\Database\factories\WidgetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read integer $id
 *
 * @property string $slug
 * @property string $title
 *
 * @property array $allowed_roles
 * @property array $allowed_users
 * @property array $required_modules
 *
 * @property integer $order
 * @property boolean $is_active
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 */
class Widget extends Model
{
    use HasFactory;

    protected $table = 'dashboard_widgets';

    protected $guarded = ['id'];

    protected $casts = [
        'allowed_roles' => 'array',
        'allowed_users' => 'array',
        'required_modules' => 'array',
        'is_active' => 'boolean',
    ];

    public static function newFactory()
    {
        return WidgetFactory::new();
    }
}
