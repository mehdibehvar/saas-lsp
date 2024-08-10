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

namespace App\Core\BPMS\Services;

use App\Core\BPMS\DTOs\SourceDTO;
use App\Core\BPMS\Entities\Source;
use App\Core\BPMS\Repositories\SourceRepository;

class StoreSource
{
    public function __construct(
        private readonly SourceRepository $sourceRepository,
    ) {
    }

    public function execute(?SourceDTO $sourceData): ?Source
    {
        if (null === $sourceData) {
            return null;
        }

        return $this->sourceRepository
            ->firstOrCreate($sourceData->toArray())
        ;
    }
}
