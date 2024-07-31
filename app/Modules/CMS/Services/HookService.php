<?php

declare(strict_types=1);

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

namespace App\Modules\CMS\Services;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\CMS\DTOs\HookDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class HookService
{
    private MediaService $mediaService;

    public function __construct(
        private HookDTO        $hookDTO,
        private TermRepository $termRepository
    ) {
        $this->mediaService = resolve(MediaService::class);
    }

    public function save(): ?Hook
    {
        if ($this->hookDTO->getHookId()) {
            return $this->updateHook();
        }

        return $this->createHook();
    }

    private function createHook(): Hook
    {
        //        $file = $this->addFileAttachment();
        //        if (!$file) {
        //            throw HookApplicationException::fileAttachmentIsRequired();
        //        }

        //        $banner = $this->addBannerAttachments();
        //        if (!$banner) {
        //            throw HookApplicationException::bannerAttachmentIsRequired();
        //        }

        $hook = null;
        DB::transaction(function () use (&$hook) {
            $data = $this->prepareData();

            $hook = Hook::query()->create($data);
            //            $hook->attachments()->sync([
            //                $file->id,
            //                $banner->id,
            //            ]);

            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId  : $this->hookDTO->getUniqueId(),
                entityId  : $hook->id,
                entityType: $hook->getMorphClass(),
            ));

            $this->termRepository->syncTerms($hook, $this->hookDTO->getTags(), $this->hookDTO->getCategories(), $this->hookDTO->getMainCategory());

            event(new HookCreated($hook, Auth::user()));
        });

        return $hook;
    }

    private function updateHook(): ?Hook
    {
        $hook = Hook::query()->where('id', $this->hookDTO->getHookId())->first();
        //        $file   = $this->updateFile($hook);
        //        $banner = $this->updateBanner($hook);
        $data = $this->prepareData();
        $hook->update($data);

        //        $hook->attachments()->sync([$file->id, $banner->id]);

        $this->termRepository->syncTerms($hook, $this->hookDTO->getTags(), $this->hookDTO->getCategories(), $this->hookDTO->getMainCategory());

        event(new HookUpdated($hook, Auth::user()));

        return Hook::find($this->hookDTO->getHookId());
    }

    //    private function updateFile(Hook $hook): Attachment
    //    {
    //        $file = $hook->attachments()->whereJsonContains('payload->type', 'file')->first();
    //        if ($this->hookDTO->getFile()) {
    //            $file = $this->addFileAttachment();
    //        }
    //
    //        if (!$file) {
    //            throw HookApplicationException::fileAttachmentIsRequired();
    //        }
    //
    //        return $file;
    //    }
    //
    //    private function updateBanner(Hook $hook): Attachment
    //    {
    //        $banner = $hook->attachments()->whereJsonContains('payload->type', 'banner')->first();
    //        if ($this->hookDTO->getBanner()) {
    //            $banner = $this->addBannerAttachments();
    //        }
    //
    //        if (!$banner) {
    //            throw HookApplicationException::bannerAttachmentIsRequired();
    //        }
    //
    //        return $banner;
    //    }

    //    private function addFileAttachment(): ?Attachment
    //    {
    //        if (!$this->hookDTO->getFile()) {
    //            return null;
    //        }
    //
    //        $file            = json_decode($this->hookDTO->getFile(), true);
    //        $file['payload'] = [
    //            'type' => 'file',
    //        ];
    //
    //        return Attachment::createOrUpdate($file);
    //    }
    //
    //    private function addBannerAttachments(): ?Attachment
    //    {
    //        if (!$this->hookDTO->getBanner()) {
    //            return null;
    //        }
    //
    //        $banner            = json_decode($this->hookDTO->getBanner(), true);
    //        $banner['payload'] = [
    //            'type' => 'banner',
    //        ];
    //
    //        return Attachment::createOrUpdate($banner);
    //    }

    private function prepareData(): array
    {
        return [
            'title_fa' => $this->hookDTO->getTitleFa(),
            'title_en' => $this->hookDTO->getTitleEn(),
            'slug' => $this->hookDTO->getSlug(),
            'persona_id' => $this->hookDTO->getPersonaID(),
            'status' => $this->hookDTO->getStatus(),
            'description' => $this->hookDTO->getDescription(),
            'short_description' => $this->hookDTO->getShortDescription(),
            //  'file'        => $fileUri,
            //  'banner'      => $bannerUri,
            'fields' => [
                'inputs' => $this->hookDTO->getInputs(),
                'conditions' => $this->hookDTO->getConditions(),
            ],
        ];
    }
}
