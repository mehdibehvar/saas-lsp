<?php

namespace App\Core\BPMS\Services\TaskSeparator;

use App\Core\BPMS\Entities\Workflow;
use Illuminate\Database\Eloquent\Collection;

class TaskSeparator
{
    private Collection $separatedTasks;

    public function __construct(private Workflow $workflow, private Collection $tasks)
    {
        $this->separatedTasks = new Collection();
    }

    public function separate(): Collection
    {
        foreach ($this->workflow->states->sortBy('order') as $state) {
            if ($this->workflow->merge_finals_in_one_column && $state->position->isFinal()) {
                continue;
            }
            $tasks = $this->tasks->where('state_id', '=', $state->id);
            $isFinal = false;
            if ($state->position->isFinal()) {
                $isFinal = true;
                $tasks = $tasks->sortByDesc('last_followup_date');
            }
            $this->separatedTasks->push(
                (new SeparateItem($state->id, $state->name_fa, $tasks))
                    ->setIsFinal($isFinal)
            );
        }

        if ($this->workflow->merge_finals_in_one_column) {
            $tasks = $this->tasks->whereIn('state_id', $this->finalStatesId())
                ->sortByDesc('last_followup_date');

            $this->separatedTasks
                ->push(
                    (new SeparateItem($this->mergedFinalStatesId(), $this->mergedFinalStatesTitle(), $tasks))
                        ->setIsMerged(true)
                        ->setIsFinal(true)
                );
        }

        return $this->separatedTasks;
    }

    private function finalStates(): Collection
    {
        return $this->workflow->states
            ->filter(function ($item) {
                return $item->position->isFinal();
            });
    }

    private function finalStatesId(): array
    {
        return $this->finalStates()
            ->pluck('id')
            ->toArray();
    }

    private function mergedFinalStatesId(): string
    {
        return implode('', $this->finalStatesId());
    }

    private function mergedFinalStatesTitle(): string
    {
        $titles = $this->finalStates()
            ->pluck('name_fa')
            ->toArray();

        return implode(' / ', $titles);
    }
}
