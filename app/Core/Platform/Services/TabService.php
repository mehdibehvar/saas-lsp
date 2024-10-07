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

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class TabService
{
    public const DEFAULT_TAB_SLUG = 'default';

    public const DEFAULT_TAB_ICON = 'si-gear-2';

    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function buildTabs(Collection $settings, string $module, array $modules): array
    {
        $tabs = $this->initializeDefaultTab($module, $modules);

        foreach ($settings as $setting) {
            $this->addTab($tabs, $setting);
        }

        return $tabs;
    }

    /**
     * Initializes the default tab.
     */
    protected function initializeDefaultTab(string $module, array $modules): array
    {
        $activeTab = $this->request->query('tab', self::DEFAULT_TAB_SLUG);

        return [
            self::DEFAULT_TAB_SLUG => [
                'slug'     => self::DEFAULT_TAB_SLUG,
                'title'    => 'تنظیمات ماژول ' . $modules[$module],
                'icon'     => self::DEFAULT_TAB_ICON,
                'isActive' => self::DEFAULT_TAB_SLUG === $activeTab,
            ],
        ];
    }

    /**
     * Adds a tab based on the given setting.
     */
    protected function addTab(array &$tabs, Setting $setting): void
    {
        if (!isset($setting->tab) || !\is_array($setting->tab)) {
            return;
        }

        $this->checkTabIntegrity($setting->tab);

        $tabs[$setting->tab['slug']] = [
            'slug'     => $setting->tab['slug'],
            'title'    => $setting->tab['title'],
            'icon'     => $setting->tab['icon'] ?? self::DEFAULT_TAB_ICON,
            'isActive' => $this->request->query('tab') === $setting->tab['slug'],
        ];
    }

    protected function checkTabIntegrity(array $tab): void
    {
        if (!isset($tab['slug']) || self::DEFAULT_TAB_SLUG === $tab['slug']) {
            throw new \InvalidArgumentException('Slug باید معتبر باشد.');
        }

        if (!\array_key_exists('title', $tab)) {
            throw new \InvalidArgumentException("Title باید برای tab با slug '{$tab['slug']}' موجود باشد.");
        }
    }
}
