<?php

namespace App\Modules\CMS\Events\Hooks;

use App\Core\General\Contracts\Events\BusinessEvent;

trait HookCustomVariables
{
    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#hook.title_fa#' => function (self $event) {
                    return $event->hook->title_fa;
                },
                '#hook.title_en#' => function (self $event) {
                    return $event->hook->title_en;
                },
                '#hook.slug#' => function (self $event) {
                    return $event->hook->slug;
                },
                '#hook.status#' => function (self $event) {
                    return $event->hook->status->toPersian();
                },
            ]
        );
    }
}
