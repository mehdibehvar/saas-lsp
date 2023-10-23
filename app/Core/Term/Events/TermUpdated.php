<?php

namespace App\Core\Term\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;

class TermUpdated extends BaseBusinessEvent
{
    use TermCustomVariables;

    public function __construct(public Term $term, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return sprintf('دسته بندی/برچسب بروز شد');
    }

    public static function entityVarName(): string
    {
        return 'term';
    }

    public static function conditions(): array
    {
        return [];
    }
}
