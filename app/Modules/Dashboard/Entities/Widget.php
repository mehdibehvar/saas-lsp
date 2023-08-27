<?php

namespace App\Modules\Dashboard\Entities;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Entities\User;
use App\Modules\Dashboard\Database\factories\WidgetFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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

    protected static array $activeModules = [];

    protected $table = 'dashboard_widgets';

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

    public function scopeUserHaveAccess(Builder $query, User $user)
    {
        $userPosition = $user->position?->name_en;
        $userId = $user->id;

        return $query
            ->where(function (Builder $query) use ($userPosition, $userId) {
                $query->whereNull('allowed_roles')
                    ->orWhereJsonLength('allowed_roles', '=', 0)
                    ->orWhereJsonContains('allowed_roles', $userPosition)
                    ->orWhereJsonContains('allowed_users', $userId);
            });
    }
}
