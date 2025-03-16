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

namespace App\Core\Quiz\Events;

use App\Core\Quiz\Entities\Answersheet;
use App\Core\User\Entities\User;

class QuizEnded
{
    public function __construct(
        public Answersheet $answersheet,
        public User $user,
    ) {
    }
}
