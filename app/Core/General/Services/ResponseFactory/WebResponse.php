<?php

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class WebResponse
{
    public static function appView($view = null, $data = [], $mergeData = [])
    {
        return app_view($view, $data, $mergeData);
    }

    public static function appViewRender($view = null, $data = [], $mergeData = [])
    {
        return app_view($view, $data, $mergeData)->render();
    }

    public static function view($view = null, $data = [], $mergeData = [])
    {
        return view($view, $data, $mergeData);
    }

    public static function viewRender($view = null, $data = [], $mergeData = [])
    {
        return view($view, $data, $mergeData)->render();
    }

    public static function redirect(string $toRoute, array $with = [], int $statusCode = Response::HTTP_OK): RedirectResponse
    {
        return redirect()->route($toRoute)->setStatusCode($statusCode)->with($with);
    }

    public static function redirectBack(int $statusCode = null): RedirectResponse
    {
        return redirect()->back($statusCode);
    }

    public static function redirectWithParameter(string $toRoute, string|array $parameter = [], array $with = []): RedirectResponse
    {
        return redirect()->route($toRoute, $parameter)->with($with);
    }

    public static function redirectSuccess(string $toRoute, string $msg = null): RedirectResponse
    {
        return self::redirect($toRoute, ['success' => $msg], Response::HTTP_OK);
    }

    public static function redirectFailed(string $toRoute, string $msg = null): RedirectResponse
    {
        return self::redirect($toRoute, ['error' => $msg], Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public static function redirectForbidden(string $toRoute, string $msg = null): RedirectResponse
    {
        return self::redirect($toRoute, ['error' => $msg], Response::HTTP_FORBIDDEN);
    }

    public static function download($file, $name = null, array $headers = [], $disposition = 'attachment')
    {
        return \response()->download($file, $name, $headers, $disposition);
    }
}
