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

namespace App\Modules\Survey\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Survey\Entities\Survey;

class SurveyFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Survey::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->search($searchKey);

        return $this;
    }
}
