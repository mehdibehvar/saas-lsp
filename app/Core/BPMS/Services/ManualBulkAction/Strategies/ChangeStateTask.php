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

namespace App\Core\BPMS\Services\ManualBulkAction\Strategies;

use App\Core\BPMS\Services\ManualBulkAction\Strategies\Actions\ActionInterface;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\Actions\ChangeStateTaskAction;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\Mappers\ChangeStateTaskMapper;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\Mappers\MapperContract;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\Validations\AbstractValidation;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\Validations\ChangeStateTaskValidation;

class ChangeStateTask extends AbstractManualBulkActionStrategies
{
    public function validation(): AbstractValidation
    {
        return resolve(ChangeStateTaskValidation::class);
    }

    public function mapper(): MapperContract
    {
        return resolve(ChangeStateTaskMapper::class);
    }

    public function action(): ActionInterface
    {
        return resolve(ChangeStateTaskAction::class);
    }
}
