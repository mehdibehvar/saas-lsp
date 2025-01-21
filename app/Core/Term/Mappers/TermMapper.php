<?php

declare(strict_types=1);

namespace App\Core\Term\Mappers;

use App\Core\Term\DTOs\CreateTermDTO;
use App\Core\Term\DTOs\UpdateTermDTO;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Mapper class for Term entity and DTO conversions.
 *
 * This class provides static methods to map between Term entities, DTOs,
 * and HTTP requests. It ensures proper data transformation and type safety.
 */
class TermMapper
{
    /**
     * Maps request data to a CreateTermDTO.
     */
    public static function requestToCreateDTO(Request $request): CreateTermDTO
    {
        return new CreateTermDTO(
            nameEn: $request->get('name_en'),
            nameFa: $request->get('name_fa'),
            type: $request->get('type'),
            module: $request->get('type') === TermType::Tag->value 
                ? TermModule::General->value 
                : $request->get('module'),
            uniqueId: $request->get('unique_id'),
            content: $request->get('content'),
            parentId: empty($request->get('parent_id')) ? null : (int) $request->get('parent_id'),
            slug: $request->get('slug'),
            isFeatured: (bool) $request->get('is_featured', false),
            cache: $request->get('cache'),
        );
    }

    /**
     * Maps request data to an UpdateTermDTO.
     */
    public static function requestToUpdateDTO(Request $request, Term $term): UpdateTermDTO
    {
        return new UpdateTermDTO(
            id: $term->id,
            nameEn: $request->get('name_en', $term->name_en),
            nameFa: $request->get('name_fa', $term->name_fa),
            type: $request->get('type', $term->type),
            module: $request->get('module', $term->module),
            uniqueId: $request->get('unique_id'),
            content: $request->get('content', $term->content),
            parentId: empty($request->get('parent_id')) ? null : (int) $request->get('parent_id'),
            slug: $request->get('slug', $term->slug),
            isFeatured: (bool) $request->get('is_featured', $term->is_featured),
            cache: $request->get('cache', $term->cache),
        );
    }

    /**
     * Maps a CreateTermDTO to a Term entity array.
     * Excludes unique_id as it's only used for MediaService.
     */
    public static function createDTOToArray(CreateTermDTO $dto): array
    {
        $data = [
            'name_en' => $dto->getNameEn(),
            'name_fa' => $dto->getNameFa(),
            'type' => $dto->getType(),
            'module' => $dto->getModule(),
            'content' => $dto->getContent(),
            'parent_id' => $dto->getParentId(),
            'slug' => $dto->getSlug(),
            'is_featured' => $dto->isFeatured(),
            'cache' => $dto->getCache(),
        ];

        return array_filter($data, fn($value) => !is_null($value));
    }

    /**
     * Maps an UpdateTermDTO to a Term entity array.
     * Excludes unique_id as it's only used for MediaService.
     */
    public static function updateDTOToArray(UpdateTermDTO $dto): array
    {
        $data = [
            'name_en' => $dto->getNameEn(),
            'name_fa' => $dto->getNameFa(),
            'type' => $dto->getType(),
            'module' => $dto->getModule(),
            'content' => $dto->getContent(),
            'parent_id' => $dto->getParentId(),
            'slug' => $dto->getSlug(),
            'is_featured' => $dto->isFeatured(),
            'cache' => $dto->getCache(),
        ];

        return array_filter($data, fn($value) => !is_null($value));
    }
}
