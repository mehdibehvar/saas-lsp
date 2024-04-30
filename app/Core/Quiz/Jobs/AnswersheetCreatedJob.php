<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Quiz\Jobs;

use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Services\AnswersheetService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AnswersheetCreatedJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(private readonly Answersheet $answersheet)
    {
    }

    public function handle(): void
    {
        if (! $this->answersheet->quiz->max_duration) {
            return;
        }

        if (
            ! Carbon::parse($this->answersheet->starts_at)->addSeconds($this->answersheet->quiz->max_duration)->isPast()
        ) {
            return;
        }

        if ($this->answersheet->status === AnswersheetStatus::Inprogress) {
            resolve(AnswersheetService::class)->updateOrCreate($this->answersheet->user, $this->answersheet->quiz_id, endsAt: now());
        }
        resolve(AnswersheetService::class)->update($this->answersheet);
    }
}
