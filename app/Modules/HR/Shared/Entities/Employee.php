<?php

namespace App\Modules\HR\Shared\Entities;

use App\Core\Access\Entities\Role;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\HR\Shared\Database\factories\EmployeeFactory;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

/**
 * @method static Builder active()
 * @method static Builder notUser()
 */
class Employee extends BaseModel
{
    use HasFactory;

    public $table = 'hr_employees';

    protected $casts = [
        'infos'           => 'array',
        'contract_type'   => EmployeeContractType::class,
        'other_positions' => 'array',
        'status'          => EmployeeStatus::class,
    ];

    protected $guarded = [];

    public array $protectedFields = [
        'infos',
        'full_name',
        'salary',
        'description'
    ];

    public static function newFactory(): EmployeeFactory
    {
        return EmployeeFactory::new ();
    }

    public static function managers()
    {
        $rolesManagement = Role::query()
            ->where('name_en', 'like', "%manager%")
            ->pluck('id')
            ->toArray();

        $rolesManagement = json_encode($rolesManagement);
        $positionIds     = Position::query()
            ->whereNotNull('roles')
            ->whereRaw("JSON_OVERLAPS(roles, '{$rolesManagement}')")
            ->pluck('id');

        return self::active()
            ->where(function (Builder $query) use ($positionIds) {
                $positionIdsJson = json_encode($positionIds);
                $query->whereIn('position_id', $positionIds)
                    ->orWhereRaw("JSON_OVERLAPS(other_positions, '{$positionIdsJson}')");
            })
            ->get();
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
            ->where(function (Builder $query) use ($positionIds) {
                $jsonPositionIds = json_encode(array_map(fn ($id) => (string) $id, $positionIds));
                $query->whereIn('position_id', $positionIds)
                    ->orWhereRaw("JSON_OVERLAPS(other_positions, '{$jsonPositionIds}')");
            })
            ->first();
    }

    public function scopeActive(Builder $query)
    {
        return $query
            ->whereIn('status', [EmployeeStatus::Hired, EmployeeStatus::Test])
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
        $positionId        = $this->position_id;
        $otherPositionsIds = $this->other_positions ?? [];
        $allPositions      = array_merge([$positionId], $otherPositionsIds);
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
