<?php

namespace App\Modules\Portfolio\DTOs;

use Illuminate\Http\Request;

class PortfolioServiceDTO
{
    private ?int $portfolioId;

    public static function fromRequest(Request $request): self
    {
        $self = new self();


        return $self;
    }

    public function getPortfolioId(): ?int
    {
        return $this->portfolioId;
    }

    public function setPortfolioId(int $portfolioId): self
    {
        $this->portfolioId = $portfolioId;

        return $this;
    }
}
