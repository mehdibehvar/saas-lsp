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
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Actions\SingleCertificationAction;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Mappers\SingleCertificationMapper;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Mappers\MapperContract;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Validations\AbstractValidation;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Validations\SingleCertificationValidation;

class SingleCertification extends AbstractCertificationActionStrategies
{
    public function validation(): AbstractValidation
    {
        return resolve(SingleCertificationValidation::class);
    }

    public function mapper(): MapperContract
    {
        return resolve(SingleCertificationMapper::class);
    }

    public function action(): ActionInterface
    {
        return resolve(SingleCertificationAction::class);
    }
}
