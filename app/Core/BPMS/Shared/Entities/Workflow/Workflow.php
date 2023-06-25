<?php

namespace App\Core\BPMS\Shared\Entities\Workflow;

use App\Core\General\Utilities\Lang;
use BPM\Shared\Entities\Workflow\AllowedRoles;
use BPM\Shared\Entities\Workflow\Properties;
use BPM\Shared\Entities\Workflow\WorkflowState;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use BPM\Shared\Database\Factories\WorkflowFactory;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read int $id
 * @property-read string $name_en
 * @property-read string $name_fa
 * @property-read Properties[] $properties
 * @property-read AllowedRoles[] $allowed_roles
 * @property-read array $allowed_initiators
 * @property-read array $var
 * @property-read array $reports
 * @property-read int $created_by
 * @property-read \Illuminate\Support\Carbon $timeout
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 * */
class Workflow extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;

    public $table = 'bpm_workflows';
    protected $guarded = [];

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Workflow', 'فرایند');
	}

    protected static function newFactory()
    {
        return WorkflowFactory::new();
    }

    public static function findByName(string $nameEn, string $nameFa = null): ?self
    {
        return self::where('name_en', $nameEn)
            ->orWhere('name_fa', $nameFa)
            ->first();
    }

    /*Relations*/
    public function states(): HasMany
    {
        return $this->hasMany(WorkflowState::class);
    }

    public static function sale()
    {
        return self::find(1);
    }

    /*Functions*/
    public function addVar(array $data)
    {
        $vars = json_decode($this->attributes['vars'] ?? '', true) ?? [];

        $vars[$data['name_en']] = $data;

        $this->attributes['vars'] = json_encode($vars);

        return $this;
    }

    public function addReport(array $data): self
    {
        $reports = $this->reports;

        $reports[] = $data;

        $this->attributes['reports'] = json_encode($reports);

        return $this;
    }

    public function addFailureReason(string $failureReason, int $order = null)
    {
        $failureReasons = $this->getFailureReasonAttribute();

        if (empty($failureReason)) {

            $failureReasons[] = [
                'id' => 1,
                'value' => $failureReason,
                'order' => 1,
            ];

            $this->attributes['failure_reason'] = json_encode($failureReasons);

            return;
        }

        $latestFailureReason = $failureReasons[array_key_last($failureReasons)];

        $failureReasons[] = [
            'id' => $latestFailureReason['id'],
            'value' => $failureReason,
            'order' => is_null($order) ? $latestFailureReason['order'] + 1 : $order,
        ];

        $this->attributes['failure_reason'] = json_encode($failureReasons);
    }

    /*Accessors*/
    public function getPropertiesAttribute(): ?Properties
    {
        $propertiesAsArray = json_decode($this->attributes['properties'] ?? '', true);

        return new Properties($propertiesAsArray);
    }

    public function getIsSaleAttribute(): bool
    {
        return json_decode($this->attributes['properties'] ?? '', true)['is_sale'] ?? false;
    }

    public function getVarsAttribute(): array
    {
        return json_decode($this->attributes['vars'] ?? '', true) ?? [];
    }

    public function getVarsCountInPersianAttribute()
    {
        return Lang::toPersian(count($this->getVarsAttribute()));
    }

    public function getAllowedInitiatorsAttribute()
    {
        return json_decode($this->attributes['allowed_initiators'] ?? '', true) ?? [];
    }

    public function getAllowedRolesAttribute()
    {
        return json_decode($this->attributes['allowed_roles'] ?? '', true) ?? [];
    }

    public function getTimeoutInHourAttribute()
    {
        return ceil($this->attributes['timeout'] / 3600);
    }

    public function getStatesActionsCountInPersianAttribute(): string
    {
        $states = $this->states()->get();
        $allStatesActionsCount = 0;
        foreach ($states as $state) {
            $allStatesActionsCount += count($state->actions);
        }

        return Lang::toPersian($allStatesActionsCount);
    }

    public function getReportsAttribute(): array
    {
        return json_decode($this->attributes['reports'] ?? '', true) ?? [];
    }

    public function getReportsCountAttribute(): int
    {
        return count($this->getReportsAttribute());
    }

    public function getReportsCountInPersianAttribute(): string
    {
        return Lang::toPersian($this->getReportsCountAttribute());
    }

    public function getFailureReasonAttribute(): array
    {
        return json_decode($this->attributes['failure_reason'] ?? '', true) ?? [];
    }

}
