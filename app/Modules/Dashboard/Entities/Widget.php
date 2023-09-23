<?php

namespace App\Modules\Dashboard\Entities;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Modules\Dashboard\Database\factories\WidgetFactory;
use App\Modules\Dashboard\Traits\HasUserAccess;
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
 *
 * @property-read Collection|Dashboard[] $dashboards
 */
class Widget extends Model
{
    use HasFactory, SoftDeletes, HasUserAccess;

    protected static array $activeModules = [];

    protected $table = 'lsp_widgets';

    protected $guarded = ['id'];

    protected $casts = [
        'allowed_roles' => 'array',
        'allowed_users' => 'array',
        'required_modules' => 'array',
        'payload' => 'array',
        'is_active' => 'boolean',
    ];

    public static function newFactory()
    {
        return WidgetFactory::new();
    }

    public static function checkRequiredModules(Collection $widgets): Collection
    {
        if (empty(self::$activeModules)) {
            self::$activeModules = Platform::query()
                ->where('type', '=', PlatformType::Module->value)
                ->where('is_active', '=', true)
                ->select('slug')->pluck('slug')->toArray();
        }
        $activeModules = self::$activeModules;

        return $widgets->filter(function (self $widget) use ($activeModules) {
            $requiredModules = $widget->required_modules;
            if (!$requiredModules || count($requiredModules) <= 0) {
                return true;
            }
            $requiredModulesActive = true;
            foreach ($requiredModules as $requiredModule) {
                $moduleActive = false;
                foreach (explode('|', $requiredModule) as $module) {
                    $moduleActive = in_array($module, $activeModules) || $moduleActive;
                }
                $requiredModulesActive = $moduleActive && $requiredModulesActive;
            }

            return $requiredModulesActive;
        });
    }

    public function dashboards(): BelongsToMany
    {
        return $this->belongsToMany(
            Dashboard::class, 'lsp_dashboard_widgets',
            'widget_id', 'dashboard_id'
        );
    }
}
