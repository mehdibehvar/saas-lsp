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

namespace App\Core\Media\Providers;

use App\Core\Media\Commands\CalculateMediaDurationCommand;
use App\Core\Media\Commands\MoveCkeditorMediaCommand;
use App\Core\Media\Commands\MoveFilesFromAttachmentToMediaCommand;
use App\Core\Media\Commands\RollbackMoveFilesFromAttachmentToMediaCommand;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Repositories\Contracts\MediaRepository;
use App\Core\Media\Repositories\MediaLibraryRepository;
use App\Core\Media\Services\Contracts\MediaConfigService;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Services\Contracts\Security\Cleaners\ExifDataCleanerService;
use App\Core\Media\Services\Contracts\Security\Cleaners\RandomPixelCleanerService;
use App\Core\Media\Services\Contracts\Security\Cleaners\SVGCleanerService;
use App\Core\Media\Services\Contracts\Security\FileSecurityCleanerServiceContract;
use App\Core\Media\Services\Contracts\Security\FileSecurityManagerContract;
use App\Core\Media\Services\Contracts\Security\FileSecurityServiceContract;
use App\Core\Media\Services\Contracts\Security\FileSecurityValidatorServiceContract;
use App\Core\Media\Services\Contracts\Security\Validators\AMWScannerValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\CheckMagicTypeValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\ConvertToPBMValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\DoubleExtensionValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\GenerateByImagickValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\GetImageSizeValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\IsUploadedFileValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\NullByteInFileNameValidatorService;
use App\Core\Media\Services\MediaLibrary\MediaLibraryConfigServiceManager;
use App\Core\Media\Services\MediaLibrary\MediaLibraryServiceManager;
use App\Core\Media\Services\Security\Cleaners\ExifDataCleaner;
use App\Core\Media\Services\Security\Cleaners\RandomPixelCleaner;
use App\Core\Media\Services\Security\Cleaners\SVGCleaner;
use App\Core\Media\Services\Security\FileSecurityCleanerService;
use App\Core\Media\Services\Security\FileSecurityManager;
use App\Core\Media\Services\Security\FileSecurityService;
use App\Core\Media\Services\Security\FileSecurityValidatorService;
use App\Core\Media\Services\Security\Validators\AMWScannerValidator;
use App\Core\Media\Services\Security\Validators\CheckMagicTypeValidator;
use App\Core\Media\Services\Security\Validators\ConvertToPBMValidator;
use App\Core\Media\Services\Security\Validators\DoubleExtensionValidator;
use App\Core\Media\Services\Security\Validators\GenerateByImagickValidator;
use App\Core\Media\Services\Security\Validators\GetImageSizeValidator;
use App\Core\Media\Services\Security\Validators\IsUploadedFileValidator;
use App\Core\Media\Services\Security\Validators\NullByteInFileNameValidator;
use App\Core\Media\Utilities\Contracts\MediaTimeLoggerService;
use App\Core\Media\Utilities\MediaTimeLogger;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class MediaServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Media';

    public function boot(): void
    {
        $this->loadMigrationsFrom(core_path('Media/Database/Migrations'));

        $this->commands(
            MoveCkeditorMediaCommand::class,
            MoveFilesFromAttachmentToMediaCommand::class,
            RollbackMoveFilesFromAttachmentToMediaCommand::class,
            CalculateMediaDurationCommand::class
        );

        OneTimeOperationManager::loadOperationsFrom(core_path('Media/OneTimeOperations'));
    }

    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(EventServiceProvider::class);
        $this->app->singleton(MediaTimeLogger::class, function () {
            return MediaTimeLogger::getInstance();
        });

        // Media
        $this->app->bind(MediaRepository::class, MediaLibraryRepository::class);
        $this->app->bind(MediaService::class, MediaLibraryServiceManager::class);
        $this->app->bind(MediaConfigService::class, MediaLibraryConfigServiceManager::class);
        $this->app->bind(MediaEntityContract::class, MediaLibrary::class);

        // Security
        $this->app->bind(FileSecurityServiceContract::class, FileSecurityService::class);
        $this->app->bind(FileSecurityManagerContract::class, FileSecurityManager::class);
        $this->app->bind(FileSecurityCleanerServiceContract::class, FileSecurityCleanerService::class);
        $this->app->bind(FileSecurityValidatorServiceContract::class, FileSecurityValidatorService::class);
        $this->app->bind('file.security', static function ($app) {
            return new FileSecurityService();
        });

        // Validators
        $this->app->bind(IsUploadedFileValidatorService::class, IsUploadedFileValidator::class);
        $this->app->bind(AMWScannerValidatorService::class, AMWScannerValidator::class);
        $this->app->bind(DoubleExtensionValidatorService::class, DoubleExtensionValidator::class);
        $this->app->bind(GetImageSizeValidatorService::class, GetImageSizeValidator::class);
        $this->app->bind(CheckMagicTypeValidatorService::class, CheckMagicTypeValidator::class);
        $this->app->bind(NullByteInFileNameValidatorService::class, NullByteInFileNameValidator::class);
        $this->app->bind(GenerateByImagickValidatorService::class, GenerateByImagickValidator::class);
        $this->app->bind(ConvertToPBMValidatorService::class, ConvertToPBMValidator::class);
        $this->app->bind(ExifDataCleanerService::class, ExifDataCleaner::class);
        $this->app->bind(SVGCleanerService::class, SVGCleaner::class);
        $this->app->bind(RandomPixelCleanerService::class, RandomPixelCleaner::class);
    }
}
