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

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Route;

class WebResponse
{
    public static function view($view = null, $data = [], $mergeData = [])
    {
        return view($view, $data, $mergeData);
    }

    public static function viewRender($view = null, $data = [], $mergeData = [])
    {
        return view($view, $data, $mergeData)->render();
    }

    public static function redirect(
        string $toRoute,
        array $with = [],
        int $statusCode = Response::HTTP_FOUND
    ): RedirectResponse {

        if(Route::has( $toRoute)) {
            return redirect()
                ->route($toRoute)
                ->setStatusCode($statusCode)
                ->with($with);
        }
        
        return redirect()
            ->to($toRoute)
            ->setStatusCode($statusCode);
    }

    public static function redirectBack(int $statusCode = null): RedirectResponse
    {
        return redirect()->back($statusCode);
    }

    public static function redirectWithParameter(
        string $toRoute,
        array|string $parameter = [],
        array $with = []
    ): RedirectResponse {
        return redirect()->route($toRoute, $parameter)->with($with);
    }

    public static function redirectSuccess(string $toRoute, string $msg = null): RedirectResponse
    {
        return self::redirect($toRoute, [
            'success' => $msg,
        ]);
    }

    public static function redirectFailed(string $toRoute, string $error = null): RedirectResponse
    {
        return self::redirect($toRoute, [], Response::HTTP_UNPROCESSABLE_ENTITY)->withErrors($error);
    }

    public static function redirectForbidden(string $toRoute, string $error = null): RedirectResponse
    {
        return self::redirect($toRoute, [], Response::HTTP_FORBIDDEN)->withErrors($error);
    }

    public static function download($file, $name = null, array $headers = [], $disposition = 'attachment')
    {
        return response()->download($file, $name, $headers, $disposition);
    }
}
