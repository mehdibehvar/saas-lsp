<?php

namespace App\Modules\Marketing\UtmLog\DTOs;

use Illuminate\Database\Eloquent\Model;

class UtmLogData
{
    public ?int $userId = null;
    public ?string $campaign = null;
    public ?string $medium = null;
    public ?string $device = null;
    public array $userAgentInfo = [];
    public ?string $ip = null;

    public function __construct(
        public Model  $entity,
        public string $source,
    )
    {
    }

    public function setUserId(?int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function setCampaign(?string $campaign): self
    {
        $this->campaign = $campaign;

        return $this;
    }

    public function setMedium(?string $medium): self
    {
        $this->medium = $medium;

        return $this;
    }

    public function setDevice(?string $device): self
    {
        $this->device = $device;

        return $this;
    }

    public function setIp(?string $ip): self
    {
        $this->ip = $ip;

        return $this;
    }

    public function setUserAgentInfo(?array $userAgentInfo): self
    {
        $this->userAgentInfo = $userAgentInfo ?? [];

        return $this;
    }
}
