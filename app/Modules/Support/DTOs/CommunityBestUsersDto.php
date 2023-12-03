<?php

namespace App\Modules\Support\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class CommunityBestUsersDto implements RichCollectorDTOs
{
    private int $id;

    public static function arguments(array $data): self
    {
        $self = new self();

        $self->id = $data['id'];

        return $self;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }
}
