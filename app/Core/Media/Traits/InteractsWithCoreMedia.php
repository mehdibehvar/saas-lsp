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
use App\Core\Media\Services\MediaLibrary\MediaCustomRule;
use App\Core\Media\Services\Security\FileSecurity;
use App\Core\Media\Utilities\MediaFile;
use App\Core\Media\Utilities\MediaTimeLogger;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\Conversions\Conversion;
use Spatie\MediaLibrary\Downloaders\DefaultDownloader;
use Spatie\MediaLibrary\InteractsWithMedia as InteractsWithMediaLibrary;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileCannotBeAdded;
use Spatie\MediaLibrary\MediaCollections\Exceptions\InvalidUrl;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Spatie\MediaLibrary\MediaCollections\FileAdderFactory;
use Spatie\MediaLibrary\MediaCollections\MediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

trait InteractsWithCoreMedia
{
    use InteractsWithMediaLibrary {
        addMedia as protected addMediaLibrary;
    }

    private $mediaTmpFile;

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection(MediaCollectionEnum::BANNER->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::LOGO->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::IMAGE->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::DESKTOP_IMAGE->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::MOBILE_IMAGE->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::DOCUMENT->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::ATTACHMENT->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::AVATAR->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::ICON->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::ICON_MULTIPLE_COLOR->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::VIDEO->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::AUDIO->value)
            ->singleFile()
        ;

        $this
            ->addMediaCollection(MediaCollectionEnum::SUPPORT->value)
            ->singleFile()
        ;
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
        $mediaTimeLogger = MediaTimeLogger::getInstance();
        if ($file instanceof UploadedFile) {
            $mediaTimeLogger->start('tmp-file');
            $this->mediaTmpFile = $file;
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
            $mediaTimeLogger->finish('tmp-file');
        }

        return $this->addMediaLibrary($file);
    }

    /**
     * Add a remote file to the media library.
     *
     * @throws FileCannotBeAdded
     */
    public function addMediaFromUrl(string $url, array|string ...$allowedMimeTypes): FileAdder
    {
        if (!Str::startsWith($url, ['http://', 'https://'])) {
            throw InvalidUrl::doesNotStartWithProtocol($url);
        }

        $downloader    = config('media-library.media_downloader', DefaultDownloader::class);
        $temporaryFile = (new $downloader())->getTempFile($url);
        $this->guardAgainstInvalidMimeType($temporaryFile, $allowedMimeTypes);

        $filename = basename(parse_url($url, PHP_URL_PATH));
        $filename = urldecode($filename);

        if ('' === $filename) {
            $filename = 'file';
        }

        if (!Str::contains($filename, '.')) {
            $mediaExtension = explode('/', mime_content_type($temporaryFile));
            $filename       = "{$filename}.{$mediaExtension[1]}";
        }

        /** @var FileAdder $fileAdder */
        $fileAdder = app(FileAdderFactory::class)
            ->create($this, $temporaryFile)
            ->usingName(pathinfo($filename, PATHINFO_FILENAME))
            ->usingFileName($filename)
        ;

        $metaData = MediaFile::getMetaData($temporaryFile);
        $fileAdder->withCustomProperties($metaData);
        $this->mediaTmpFile = \is_string($temporaryFile) ? new \Illuminate\Http\File($temporaryFile) : $temporaryFile;

        return $fileAdder;
    }

    public function getModuleName(): string
    {
        $morphClass = $this->getMorphClass();
        $moduleName = EntitiesMap::query()
            ->where('table_name', $morphClass)
            ->value('module')
        ;

        if (null === $moduleName) {
            return '';
        }

        $moduleName = Str::snake($moduleName);

        return Str::lower($moduleName);
    }

    public function registerAllMediaConversions(?Media $media = null): void
    {
        $this->registerMediaCollections();

        collect($this->mediaCollections)->each(function (MediaCollection $mediaCollection) use ($media): void {
            $actualMediaConversions = $this->mediaConversions;

            $this->mediaConversions = [];

            ($mediaCollection->mediaConversionRegistrations)($media);

            $preparedMediaConversions = collect($this->mediaConversions)
                ->each(static fn (Conversion $conversion) => $conversion->performOnCollections($mediaCollection->name))
                ->values()
                ->toArray()
            ;

            $this->mediaConversions = [
                ...(\is_array($actualMediaConversions) ? $actualMediaConversions : []),
                ...(\is_array($preparedMediaConversions) ? $preparedMediaConversions : []),
            ];
        });

        $this->registerMediaConversions($media);
    }

    public function getMediaTmpFile()
    {
        return $this->mediaTmpFile;
    }

    public function getOwnerId(): ?int
    {
        return null;
    }

    public function getMediaDefaultReplacements(): array
    {
        return [];
    }

    public function getMediaCustomRule(MediaCollectionEnum $collectionEnum): ?MediaCustomRule
    {
        return null;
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
}
