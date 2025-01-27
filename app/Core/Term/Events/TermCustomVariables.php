<?php

namespace App\Core\Term\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Term\Enums\TermType;

trait TermCustomVariables
{
    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#term.name_fa#' => function (self $event) {
                    return $event->term->name_fa;
                },
                '#term.name_en#' => function (self $event) {
                    return $event->term->name_en;
                },
                '#term.slug#' => function (self $event) {
                    return $event->term->slug;
                },
                '#term.type#' => function (self $event) {
                    return TermType::tryFrom($event->term->type)->toPersian();
                },
            ]
        );
    }
}
