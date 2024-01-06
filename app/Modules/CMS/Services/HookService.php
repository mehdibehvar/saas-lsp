<?php

namespace App\Modules\CMS\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Term\Enums\TermType;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\DTOs\HookDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Enums\HookStatus;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use RuntimeException;

class HookService
{
    private array $terms = [];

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
        if (!$file) {
            throw new RuntimeException('uploading file is required');
        }

        $banner = $this->addBannerAttachments();
        if (!$banner) {
            throw new RuntimeException('uploading banner is required');
        }

        $data = $this->prepareData($file, $banner);

        $hook = Hook::query()->create($data);
        $hook->attachments()->sync([
            $file->id,
            $banner->id,
        ]);

        $this->syncTerms($hook);

        event((new HookCreated($hook, UserService::user())));

        return $hook;
    }

    private function updateHook(): Hook
    {
        $hook = Hook::query()->where('id', $this->hookDTO->getHookId())->first();
        $file = null;
        if ($this->hookDTO->getFile()) {
            $file = $this->addFileAttachment();
        }
        $banner = null;
        if ($this->hookDTO->getBanner()) {
            $banner = $this->addBannerAttachments();
        }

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

        $file = json_decode($this->hookDTO->getFile(), true);
        $file['payload'] = ['type' => 'file'];
        return Attachment::createOrUpdate($file);
    }

    private function addBannerAttachments(): ?Attachment
    {
        if (!$this->hookDTO->getBanner()) {
            return null;
        }

        $banner = json_decode($this->hookDTO->getBanner(), true);
        $banner['payload'] = ['type' => 'banner'];
        return Attachment::createOrUpdate($banner);
    }

    private function prepareData(Attachment $file = null, Attachment $banner = null): array
    {
        return [
            'title_fa' => $this->hookDTO->getTitleFa(),
            'title_en' => $this->hookDTO->getTitleEn(),
            'slug' => $this->hookDTO->getSlug(),
            'persona_ids' => $this->hookDTO->getPersonaIDs(),
            'status' => $this->hookDTO->getStatus(),
            'description' => $this->hookDTO->getDescription(),
            'file' => $file?->url ?? '',
            'banner' => $banner?->url ?? '',
            'fields' => [
                'inputs' => [
                    'fullname' => [
                        'label' => $this->hookDTO->getFullNameField()['label'] ?? '',
                        'type' => $this->hookDTO->getFullNameField()['type'] ?? '',
                        'name' => 'fullname',
                        'active' => !empty($this->hookDTO->getFullNameField()),
                        'class' => $this->hookDTO->getFullNameField()['class'] ?? '',
                    ],
                    'email' => [
                        'label' => $this->hookDTO->getEmailField()['label'] ?? '',
                        'type' => $this->hookDTO->getEmailField()['type'] ?? '',
                        'name' => 'email',
                        'active' => !empty($this->hookDTO->getEmailField()),
                        'class' => $this->hookDTO->getEmailField()['class'] ?? '',
                    ],
                    'mobile' => [
                        'label' => $this->hookDTO->getMobileField()['label'] ?? '',
                        'type' => $this->hookDTO->getMobileField()['type'] ?? '',
                        'name' => 'mobile',
                        'active' => !empty($this->hookDTO->getMobileField()),
                        'class' => $this->hookDTO->getMobileField()['class'] ?? '',
                    ],
                ],
                'conditions' => [
                    'required_login' => $this->hookDTO->getRequiredLogin()
                ],
            ],
        ];
    }

    private function syncTerms(Hook $hook): void
    {
        $categories = $this->hookDTO->getCategories();
        if (!in_array($this->hookDTO->getMainCategory(), $categories)) {
            $categories[] = $this->hookDTO->getMainCategory();
        }
        $this->prepareTerms(TermType::Category, $categories, $this->hookDTO->getMainCategory());
        $this->prepareTerms(TermType::Tag, $this->hookDTO->getTags());
        $hook->terms()->sync($this->terms);
    }

    private function prepareTerms(TermType $type, array $terms, string $mainTerm = null): void
    {
        foreach ($terms as $term) {
            $this->terms[] = [
                'term_id' => $term,
                'term_type' => $type->value,
                'is_main' => $mainTerm == $term
            ];
        }
    }
}
