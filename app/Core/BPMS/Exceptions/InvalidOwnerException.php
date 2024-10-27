<?php

namespace App\Core\BPMS\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class InvalidOwnerException extends BusinessException
{
    public static function cannotChangeOwner(): self
    {
        return new self(
            trans('bpms::error-messages.cannot_change_follower')
        );
    }

    public static function invalidSelectedOwner(): self
    {
        return new self(
            trans('bpms::error-messages.invalid_selected_owner')
        );
    }
}
