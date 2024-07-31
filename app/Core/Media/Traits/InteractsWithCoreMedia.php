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

namespace App\Core\Media\Traits;

use App\Core\Media\DTOs\FileSecurityDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Services\Security\FileSecurity;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\Conversions\Conversion;
use Spatie\MediaLibrary\InteractsWithMedia as InteractsWithMediaLibrary;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Spatie\MediaLibrary\MediaCollections\MediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

trait InteractsWithCoreMedia
{
    use InteractsWithMediaLibrary {
        addMedia as protected addMediaLibrary;
    }


    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection(MediaCollectionEnum::BANNER->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::LOGO->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::IMAGE->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::DOCUMENT->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::ATTACHMENT->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::AVATAR->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::ICON->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::ICON_MULTIPLE_COLOR->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::VIDEO->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::AUDIO->value)
            ->singleFile();

        $this
            ->addMediaCollection(MediaCollectionEnum::SUPPORT->value)
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        list($originalWidth, $originalHeight) = $this->getOriginalSizes($media);
        list($mediumHeight, $mediumWidth)     = $this->getMediumSizes($originalWidth, $originalHeight);
        list($smallHeight, $smallWidth)       = $this->getSmallSizes($originalWidth, $originalHeight);

        $this->addMediaConversion(MediaConversionEnum::MEDIUM_THUMBNAIL->value)
            ->performOnCollections(...MediaCollectionEnum::getImageConversionableCollections())
            ->height($mediumHeight)
        ;
        $media->setCustomProperty('thumbnail_medium_height', $mediumHeight)
            ->setCustomProperty('thumbnail_medium_width', $mediumWidth)
        ;

        $this->addMediaConversion(MediaConversionEnum::SMALL_THUMBNAIL->value)
            ->performOnCollections(...MediaCollectionEnum::getImageConversionableCollections())
            ->height($smallHeight)
        ;
        $media->setCustomProperty('thumbnail_small_height', $smallHeight)
            ->setCustomProperty('thumbnail_small_width', $smallWidth)
        ;
    }

    public function addMedia($file): FileAdder
    {
        if ($file instanceof UploadedFile) {
            // move file from /tmp to tmp driver
            Storage::disk('tmp')->putFileAs('', $file, $file->getClientOriginalName());

            // Get file path from tmp driver
            $tmpFilePath = Storage::disk('tmp')->path($file->getClientOriginalName());

            $tmpFile = new File($tmpFilePath);

            // Validate file
            FileSecurity::setFile(new FileSecurityDTO(
                file: $file,
                tmpFile: $tmpFile
            ))->runDefault();

            // Remove tmp file after validation
            Storage::disk('tmp')->delete($file->getClientOriginalName());
        }

        return $this->addMediaLibrary($file);
    }

    private function getOriginalSizes(?Media $media = null): array
    {
        return [
            $media?->getCustomProperty('width')  ?? 0, // width
            $media?->getCustomProperty('height') ?? 0, // height
        ];
    }

    private function getMediumSizes($originalWidth, $originalHeight): array
    {
        if (0 === $originalWidth || 0 === $originalHeight) {
            return [0, 0];
        }
        $mediumHeight = config('media.drivers.media-library.conversions.medium_thumbnail.height');
        $mediumWidth  = (int) (($mediumHeight / $originalHeight) * $originalWidth);

        return [$mediumHeight, $mediumWidth];
    }

    private function getSmallSizes($originalWidth, $originalHeight): array
    {
        if (0 === $originalWidth || 0 === $originalHeight) {
            return [0, 0];
        }
        $smallHeight = config('media.drivers.media-library.conversions.small_thumbnail.height');
        $smallWidth  = (int) (($smallHeight / $originalHeight) * $originalWidth);

        return [$smallHeight, $smallWidth];
    }

    public function getModuleName(): string
    {
        $morphClass = $this->getMorphClass();
        $moduleName = EntitiesMap::query()
            ->where('table_name', $morphClass)
            ->value('module');

        if (null === $moduleName) {
            return '';
        }

        $moduleName = Str::snake($moduleName);
        return Str::lower($moduleName);
    }

    public function registerAllMediaConversions(Media $media = null): void
    {
        $this->registerMediaCollections();

        collect($this->mediaCollections)->each(function (MediaCollection $mediaCollection) use ($media) {
            $actualMediaConversions = $this->mediaConversions;

            $this->mediaConversions = [];

            ($mediaCollection->mediaConversionRegistrations)($media);

            $preparedMediaConversions = collect($this->mediaConversions)
                ->each(fn (Conversion $conversion) => $conversion->performOnCollections($mediaCollection->name))
                ->values()
                ->toArray();

            $this->mediaConversions = [
                ...(is_array($actualMediaConversions) ? $actualMediaConversions : []),
                ...(is_array($preparedMediaConversions) ? $preparedMediaConversions : []),
            ];
        });

        $this->registerMediaConversions($media);
    }
}
