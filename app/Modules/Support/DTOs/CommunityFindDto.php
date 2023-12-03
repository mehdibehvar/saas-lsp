<?php

namespace App\Modules\Support\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class CommunityFindDto implements RichCollectorDTOs
{
    private string $id;

    public static function arguments(array $data): self
    {
        $self = new self();

        $self->id = $data['id'];

        return $self;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): self
    {
        $this->id = $id;

        return $this;
    }
}
