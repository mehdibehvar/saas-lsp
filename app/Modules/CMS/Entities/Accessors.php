<?php

namespace App\Modules\CMS\Entities;

use App\Core\General\Utilities\Lang;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Accessors
{
    public function __construct(
        private readonly Post $post
    )
    {
    }

    public function createdAtInPersian(): Attribute
    {
        $createdAtInPersian = verta($this->post->attributes['created_at']);
        $day = Lang::toPersian($createdAtInPersian->format('%d'));
        $month = $createdAtInPersian->format('%B');
        $year = Lang::toPersian($createdAtInPersian->format('%Y'));

        return Attribute::make(
            get: fn() => sprintf("%s %s %s", $day, $month, $year)
        );
    }
}
