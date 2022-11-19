<?php

namespace Modules\BPM\Entities;

use App\Utilities\DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Modules\BPM\DTOs\NewTaskDTO;
use Modules\BPM\DTOs\UserInfo;
use Modules\BPM\Entities\Workflow\Actions;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Enums\SuccessProbability;
use Modules\BPM\Enums\TaskPriority;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\BPM\Listeners\ActionDispatcher;
use Modules\Product\Entities\Product;
use Modules\User\Entities\User;
use SebastianBergmann\CodeCoverage\Report\Xml\Source;

/**
 * @property-read   int id
 * @property-read   int creator_id
 * @property   int owner_id
 * @property   Workflow $workflow
 * @property   int|null product_id
 * @property   TaskPriority priority
 * @property-read   int|null user_id
 * @property   int|null full_name
 * @property   string mobile
 * @property-read   int income
 * @property   int cart_id
 * @property   string|null email
 * @property        int|null satisfaction_rate
 * @property        Carbon last_action_date
 * @property        Carbon next_action_date
 * @property        string description
 * @property        WorkflowState workflow_state_id
 * @property        int workflow_final_status
 * @property-read   Carbon created_at
 * @property-read   Carbon updated_at
 * @property-read   Carbon paid_at
 * @property        Carbon seconds_to_win
 * @property        int count_actions_to_win
 * @property        int enrollment_id
 *
 * relations
 * @property-read  SubTask[] actions
 * @property-read  User creator
 * @property-read  User owner
 * @property-read  Product|null product
 * @property-read  User|null user
 */
