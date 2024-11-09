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

namespace App\Core\Media\Services\Contracts;

use App\Core\Access\Enums\RoleLevel;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\DTOs\ClearAllMediaDTO;
use App\Core\Media\DTOs\ClearMediaCollectionDTO;
use App\Core\Media\DTOs\CopyMediaToModelDTO;
use App\Core\Media\DTOs\LoadAllMediaDTO;
use App\Core\Media\DTOs\LoadMediaCollectionDTO;
use App\Core\Media\DTOs\MediaValueObjectCollectionResponseDTO;
use App\Core\Media\DTOs\MediaValueObjectResponseDTO;
use App\Core\Media\DTOs\MoveMediaToModelDTO;
use App\Core\Media\DTOs\StoreMediaDTO;
use App\Core\Media\DTOs\StoreMediaForFileModelDTO;
use App\Core\Media\DTOs\StoreMediaFromUrlDTO;
use App\Core\Media\DTOs\StoreMultipleMediaForFileModelDTO;
use App\Core\Media\DTOs\StoreMultipleMediaFromUrlDTO;
use App\Core\Media\DTOs\UpdateMediaDTO;
use Illuminate\Validation\ValidationException;

interface MediaService
{
    /**
     * Store new file for fake model to move them to entity model later.
     *
     * @throws ValidationException
     */
    public function storeForFileModel(StoreMediaForFileModelDTO $DTO): MediaValueObjectResponseDTO;

    /**
     * Store new file for entity model.
     */
    public function store(StoreMediaDTO $DTO): MediaValueObjectResponseDTO;

    /**
     * @throws ValidationException
     * @throws \Exception
     */
    public function storeFromUrl(StoreMediaFromUrlDTO $DTO): MediaValueObjectResponseDTO;

    /**
     * Store multiple files for fake model to move them to entity model later.
     */
    public function storeMultipleForFileModel(StoreMultipleMediaForFileModelDTO $DTO): ?MediaValueObjectCollectionResponseDTO;

    /**
     * @throws ValidationException
     * @throws \Exception
     */
    public function storeMultipleFromUrl(StoreMultipleMediaFromUrlDTO $DTO): MediaValueObjectCollectionResponseDTO;

    /**
     *  Assign media from fake model to real model.
     *
     * @throws \Exception
     */
    public function assignToModel(AssignMediaToModelDTO $DTO): MediaValueObjectCollectionResponseDTO;

    /**
     * Move all media from source model to destination model.
     *
     * @throws \Exception
     */
    public function moveToModel(MoveMediaToModelDTO $DTO): MediaValueObjectCollectionResponseDTO;

    /**
     * Clear all media from entity model.
     */
    public function clearAll(ClearAllMediaDTO $DTO): void;

    /**
     * Clear media collection from entity model.
     */
    public function clearCollection(ClearMediaCollectionDTO $DTO): void;

    /**
     * Delete media by id.
     */
    public function delete(string $uuid): void;

    /**
     * Copy media by uuid.
     */
    public function copy(CopyMediaToModelDTO $DTO): void;

    /**
     * Show media by id.
     */
    public function show(string $uuid): MediaValueObjectResponseDTO;

    /**
     * Show media by id.
     */
    public function showByUniqueId(string $uniqueId): ?MediaValueObjectResponseDTO;

    /**
     * Update only title and status of media.
     */
    public function update(UpdateMediaDTO $DTO): MediaValueObjectResponseDTO;

    /**
     * Load all media from entity model.
     */
    public function loadAllMedia(LoadAllMediaDTO $DTO): MediaValueObjectCollectionResponseDTO;

    /**
     * Load media collection from entity model.
     */
    public function loadMediaCollection(LoadMediaCollectionDTO $DTO): MediaValueObjectCollectionResponseDTO;
}
