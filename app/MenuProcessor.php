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

namespace App;

class MenuProcessor
{
    private static ?MenuProcessor $instance = null;

    private array $filteredMenus = [];

    private array $menus;

    private array $activeModules;

    private MenuService $menuService;

    private function __construct(MenuService $menuService)
    {
        $this->menuService   = $menuService;
        $this->menus         = $this->menuService->getMenus();
        $this->activeModules = $this->menuService->getActiveModules();
        $this->processMenus();
    }

    public static function getInstance(MenuService $menuService): self
    {
        if (null === self::$instance) {
            self::$instance = new self($menuService);
        }

        return self::$instance;
    }

    public function getFilteredMenus(): array
    {
        return $this->filteredMenus;
    }

    private function processMenus(): void
    {
        $filteredMenus = [];
        $isExpand      = false;

        foreach ($this->menus as $menu) {
            if (!isset($this->activeModules[$menu['module']])) {
                continue;
            }
            list($filteredSubMenus, $isMenuExpand) = $this->menuService->processSubMenus($menu['sub_menus'], $this->activeModules);
            $isExpand                              = $isExpand || $isMenuExpand;

            if (!empty($filteredSubMenus)) {
                $filteredMenus[] = array_merge($menu, [
                    'sub_menus'        => $filteredSubMenus,
                    'is_menu_expanded' => $isMenuExpand,
                ]);
            }
        }

        if (!$isExpand) {
            $filteredMenus = $this->menuService->expandDefaultMenu($filteredMenus, $this->activeModules);
        }

        $this->filteredMenus = array_filter($filteredMenus);
    }
}
