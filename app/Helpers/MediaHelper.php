<?php

namespace App\Helpers;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Models\BaseModel;
use Exception;

class MediaHelper
{
    /**
     * Assign media to model
     *
     * 📘 Usage documentation:
     * See `docs/Helpers/Media/MediaHelper.md`
     *
     * @param string $uniqueId
     * @param mixed $model Model that implements HasCoreMedia
     * @return void
     * @throws Exception
     *
     * @author Mohammadrasoul Asghari
     */
    public static function assignMedia(string $uniqueId,BaseModel $model): void
    {
        resolve(MediaService::class)
            ->assignToModel(DTO: new AssignMediaToModelDTO(
            uniqueId: $uniqueId,
            entityId: $model->getKey(),
            entityType: $model->getMorphClass()
        ));
    }
}