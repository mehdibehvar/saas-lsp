<?php

declare(strict_types = 1);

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

namespace App\Core\Quiz\Observers;

use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Jobs\CorrectAnswersheetJob;

class AnswersheetObserver
{
    public function created(Answersheet $answersheet): void
    {
        $quiz = $answersheet->quiz;
        if ($quiz->max_duration && AnswersheetStatus::Inprogress === $answersheet->status) {
            CorrectAnswersheetJob::dispatch($answersheet)->delay(now()->addSeconds($quiz->max_duration));
        }
    }
}
