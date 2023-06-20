<?php

namespace App\Core\Term\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Queue\SerializesModels;

class TermCreated extends BaseBusinessEvent
{
    use SerializesModels, TermCustomVariables;

    public User $creator;

    public function __construct(public Term $term, User $creator = null)
    {
        $this->creator = $creator ?? UserService::user();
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
