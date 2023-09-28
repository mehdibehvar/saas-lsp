<?php

namespace App\Core\BPMS\Entities;

use App\Core\AutoAction\Traits\HasAutoAction;
use App\Core\BPMS\Database\Factories\WorkflowStateFactory;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\Notification\Traits\HasNotificationMessage;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 *
 * @property int $workflow_id
 * @property int $max_duration in seconds
 * @property string $name_en
 * @property string $name_fa
 * @property string $docs
 * @property int $order
 *
 * @property StatePosition $position
 * @property array $payload
 * @property array $allowed_owners
 * @property array $failure_reasons
 * @property boolean $is_active
 * @property bool $has_success_probability
 *
 * @property-read Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read  Workflow $workflow
 * @property-read Collection|Task[] $tasks
 */
class WorkflowState extends Model
{
    use EntityHasMetadataTrait, HasFactory, SoftDeletes,
        HasNotificationMessage, HasAutoAction;

    protected $table = 'bpms_workflow_states';

    protected $guarded = ['id'];

    protected $casts = [
        'position' => StatePosition::class,
        'payload' => 'array',
        'allowed_owners' => 'array',
        'failure_reasons' => 'array',
        'has_success_probability' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function newFactory()
    {
        return WorkflowStateFactory::new();
    }

    public function nextOrder()
    {
        $lastOrder = self::query()->where('workflow_id', '=', $this->workflow_id)
            ->orderByDesc('order')->first()?->order;

        return $lastOrder ? ++$lastOrder : 1;
    }

    public function getAllowedOwners(?Collection $positions = null)
    {
        if ($positions) {
            return $positions->whereIn('name_en', $this->allowed_owners);
        }

        if (isset($this->relations['allowedOwners']) && $this->relations['allowedOwners']) {
            return $this->relations['allowedOwners'];
        }

        $this->relations['allowedOwners'] = Position::query()
            ->whereIn('name_en', $this->allowed_owners)
            ->get(['name_fa', 'name_en']);

        return $this->relations['allowedOwners'];
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Workflow state', 'مراحل فرایند');
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'state_id');
    }
}
