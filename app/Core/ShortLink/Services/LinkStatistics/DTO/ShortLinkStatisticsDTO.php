<?php

namespace App\Core\ShortLink\Services\LinkStatistics\DTO;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class ShortLinkStatisticsDTO implements Arrayable
{
    public function __construct(
        private readonly int $user,
        private readonly int $salesFlowCarts,
        private readonly int $lmsEnrollments,
        private readonly int $salesFlowPayments,
        private readonly int $coreComments,
        private readonly int $bpmsTasks,
        private readonly ?int $clicks = null,
        private readonly ?int $shortLinkId = null
    )
    {
    }

    public function getShortLinkId():? int
    {
        return $this->shortLinkId;
    }

    public function getClicks(): ?int
    {
        return $this->clicks;
    }

    public function getUser(): int
    {
        return $this->user;
    }

    public function getSalesFlowCarts(): int
    {
        return $this->salesFlowCarts;
    }

    public function getLmsEnrollments(): int
    {
        return $this->lmsEnrollments;
    }

    public function getSalesFlowPayments(): int
    {
        return $this->salesFlowPayments;
    }

    public function getCoreComments(): int
    {
        return $this->coreComments;
    }

    public function getBpmsTasks(): int
    {
        return $this->bpmsTasks;
    }

    public function toArray(): array
    {
        return [
            'short_link_id' => $this->getShortLinkId(),
            'clicks' => $this->getClicks(),
            'user' => $this->getUser(),
            'sales_flow_carts' => $this->getSalesFlowCarts(),
            'lms_enrollments' => $this->getLmsEnrollments(),
            'sales_flow_payments' => $this->getSalesFlowPayments(),
            'core_comments' => $this->getCoreComments(),
            'bpms_tasks' => $this->getBpmsTasks(),
        ];
    }

    public function toCollection(): Collection
    {
        return collect($this->toArray());
    }
}
