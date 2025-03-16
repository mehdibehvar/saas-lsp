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

namespace App\Exceptions;

class SortOrderException extends TechnicalException
{
    public const ADJUSTMENT_FAILED = 'Item reordering operation failed => :message';
    public const DUPLICATE_DETECTION_FAILED = 'Failed to detect duplicate sort orders => :message';
    public const DUPLICATE_RESOLUTION_FAILED = 'Failed to resolve duplicate sort orders => :message';
    public const RECORD_UPDATE_FAILED = 'Failed to update sort order for record ID :id => :message';

    /**
     * General sort order error.
     */
    public static function sortOrderError($message): self
    {
        return new self(str_replace(':message', $message, self::ADJUSTMENT_FAILED));
    }

    /**
     * Error during duplicate detection phase.
     */
    public static function duplicateDetectionFailed($message): self
    {
        return new self(str_replace(':message', $message, self::DUPLICATE_DETECTION_FAILED));
    }

    /**
     * Error during duplicate resolution phase.
     */
    public static function duplicateResolutionFailed($message): self
    {
        return new self(str_replace(':message', $message, self::DUPLICATE_RESOLUTION_FAILED));
    }

    /**
     * Error when updating a specific record's sort order.
     */
    public static function recordUpdateFailed($id, $message): self
    {
        return new self(str_replace([':id', ':message'], [$id, $message], self::RECORD_UPDATE_FAILED));
    }

    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_INTERNAL_SERVER_ERROR;
    }
}
