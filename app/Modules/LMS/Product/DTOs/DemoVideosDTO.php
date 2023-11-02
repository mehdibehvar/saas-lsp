<?php

namespace App\Modules\LMS\Product\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;
use Illuminate\Http\Request;

class DemoVideosDTO implements RichCollectorDTOs
{
    private ?int $productId = null;
    private ?int $videoCount = null;

    public static function fromRequest(Request $request): self
    {
        $self = new self();
        $self->productId = $request->get('product_id');
        $self->videoCount = $request->get('count');
        return $self;
    }

    public function setProductId(int $productId): void
    {
        $this->productId = $productId;
    }

    public function setVideoCount(int $videoCount): void
    {
        $this->videoCount = $videoCount;
    }

    public function getProductId(): ?int
    {
        return $this->productId;
    }

    public function getVideoCount(): ?int
    {
        return $this->videoCount;
    }
}
