<?php

namespace App\Core\Term\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;

class TermCreated extends BaseBusinessEvent
{
    use TermCustomVariables;

    public function __construct(public Term $term, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return sprintf('دسته بندی/برچسب ایجاد شد');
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