class Task extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
    }

    protected $guarded = [];
    protected $dates = ['last_action_date', 'next_action_date', 'paid_at'];
    public $table = 'bpm_tasks';
    protected $casts = [
        'source' => Source::class,
        'priority' => TaskPriority::class,
        'failure_reason' => FailureReason::class,
        'success_probability' => SuccessProbability::class,
        'workflow_final_status' => WorkflowStatePositionStatusType::class,
    ];

    public static function new(NewTaskDTO $newTaskDTO): self
    {
        $newTask = new self;
        $newTask->workflow_id = $newTaskDTO->getWorkflow()->id;
        $newTask->source = $newTaskDTO->getSource();
        $newTask->owner_id = $newTaskDTO->getSource();
        $newTask->creator_id = $newTaskDTO->getCreatorId();
        $newTask->product_id = $newTaskDTO->getProductId();
        $newTask->user_id = $newTaskDTO->getUser()->id;
        $newTask->email = $newTaskDTO->getUser()->email;
        $newTask->mobile = $newTaskDTO->getUser()->mobile;
        $newTask->full_name = $newTaskDTO->getUser()->real_name;
        if (!is_null($newTaskDTO->getWorkflowState())) {
            $newTask->workflow_state_id = $newTaskDTO->getWorkflowState()->id;
        }

        return $newTask;
    }

    /*Functions*/
    public static function alreadyExists($product_id, User $user, Workflow $workflow = null)
    {
        if (is_null($workflow))
            $workflow = Workflow::find(1);

        $task = self::where('workflow_id', $workflow->id)
            ->where('product_id', $product_id)
            ->where(function ($query) use ($user) {
                $query->orWhere('user_id', $user->id);
                $query->orWhere('mobile', $user->mobile);
                $query->orWhere('email', $user->email);
            })->first();
        return ($task instanceof Task) ? $task : false;
    }

    public static function findOldTask(Task $task, string $mobile, string $email): self|null
    {
        if ($task->mobile == $mobile || $task->email == $email) {
            return null;
        }

        return self::where('id', '!=', $task->id)
            ->where('product_id', $task->product_id)
            ->where(function ($query) use ($mobile, $email) {
                $query->orWhere('mobile', $mobile);
                $query->orWhere('email', $email);
            })->first();
    }

    public function close(?FailureReason $failure_reason = null)
    {
        $this->workflow_state_id = $this->workflow->states()
            ->where('position_status', WorkflowStatePositionStatusType::FINAL_FAILED)
            ->first()->id;
        $this->workflow_final_status = WorkflowStatePositionStatusType::FINAL_FAILED;

        $this->failure_reason = $failure_reason;
        $this->next_action_date = null;
    }

    public function fail(?FailureReason $failure_reason = null)
    {
        $workflowState = $this->workflow->states()
            ->where('position_status', WorkflowStatePositionStatusType::FINAL_FAILED)
            ->orWhere('position_status', WorkflowStatePositionStatusType::FINAL_CLOSED)
            ->first();
        $this->workflow_state_id = $workflowState->id;
//        $this->workflow_final_status = PositionStatusType::FINAL_FAILED();
        $this->workflow_final_status = $workflowState->position_status;
        $this->failure_reason = $failure_reason;
        $this->next_action_date = null;

        ActionDispatcher::run($this);
    }

    public function succeed()
    {
        $this->workflow_state_id = $this->workflow->states()
            ->where('position_status', WorkflowStatePositionStatusType::FINAL_SUCCESS)
            ->first()->id;
        $this->workflow_final_status = WorkflowStatePositionStatusType::FINAL_SUCCESS;
    }

    public function changeStateTo(WorkflowState $workflowState)
    {
        if (!in_array($workflowState->id, $this->workflow->states()->pluck('id')->toArray())) {
            throw new \InvalidArgumentException('Invalid workflow state');
        }
        if (in_array($workflowState->position_status, [WorkflowStatePositionStatusType::FINAL_SUCCESS, WorkflowStatePositionStatusType::FINAL_FAILED, WorkflowStatePositionStatusType::FINAL_CLOSED])) {
            $this->workflow_final_status = $workflowState->id;
        }
        $this->workflow_state_id = $workflowState->id;
    }

    public function setNextActionDate($daysFromNow = 0)
    {
        if ($daysFromNow = 0) {
            $this->next_action_date = Carbon::parse(date("Y-m-d $rand_hour:$rand_min:00"))->addDays(1);
        }

        $rand_hour = rand(10, 17);
        $rand_min = rand(10, 59);
        $this->next_action_date = Carbon::parse(date("Y-m-d $rand_hour:$rand_min:00"))->addDays(1);
        $fa_date = DateTime::toPersianDate($enrollment->created_at, '%d %B، H:i');
    }

    public function won($enrollment)
    {
        if ($this->workflow->id != 1)
            return;
        $this->enrollment_id = $enrollment->id;
        $this->cart_id = $enrollment->cart_id;
        $this->user_id = $enrollment->user_id;
        $this->income = $enrollment->current_paid;
        $this->seconds_to_win = Carbon::now()->diffInSeconds($this->created_at);
        $this->count_actions_to_win = count($this->actions);
        $this->paid_at = $enrollment->created_at;
        $this->workflow_state_id = $this->workflow->states()->where('position_status', WorkflowStatePositionStatusType::FINAL_SUCCESS)->first()->id;
        $this->workflow_final_status = WorkflowStatePositionStatusType::FINAL_SUCCESS;
    }

    public static function recommendProperNextActionDate($daysDelay = 0)
    {
        $h = Carbon::now()->hour;    // 0...24
        if ($h < 10) {
            $date = Carbon::parse(date("Y-m-d " . (rand(10, 17)) . ":00:00"))->addDays($daysDelay);
        } else if ($h < 16) {
            $date = Carbon::now()->addMinute(rand(30, 120))->addDays($daysDelay);    // in next 2 hours
        } else {
            $addedDays = ($daysDelay <= 1) ? 1 : $daysDelay;
            $date = Carbon::parse(date("Y-m-d 10:00:00"))->addMinutes(($addedDays) * 24 * 60 + rand(0, 60 * 7)); // tomorrow working days
        }
        if ($date->dayOfWeek == Carbon::FRIDAY)
            $date->addDay();
        return $date;
    }

    # return user with minimum number of open tasks in next 12h
    public static function recommendProperOwnerId($owner_ids = [], $hours = 12)
    {
        if (empty($owner_ids)) {
            $callers = User::findByRole('call_center');
        } else {
            $callers = User::whereIn('ID', $owner_ids)->get();
        }

        $caller_ids = [];
        foreach ($callers as $caller)
            $caller_ids[] = $caller->ID;
        shuffle($caller_ids);
        $taskCounts = [];
        $minValue = 999999;
        $minUser = null;
        $workflowStates = Workflow::find(1)->states();
        foreach ($caller_ids as $caller_id) {
            // TODO:: which status ???
            $taskCounts[$caller_id] = Task::where('owner_id', $caller_id)
                ->whereIn('workflow_state_id', [
                    $workflowStates->where('position_status', WorkflowStatePositionStatusType::START)->first(),
                    $workflowStates->where('position_status',
                        $workflowStates->where('position_status', WorkflowStatePositionStatusType::MIDDLE)->first()->position_status
                    )->first(),
                ])
                ->where('next_action_date', '<', Carbon::now()->addHours($hours))->count();

            if ($taskCounts[$caller_id] < $minValue) {
                $minValue = $taskCounts[$caller_id];
                $minUser = $caller_id;
            }
        }
        return $minUser;
    }

    public function setUserIdIfExists()
    {
        if ($this->user_id)
            return $this->user_id;

        $this->user_id = UserInfo::findUserId($this->email, $this->mobile);
        $this->save();
        return $this->user_id;
    }

    public function assignUserId(int $userId)
    {
        $this->user_id = $userId;
        $this->save();
    }

    public function addVar(string $name, string $value)
    {
        $vars = json_decode($this->attributes['vars'] ?? '', true) ?? [];
        $vars += ['name' => $name, 'value' => $value];
        $this->attributes['vars'] = json_encode($vars);
        return $this;
    }

    /*Accessors*/
    public function getVarsAttribute()
    {
        return json_decode($this->attributes['vars'] ?? '', true) ?? [];
    }

    /*Relations*/
    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function workflowState(): HasOne
    {
        return $this->hasOne(WorkflowState::class, 'id', 'workflow_state_id');
    }

    public function assign(User $owner): self
    {
        $this->owner()->associate($owner);
        return $this;
    }

    public function actions(): HasMany
    {
        return $this->hasMany(SubTask::class, 'crm_task_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }
}
