<?php

namespace App\Core\Media\Services\MediaLibrary;

use App\Core\Access\Entities\Permission;
use App\Core\Media\DTOs\AllowedConfigsResponseDTO;
use App\Core\Media\DTOs\GetAllowedConfigsDTO;
use App\Core\Media\Services\Contracts\MediaConfigService;
use App\Core\Media\Utilities\MimeTypeManager;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Support\Collection;

class MediaLibraryConfigServiceManager implements MediaConfigService
{
    public function __construct(
        private readonly UserRepository $userRepository
    )
    {
    }

    public function getAllowedConfigs(GetAllowedConfigsDTO $DTO): AllowedConfigsResponseDTO
    {
        $positionId = null;
        if ($DTO->getUserId()) {
            $positionId = $this->userRepository->find($DTO->getUserId())->position?->id;
        }
        $positionAllowedMimeTypes = MimeTypeManager::getMediaPositionMimeTypes($positionId);
        $collectionAllowedMimeTypes = MimeTypeManager::getAllMediaCollectionMimeTypes();
        if ($positionAllowedMimeTypes->contains('*')) {
            $mimeTypes = $collectionAllowedMimeTypes;
        } else {
            $mimeTypes = $collectionAllowedMimeTypes->map(function($collectionAllowedMimeType) use ($positionAllowedMimeTypes){
                return array_values(array_intersect($collectionAllowedMimeType, $positionAllowedMimeTypes->toArray()));
            });
        }

        $fileSizes = MimeTypeManager::getAllMediaCollectionFileSizes();
        return new AllowedConfigsResponseDTO($mimeTypes, $fileSizes);
    }
}
