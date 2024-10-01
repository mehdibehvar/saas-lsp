<?php

namespace App\Core\Platform\Utilities;

use App\Core\Platform\Entities\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class TabBuilder
{
    const DEFAULT_TAB_SLUG = '';

    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function buildTabs(Collection $settings, string $module, array $modules): array
    {
        $tabs = [
            self::DEFAULT_TAB_SLUG => [
                'slug' => self::DEFAULT_TAB_SLUG,
                'title' => 'تنظیمات ماژول' . ' ' . $modules[$module],
                'icon' => 'si-gear-2',
                'isActive' => !$this->request->has('tab'),            ],
        ];

        foreach ($settings as $setting) {
            $this->addTab($tabs, $setting);
        }

        return $tabs;
    }

    protected function addTab(array &$tabs, Setting $setting): void
    {
        $this->checkTabIntegrity($setting->tab);

        $tabs[$setting->tab['slug']] = [
            'slug' => $setting->tab['slug'],
            'title' => $setting->tab['title'],
            'icon' => $setting->tab['icon'] ?? 'si-gear-2',
            'isActive' => $this->request->query('tab') === $setting->tab['slug'],
        ];
    }

    protected function checkTabIntegrity(array $tab): void
    {
        isset($tab['slug']) && $tab['slug'] !== self::DEFAULT_TAB_SLUG && array_key_exists('title', $tab)
        || throw new \InvalidArgumentException("Title باید برای tab با slug '{$tab['slug']}' موجود باشد.");
    }
}
