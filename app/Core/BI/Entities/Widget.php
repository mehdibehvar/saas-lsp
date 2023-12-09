<?php

namespace App\Core\BI\Entities;

use Illuminate\Support\Carbon;
use App\Core\BI\Database\factories\WidgetFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 *
 * @property string $slug
 * @property string $title
 *
 * @property array $required_modules
 *
 * @property integer $order
 * @property boolean $is_active
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * @property-read Collection|Dashboard[] $dashboards
 */
class Widget extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bi_widgets';

    protected $guarded = ['id'];

    protected $casts = [
        'required_modules' => 'array',
        'payload' => 'array',
        'is_active' => 'boolean',
    ];

    public static function newFactory()
    {
        return WidgetFactory::new();
    }

    public function dashboards(): BelongsToMany
    {
        return $this->belongsToMany(
            Dashboard::class, 'bi_dashboard_widgets',
            'widget_id', 'dashboard_id'
        )->withPivot('order');
    }
}
