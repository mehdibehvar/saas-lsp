<?php

namespace App\Core\BPMS\Shared\DTOs;

use App\Core\BPMS\Shared\Entities\Task;
use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use App\Core\BPMS\Shared\Enums\EntranceChannelType;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Core\BPMS\Shared\Enums\TaskPriority;
use App\Core\BPMS\Shared\Enums\WorkflowStatePositionStatusType;
use App\Core\BPMS\Shared\Exception\Business\TaskApplicationException;
use App\Core\BPMS\Shared\Http\Filters\TasksFilter;
use App\Modules\LMS\Product\Facades\ProductService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class MyTasksDTO
{
    private array $taskSources;
    private Task $wonTasksStatistics;
    private Collection $crmUsers;
    private ?Collection $courses;
    private Collection $workflows;
    private LengthAwarePaginator $tasks;
    private Collection $owners;

    public function __construct(private readonly TasksFilter $tasksFilter)
    {
        $this->gatherData();
    }

    public function tasks(): LengthAwarePaginator
    {
        return $this->tasks;
    }

    public function tasksCount(): string
    {
//        return Lang::toPersian(number_format($this->tasks->count()));
    return '۰';
    }

    public function wonTasks(): string
    {
//        return Lang::toPersian(number_format($this->wonTasksStatistics->total));
        return '۰';
    }

    public function wonTasksIncome(): string
    {
//        return Lang::toPersian(number_format($this->wonTasksStatistics->sumIncome));
        return '۰';

    }

    public function crmUsers(): Collection
    {
        return $this->crmUsers;
    }

    public function taskSources(): array
    {
        return $this->taskSources;
    }

    public function workflows(): Collection
    {
        return $this->workflows;
    }

    public function courses(): ?Collection
    {
        return $this->courses;
    }

    public function owners(): Collection
    {
        return $this->owners;
    }

    public function taskPriorities(): array
    {
        return TaskPriority::cases();
    }

    public function entranceChannels(): array
    {
        return EntranceChannelType::cases();
    }

    private function gatherData(): void
    {
        $clonedQuery = $this->tasksFilter->cloneQuery();

        $this->tasks = Task::paginate(20); // $tasksFilter->paginate(20);

/*        $saleWorkflow = Workflow::find(1);
        if(!$saleWorkflow){
            throw TaskApplicationException::createASaleWorkflow();
        }
        $this->wonTasksStatistics = $clonedQuery->selectRaw('count(*) total,sum(income) sumIncome')
            ->where('workflow_id', $saleWorkflow->id)
            ->where('workflow_state_id', $saleWorkflow->states()->where('position_status', WorkflowStatePositionStatusType::FINAL_SUCCESS)->first()->id)
            ->first();*/

        $this->crmUsers = User::getCrmUsers();

        $this->taskSources = Task::select('source')
            ->distinct()
            ->pluck('source')
            ->toArray();

        $this->owners = User::whereIn('id', Task::select('owner_id')->distinct()->pluck('owner_id')->toArray())->get();

        $this->courses = ProductService::courses();

        $this->workflows = Workflow::all();
    }
}
