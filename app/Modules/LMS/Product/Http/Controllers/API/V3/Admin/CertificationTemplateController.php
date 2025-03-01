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

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\CertificationTemplateTransformer;
use App\Modules\LMS\Product\Repositories\CertificationTemplateRepository;

class CertificationTemplateController extends BaseAdminAPIController
{
    public function __construct(
        CertificationTemplateRepository $repository,
        CertificationTemplateTransformer $transformer,
    ) {
        parent::__construct($repository, $transformer);
    }
}
