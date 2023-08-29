<?php

namespace App\Core\User\Jobs;

use App\Core\Access\Events\UserPositionUpdated;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CompleteImportUsers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Position $userPosition;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly array $users, string $position = 'user')
    {
        $this->userPosition = Position::query()->where('name_en', $position)->first();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->users as $user) {
            $user = User::query()
                ->where('email', $user['email'])
                ->orWhere('mobile', $user['mobile'])
                ->first();
            $user->code = $user->generateCode();
            $user->save();
            $this->addPositionToUser($user, $this->userPosition->id);
        }
    }

    private function addPositionToUser(User $user, string $positionId)
    {
        Employee::create([
            'user_id' => $user->id,
            'full_name' => $user->real_name,
            'salary' => 0,
            'contract_type' => 'full_time',
            'status' => 'hired',
            'position_id' => $positionId
        ]);

        UserPositionUpdated::dispatch($user->id, Position::find($positionId)->roles);
    }
}
