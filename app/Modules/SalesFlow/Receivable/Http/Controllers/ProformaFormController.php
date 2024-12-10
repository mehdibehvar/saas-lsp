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

namespace App\Modules\SalesFlow\Receivable\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;

class ProformaFormController
{
    public function form(Request $request)
    {
        $formRequest = Request::create(
            route(
                'salesflow.receivable.api.admin.v3.proforma.formData',
                [
                    'mobile' => $request->route('mobile'),
                ]
            ),
            'GET',
        );
        $formData = json_decode(
            app()->handle($formRequest)->getContent(),
            true
        );

        if (false === $formData['status']) {
            return JsonResponse::error($formData['message']);
        }

        $formData = $formData['result'];
        $html     = WebResponse::viewRender(
            'modules.salesflow.proforma.form',
            compact('formData')
        );

        return JsonResponse::success('', compact('html'));
    }
}
