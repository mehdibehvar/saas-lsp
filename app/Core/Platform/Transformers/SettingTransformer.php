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

namespace App\Core\Platform\Transformers;

use App\Core\Platform\Services\HtmlGenerators\SettingInputHtmlGenerator;
use App\Core\Platform\Services\SettingViewFinder;
use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;

class SettingTransformer extends BaseTransformer
{
    protected array $additionalFields = ['input', 'view'];

    private SettingInputHtmlGenerator $inputHtmlGenerator;

    private SettingViewFinder $viewFinder;

    public function __construct(
        SettingInputHtmlGenerator $inputHtmlGenerator,
        SettingViewFinder $viewFinder,
        Request $request
    ) {
        parent::__construct($request);
        $this->inputHtmlGenerator = $inputHtmlGenerator;
        $this->viewFinder         = $viewFinder;
    }

    protected function addInput($setting)
    {
        return $this->inputHtmlGenerator->generate($setting);
    }

    protected function addView($setting): ?string
    {
        return $this->viewFinder->findViewPath($setting);
    }
}
