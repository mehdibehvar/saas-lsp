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

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Services\LinkShortener\LinkShortenerManager;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Modules\CMS\Entities\Hook;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('core_shortlinks', static function (Blueprint $table): void {
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $indexesFound = $sm->listTableIndexes('core_shortlinks');
            if(!array_key_exists('core_shortlinks_short_url_index', $indexesFound))
            {
                $table->index('short_url');
            }
        });

        Schema::table('cms_hooks', function (Blueprint $table): void {
            $linkShortenerManager = new LinkShortenerManager();
            $shortLink            = new LinkShortener($linkShortenerManager);
            $landingUrl           = \App\Core\Platform\Entities\Setting::query()->where('key', 'hook_url_variabled')->first()->value;
            $hookInputs           = config('cms.hook-landing-fields');
            Hook::query()->chunkById(100, function ($hooks) use ($landingUrl, $shortLink, $hookInputs): void {
                foreach ($hooks as $hook) {
                    $this->createShortLinkForHookSlug($hook, $landingUrl, $shortLink);
                    $this->createShortLinkForHookFile($hook, $shortLink);

                    $hook->update([
                        'fields' => [
                            'inputs' => [
                                'fullname' => [
                                    'label'  => $hookInputs['fullname']['label'],
                                    'type'   => 'text',
                                    'name'   => 'fullname',
                                    'active' => true,
                                    'class'  =>  '',
                                ],
                                'email' => [
                                    'label'  => $hookInputs['email']['label'],
                                    'type'   => 'text',
                                    'name'   => 'email',
                                    'active' => true,
                                    'class'  => 'ltr',
                                ],
                                'mobile' => [
                                    'label'  => $hookInputs['mobile']['label'],
                                    'type'   => 'text',
                                    'name'   => 'mobile',
                                    'active' => true,
                                    'class'  => 'ltr',
                                ],
                            ],
                            'conditions' => [
                                'required_login'     => true,
                                'hook_download_type' => 'sendable',
                            ],
                        ]
                    ]);
                }
            });

            $table->foreign('landing_short_url')->on('core_shortlinks')->references('short_url')->cascadeOnDelete();
            $table->foreign('download_short_url')->on('core_shortlinks')->references('short_url')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cms_hooks', static function (Blueprint $table): void {
        });
    }

    private function createShortLinkForHookSlug(Hook $hook, $landingUrl, LinkShortener $linkShortener): bool
    {
        if (EntitiesUtility::haveShortLink($hook)) {
            return false;
        }
        $url           = str_replace('{{slug}}', $hook->slug, $landingUrl);
        $defaultDomain = DomainUtility::getDefault();
        $data          = (new LinkData($url))
            ->setSlug($hook->slug)
            ->setEntityType('cms_hooks')
            ->setEntityId($hook->getKey())
            ->setDomainId($defaultDomain?->id)
        ;
        $shortLink = $linkShortener->createAndSkipDuplicateSlug($data);
        if (!$shortLink) {
            $this->createShortLinkForHookSlug($hook, $landingUrl, $linkShortener);
        }

        return $hook->update([
            'landing_short_url' => $shortLink->short_url,
        ]);
    }

    private function createShortLinkForHookFile(Hook $hook, LinkShortener $linkShortener): bool
    {
        $defaultDomain   = DomainUtility::getDefault();
        $url             = route('cms.hook.download', $hook->id);
        $shortLinkExists = ShortLink::query()->where('url', $url)->exists();
        if ($shortLinkExists) {
            return false;
        }

        $data = (new LinkData($url))
            ->setEntityType($hook->getMorphClass())
            ->setEntityId($hook->getKey())
            ->setDomainId($defaultDomain?->id)
        ;

        $shortLink = $linkShortener->createAndSkipDuplicateSlug($data);
        if (!$shortLink) {
            $this->createShortLinkForHookFile($hook, $linkShortener);
        }

        return $hook->update([
            'download_short_url' => $shortLink->short_url,
        ]);
    }
};
