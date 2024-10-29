<?php

namespace App\Core\Notify\Collections;


use App\Core\User\Entities\User;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class NotifyUserCollection extends Collection
{
    public function __construct($items = [])
    {
        parent::__construct($this->getArrayableItems($items));
    }

    protected function getArrayableItems($items): array
    {
        $users = parent::getArrayableItems($items);

        foreach ($users as $user) {
            if (!$user instanceof User) {
                throw new InvalidArgumentException('UserCollection can only contain User instances.');
            }
        }

        return $users;
    }
}
