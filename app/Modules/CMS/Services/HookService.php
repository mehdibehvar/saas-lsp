<?php

namespace App\Modules\CMS\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\DTOs\HookDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;

class HookService
{
    public function __construct(
        private HookDTO $hookDTO)
    {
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
        $banner = $this->addBannerAttachments();

        $data = [
            'title_fa' => $this->hookDTO->getTitleFa(),
            'title_en' => $this->hookDTO->getTitleEn(),
            'slug' => $this->hookDTO->getSlug(),
            'persona_ids' => $this->hookDTO->getPersonaIDs(),
            'status' => $this->hookDTO->getStatus(),
            'description' => $this->hookDTO->getDescription(),
            'file' => $file->url,
            'banner' => $banner->url,
        ];

        $hook = Hook::query()->create($data);
        $hook->attachments()->sync($file);
        $hook->attachments()->sync($banner);

        $this->syncTerms();

        event((new HookCreated($hook, UserService::user())));

        return $hook;
    }

    private function updateHook(): Hook
    {
        $hook = Hook::query()->where('id', $this->hookDTO->getHookId())->first();
        $data = $this->hookDTO->toArray();
        $data['file'] = !is_null($this->hookDTO->getFile()) ? $this->hookDTO->getFile() : $hook->file;
        $data['banner'] = !is_null($this->hookDTO->getBanner()) ? $this->hookDTO->getBanner() : $hook->banner;
        $hook->update($data);
        $this->addHookAttachments($hook);
        $this->syncTerms();

        event(new HookUpdated($hook, UserService::user()));

        return Hook::find($this->hookDTO->getHookId());
    }

    private function addFileAttachment(): ?Attachment
    {
        if (!$this->hookDTO->getFile()) {
            return null;
        }

        $file = json_decode($this->hookDTO->getFile(), true);
        return Attachment::createOrUpdate($file);
    }


    private function addBannerAttachments(): ?Attachment
    {
        if (!$this->hookDTO->getBanner()) {
            return null;
        }

        $banner = json_decode($this->hookDTO->getBanner(), true);
        return Attachment::createOrUpdate($banner);
    }

    private function syncTerms()
    {

    }
}
