<?php

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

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

    public static function redirect(string $toRoute, array $with = [], int $statusCode = Response::HTTP_OK): RedirectResponse
    {
        if (is_valid_url($toRoute)) {
            return redirect()
                ->to($toRoute)
                ->setStatusCode($statusCode);
        }

        return redirect()
            ->route($toRoute)
            ->setStatusCode($statusCode)
            ->with($with);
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
        return self::redirect($toRoute, ['success' => $msg]);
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
        return \response()->download($file, $name, $headers, $disposition);
    }
}
