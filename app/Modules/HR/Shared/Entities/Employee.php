<?php

namespace App\Modules\HR\Shared\Entities;

use App\Core\Access\Entities\Role;
use App\Core\Access\Events\UserPositionUpdated;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Modules\HR\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\HR\Shared\Database\factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Employee extends Model
{
    use HasFactory;

    public $table = 'hr_employees';

    protected $casts = [
        'infos' => 'array',
        'contract_type' => EmployeeContractType::class,
        'other_positions' => 'array',
        'status' => EmployeeStatus::class,
    ];

    protected $guarded = [];

    public static function newFactory(): EmployeeFactory
    {
        return EmployeeFactory::new();
    }

    public static function managers()
    {
        $roles = Role::where('name_en', 'like', "%manager%")->pluck('id')->toArray();

        $positions = Position::whereNotNull('roles')->get();
        $managerPositions = [];

        foreach ($positions as $position) {
            if (in_array($position->roles[0], $roles)) {
                $managerPositions[] = $position->id;
            }
        }

        return self::whereIn('position_id', $managerPositions)->get();
    }

    public static function findByUserId(int $id): ?Employee
    {
        return self::query()
            ->where('user_id', $id)
            ->first();
    }

    public static function findByUserAndPosition(int $userId, array $positionIds): ?Employee
    {
        return Employee::query()
            ->where('user_id', $userId)
            ->where(function ($query) use ($positionIds) {
                $query->whereIn('position_id', $positionIds)
                    ->orWhere(function ($query) use ($positionIds) {
                        foreach ($positionIds as $id) {
//                            $query->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(other_positions, "$[0]")) = ?', [$id]);
                            $query->orWhereJsonContains('other_positions', "$id");
                        }
                    });
            })->first();
    }

    public function userEmployed(User $user, Position $position, array $otherPositions = []): self
    {
        $userEmployee = self::query()
            ->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'full_name' => $user->real_name,
                    'salary' => 0,
                    'contract_type' => 'full_time',
                    'status' => 'hired',
                    'position_id' => $position->id,
                    'other_positions' => $otherPositions
                ]
            );
        $mainPositionsRoles = $position->roles ?? [];
        $otherPositions = Position::query()
            ->whereIn('id', $otherPositions)
            ->select('roles')
            ->pluck('roles')
            ->toArray();

        UserPositionUpdated::dispatch($user->id, array_merge($mainPositionsRoles, ...$otherPositions));

        return $userEmployee;
    }

    public function scopeActive(Builder $query)
    {
        return $query->where('status', '=', EmployeeStatus::Hired->value)
            ->where(function (Builder $query) {
                $query->whereNull('ends_at')
                    ->orWhereDate('ends_at', '>', now());
            });
    }

    public function scopeNotUser(Builder $query)
    {
        return $query->whereHas('position', function (Builder $query) {
            $query->where('name_en', '!=', 'user');
        });
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function supervisor(): HasOne
    {
        return $this->HasOne(Employee::class, 'id', 'supervisor_employee_id');
    }

    public function allPositions(): \Illuminate\Database\Eloquent\Collection
    {
        $positionId = $this->position_id;
        $otherPositionsIds = $this->other_positions ?? [];
        $allPositions = array_merge([$positionId], $otherPositionsIds);
        return Position::query()->findMany($allPositions);
    }

    public function otherPositions(?Collection $positions = null): Collection
    {
        if (is_null($positions)) {
            return Position::query()
                ->whereIn('id', $this->other_positions)
                ->get();
        }

        return $positions->whereIn('id', $this->other_positions);
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getSalaryInPersianAttribute(): string
    {
        return Lang::toPersianPrice($this->attributes['salary']);
    }

    public function getMobileAttribute(): string
    {
        return isset($this->getInfos()['mobile']) ? $this->getInfos()['mobile'] : '';
    }

    public function getMobileInPersianAttribute(): string
    {
        return Lang::toPersian($this->getMobileAttribute());
    }

    public function getGenderAttribute(): string
    {
        return $this->getInfos()['gender'] ?? '';
    }

    public function getAddressAttribute(): string
    {
        return $this->getInfos()['address'] ?? '';
    }

    private function getInfos(): array
    {
        return json_decode($this->attributes['infos'] ?? '', true) ?? [];
    }
}
