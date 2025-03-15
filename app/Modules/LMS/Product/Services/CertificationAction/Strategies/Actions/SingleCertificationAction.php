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

namespace App\Modules\LMS\Product\Services\CertificationAction\Strategies\Actions;

use App\Modules\LMS\Product\DTOs\CertificationActionDTO;
use App\Modules\LMS\Product\Jobs\CreateCertificationJob;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class SingleCertificationAction implements ActionInterface
{
    public function handle(Collection $records, CertificationActionDTO $dto): void
    {
        foreach ($records as $record) {
            CreateCertificationJob::dispatch($record, $dto, Auth::user());
        }
    }
}
