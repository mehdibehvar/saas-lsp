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

namespace App\Modules\LMS\Product\Services\CertificationAction\Strategies;

use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Actions\ActionInterface;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Mappers\MapperContract;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Validations\AbstractValidation;

abstract class AbstractCertificationActionStrategies
{
    public abstract function validation(): AbstractValidation;

    public abstract function mapper(): MapperContract;

    public abstract function action(): ActionInterface;
}
