<?php

namespace App\Modules\CMS\DTOs;

use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use App\Core\User\Entities\User;
class SeriesDTO
{
    public ?string $titleFa = null;
    public ?string $titleEn = null;
    public ?string $description = null;
    public ?string $thumbnail = null;
    public SeriesStatus $status;
    public SeriesType $type;
    public ?string $cache = null;
    public int $createdBy;
    public ?string $uniqueId = null;

    public function __construct(
        public string $slug,
        public User $creator
    ) {
        $this->status = SeriesStatus::Draft;
        $this->type = SeriesType::General;
    }
}
