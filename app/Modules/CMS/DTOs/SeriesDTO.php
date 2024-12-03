<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\CMS\DTOs;

use App\Core\User\Entities\User;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;

/**
 * Data Transfer Object for Series entity.
 *
 * This DTO handles the transfer of series data between layers of the application,
 * particularly for creating and updating series content.
 */
class SeriesDTO
{
    /**
     * Persian title of the series.
     */
    public ?string $titleFa = null;

    /**
     * English title of the series.
     */
    public ?string $titleEn = null;

    /**
     * Description of the series content.
     */
    public ?string $description = null;

    /**
     * Thumbnail image path or identifier.
     */
    public ?string $thumbnail = null;

    /**
     * Cache data for the series.
     */
    public ?string $cache = null;

    /**
     * ID of the user who created the series.
     */
    public int $createdBy;

    /**
     * Unique identifier for media handling.
     */
    public ?string $uniqueId = null;

    /**
     * Initialize a new Series DTO instance.
     *
     * @param string       $slug    The URL-friendly identifier for the series
     * @param User         $creator The user creating or updating the series
     * @param SeriesStatus $status  The current status of the series (defaults to Draft)
     * @param SeriesType   $type    The type of series content (defaults to General)
     */
    public function __construct(
        public string $slug,
        public User $creator,
        public SeriesStatus $status = SeriesStatus::Draft,
        public SeriesType $type = SeriesType::General
    ) {
        $this->createdBy = $creator->id;
    }
}
