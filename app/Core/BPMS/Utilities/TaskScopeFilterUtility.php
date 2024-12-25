<?php

namespace App\Core\BPMS\Utilities;

use App\Core\BPMS\Enums\TaskScopeFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class TaskScopeFilterUtility
{
    public const CRM_SCOPE_FILTER = 'crm_scope_filter';

    public static function getValue(Request $request): TaskScopeFilter
    {
        return TaskScopeFilter::from(
            $request->get('scope')
            ?? Cookie::get(self::CRM_SCOPE_FILTER)
            ?? TaskScopeFilter::ALL->value
        );
    }

    public static function setCookie(TaskScopeFilter $scope): void
    {
        Cookie::queue(
            self::CRM_SCOPE_FILTER,
            $scope->value,
            now()->endOfDay()->diffInMinutes(),
            '/',
            null,
            null,
            // Set the `HttpOnly` flag to false because JavaScript can modify this cookie.
            false
        );
    }
}
