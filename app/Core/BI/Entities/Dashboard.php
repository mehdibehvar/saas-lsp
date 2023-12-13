<?php

namespace App\Core\BI\Entities;

use App\Core\BI\Database\factories\DashboardFactory;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property-read integer $id
 * @property string $slug
 * @property string $name_en
 * @property string $name_fa
 * @property int $order
 * @property boolean $is_active
 * @property boolean $show_in_menu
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
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'bi_dashboards';

    protected $casts = [
        'allowed_users' => 'array',
        'allowed_roles' => 'array',
        'is_active' => 'boolean',
        'show_in_menu' => 'boolean',
    ];

    public static function newFactory()
    {
        return DashboardFactory::new();
    }

    public static function loadAllowedRoles(array $entities): void
    {
        $rolesNames = array_merge(...array_column($entities, 'allowed_roles'));
        $roles = Position::query()->whereIn('name_en', $rolesNames)->get(['name_en', 'name_fa']);
        /** @var self $entity */
        foreach ($entities as $entity) {
            $entity->setRelation('allowedRoles', $roles->whereIn('name_en', $entity->allowed_roles));
        }
    }

    public static function loadAllowedUsers(array $entities): void
    {
        $userIds = array_merge(...array_column($entities, 'allowed_users'));
        $users = User::query()->whereIn('id', $userIds)->get(['id', 'email', 'display_name']);
        /** @var self $entity */
        foreach ($entities as $entity) {
            $entity->setRelation('allowedUsers', $users->whereIn('id', $entity->allowed_users));
        }
    }

    public function allowedRoles()
    {
        if (isset($this->relations['allowedRoles']) && $this->relations['allowedRoles']) {
            return $this->relations['allowedRoles'];
        }

        $this->relations['allowedRoles'] = Position::query()
            ->whereIn('name_en', $this->allowed_roles)
            ->get(['name_fa', 'name_en']);

        return $this->relations['allowedRoles'];
    }

    public function allowedUsers()
    {
        if (isset($this->relations['allowedUsers']) && $this->relations['allowedUsers']) {
            return $this->relations['allowedUsers'];
        }

        $this->relations['allowedUsers'] = User::query()
            ->whereIn('id', $this->allowed_users)
            ->get(['id', 'email', 'display_name']);

        return $this->relations['allowedUsers'];
    }

    public function widgets(): BelongsToMany
    {
        return $this->belongsToMany(
            Widget::class, 'bi_dashboard_widgets',
            'dashboard_id', 'widget_id'
        )->withPivot('order');
    }

    public function scopeUserHaveAccess(Builder $query, User $user): Builder
    {
        $userPosition = $user->position?->name_en;
        $userId = $user->id;

        return $query
            ->where(function (Builder $query) use ($userPosition, $userId) {
                $query
                    ->whereNull('allowed_roles')
                    ->orWhereJsonLength('allowed_roles', '=', 0)
                    ->orWhereJsonContains('allowed_roles', $userPosition)
                    ->orWhereJsonContains('allowed_users', "$userId");
            });
    }
}
