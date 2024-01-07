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

namespace App\Modules\CMS\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Term\Enums\TermType;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\DTOs\HookDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;

class HookService
{
    private array $terms = [];

    public function __construct(
        private HookDTO $hookDTO
    ) {
    }

    public function save(): Hook
    {
        if ($this->hookDTO->getHookId()) {
            return $this->updateHook();
        }

        return $this->createHook();
    }

    private function createHook(): Hook
    {
        $file = $this->addFileAttachment();
        if (!$file) {
            throw new \RuntimeException('uploading file is required');
        }

        $banner = $this->addBannerAttachments();
        if (!$banner) {
            throw new \RuntimeException('uploading banner is required');
        }

        $data = $this->prepareData($file, $banner);

        $hook = Hook::query()->create($data);
        $hook->attachments()->sync([
            $file->id,
            $banner->id,
        ]);

        $this->syncTerms($hook);

        event(new HookCreated($hook, UserService::user()));

        return $hook;
    }

    private function updateHook(): Hook
    {
        $hook   = Hook::query()->where('id', $this->hookDTO->getHookId())->first();
        $file   = $this->updateFileIfExists();
        $banner = $this->updateBannerIfExists();

        $data = $this->prepareData($file, $file);
        $hook->update($data);

        if ($file) {
            $hook->attachments()->attach($file->id);
        }

        if ($banner) {
            $hook->attachments()->attach($banner->id);
        }

        $this->syncTerms($hook);

        event(new HookUpdated($hook, UserService::user()));

        return Hook::find($this->hookDTO->getHookId());
    }

    private function addFileAttachment(): ?Attachment
    {
        if (!$this->hookDTO->getFile()) {
            return null;
        }

        $file            = json_decode($this->hookDTO->getFile(), true);
        $file['payload'] = [
            'type' => 'file',
        ];

        return Attachment::createOrUpdate($file);
    }

    private function updateFileIfExists(): ?Attachment
    {
        $file = null;
        if ($this->hookDTO->getFile()) {
            $file = $this->addFileAttachment();
        }

        return $file;
    }

    private function updateBannerIfExists(): ?Attachment
    {
        $banner = null;
        if ($this->hookDTO->getBanner()) {
            $banner = $this->addBannerAttachments();
        }

        return $banner;
    }

    private function addBannerAttachments(): ?Attachment
    {
        if (!$this->hookDTO->getBanner()) {
            return null;
        }

        $banner            = json_decode($this->hookDTO->getBanner(), true);
        $banner['payload'] = [
            'type' => 'banner',
        ];

        return Attachment::createOrUpdate($banner);
    }

    private function prepareData(Attachment $file = null, Attachment $banner = null): array
    {
        return [
            'title_fa'    => $this->hookDTO->getTitleFa(),
            'title_en'    => $this->hookDTO->getTitleEn(),
            'slug'        => $this->hookDTO->getSlug(),
            'persona_ids' => $this->hookDTO->getPersonaIDs(),
            'status'      => $this->hookDTO->getStatus(),
            'description' => $this->hookDTO->getDescription(),
            'file'        => $file?->url   ?? '',
            'banner'      => $banner?->url ?? '',
            'fields'      => [
                'inputs'     => $this->hookDTO->getInputs(),
                'conditions' => $this->hookDTO->getConditions(),
            ],
        ];
    }

    private function syncTerms(Hook $hook): void
    {
        $categories = $this->hookDTO->getCategories();
        if (!\in_array($this->hookDTO->getMainCategory(), $categories, true)) {
            $categories[] = $this->hookDTO->getMainCategory();
        }
        $this->prepareTerms(TermType::Category, $categories, $this->hookDTO->getMainCategory());
        $this->prepareTerms(TermType::Tag, $this->hookDTO->getTags());

        $hook->terms()->sync($this->terms);
    }

    private function prepareTerms(TermType $type, array $terms, int $mainTerm = null): void
    {
        foreach ($terms as $term) {
            $this->terms[] = [
                'term_id'   => $term,
                'term_type' => $type->value,
                'is_main'   => $mainTerm === $term,
            ];
        }
    }
}
