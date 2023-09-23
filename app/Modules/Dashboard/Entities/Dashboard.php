<?php

namespace App\Modules\Dashboard\Entities;

use App\Modules\Dashboard\Traits\HasUserAccess;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read integer $id
 * @property string $slug
 * @property string $name_en
 * @property string $name_fa
 * @property int $order
 * @property boolean $is_active
 * @property array $allowed_roles
 * @property array $allowed_users
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read Collection|Widget[] $widgets
*/
class Dashboard extends Model
{
    use HasFactory, HasUserAccess;

    protected $guarded = ['id'];

    protected $table = 'lsp_dashboards';

    protected $casts = [
        'allowed_users' => 'array',
        'allowed_roles' => 'array',
        'is_active' => 'boolean',
    ];

    public static function newFactory()
    {
        return DashboardFactory::new();
    }

    public function widgets(): BelongsToMany
    {
        return $this->belongsToMany(
            Widget::class, 'lsp_dashboard_widgets',
            'dashboard_id', 'widget_id'
        );
    }
}
