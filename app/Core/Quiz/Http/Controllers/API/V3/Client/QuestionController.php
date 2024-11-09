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

namespace App\Core\Quiz\Http\Controllers\API\V3\Client;

use App\Core\Quiz\Http\Transformers\V3\Client\QuestionTransformer;
use App\Core\Quiz\Repositories\QuestionRepository;
use App\Http\Controllers\BaseClientAPIController;

class QuestionController extends BaseClientAPIController
{
    public function __construct(QuestionRepository $questionRepository, QuestionTransformer $questionTransformer)
    {
        parent::__construct($questionRepository, $questionTransformer);
    }
}
