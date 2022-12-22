<?php

namespace Modules\BPM\Entities\Workflow;

use App\Utilities\Lang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Modules\BPM\Database\Factories\WorkflowStateFactory;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;

/**
 * @property-read int $id
 * @property-read int $process_id
 * @property-read string $name_en
 * @property-read string $name_fa
 * @property-read string $color
 * @property-read string $icon
 * @property-read string $css_classes
 * @property-read int position_status
 * @property-read int $timeout
 * @property-read Carbon created_at
 * @property-read Carbon updated_at
 * @property-read Actions actions
 * */
class WorkflowState extends Model
{
    use HasFactory;

    public $table = 'bpm_workflow_states';
    protected $guarded = [];

    protected $casts = [
        'position_status' => WorkflowStatePositionStatusType::class,
    ];

    protected static function newFactory()
    {
        return WorkflowStateFactory::new();
    }

    /*Functions*/
    public function start(): void
    {
        $this->attributes['position_status'] = WorkflowStatePositionStatusType::START;
    }

    public function middle(): void
    {
        $this->attributes['position_status'] = WorkflowStatePositionStatusType::MIDDLE;
    }

    public function finalFailed(): void
    {
        $this->attributes['position_status'] = WorkflowStatePositionStatusType::FINAL_FAILED;
    }

    public function finalSuccess(): void
    {
        $this->attributes['position_status'] = WorkflowStatePositionStatusType::FINAL_SUCCESS;
    }

    public function final(): void
    {
        $this->attributes['position_status'] = WorkflowStatePositionStatusType::FINAL_CLOSED;
    }

    public function addAction(array $newAction): self
    {
        $actions = json_decode($this->attributes['actions'] ?? '', true) ?? [];

        $actions += $newAction;

        $this->attributes['actions'] = json_encode($actions);

        return $this;
    }

    /*Accessors*/
    public function getActionsAttribute(): array
    {
        $actionsAsArray = json_decode($this->attributes['actions'] ?? '', true) ?? [];

        $actions = [];
        foreach ($actionsAsArray as $action) {
            $actions[] = new Actions($action);
        }

        return $actions;
    }

    public function getActionsCountAttribute(): int
    {
        return count($this->getActionsAttribute());
    }

    public function getActionsCountInPersianAttribute(): string
    {
        return Lang::toPersian($this->getActionsCountAttribute());
    }
}
