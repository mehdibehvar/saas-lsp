<div class="dash-sidebar accordions">
    <div class="header">
        <i class="btn-circle sidebar-toggle si-menu-r" onclick="$('body').toggleClass('sidebar-expanded')"></i>
        <a href="" class="navbar-brand" style="background-image: url({{ setting('logo_url') }})"></a>
    </div>
    @php($items = modules()->keyBy('slug'))
    <?php
    //Warning: This line is written to add the platform menu to the sidebar, since the menu items are among the active modules, but we don't have a module for the platform, it was created here manually.
    $menus = routes();
    if (isset($menus['platform'])) {
        $object = new stdClass();
        $object->name_fa = 'پلتفرم';
        $object->is_active = true;
        $object->is_expanded = false;
        $items['platform'] = $object;
    }
    ?>
    @foreach ($menus as $menuTitle => $subMenus)
        @php($item = $items[$menuTitle]??null)
        @if ($menuTitle == 'platform' and !auth()->user()->hasPosition('platform_owner'))
            @continue
        @endif
        <div class="accordion @if (
            (!request()->has('module') && !request()->has('menu') && request()->segment(1) == ($menuTitle ?? '')) ||
                request()->get('module') == ($menuTitle ?? '') ||
                request()->get('menu') == ($menuTitle ?? '') ||
                (!is_null($item) && $item->is_expanded)) expanded @endif">
            <!-- expanded -->
            @if (has_access('menu', $menuTitle) && !is_null($item) && $item->is_active)
                <div class="label">
                    <span class="text"><?= $item->name_fa ?></span>
                </div>

                @foreach ($subMenus as $menu)
                    @if (!isset($menu['url']))
                        @continue;
                    @endif

                    @isset($menu['sub_module'])
                        @if (isset($items[$menu['sub_module']]) && !$items[$menu['sub_module']]->is_active)
                            @continue;
                        @endif
                    @endisset

                    @isset($menu['min_access'])
                        @if (!has_min_access($menu['min_access'], $menu['sub_module'] ?? $menuTitle))
                            @continue;
                        @endif
                    @endisset

                    <a href="<?= $menu['url'] ?>" @if (request()->fullUrl() == $menu['url'] ||
                            ((request()->get('module') == $menuTitle || request()->get('menu') == $menuTitle) &&
                                request()->url() == strtok($menu['url'], '?')) ||
                            (!request()->has('module') && !request()->has('menu') && request()->url() == strtok($menu['url'], '?')))
                        class="active"
                            @endif
                    >
                        <i class="icon <?= $menu['icon'] ?>"></i>
                        <span class="text"><?= $menu['title'] ?></span>
                    </a>
                @endforeach
            @endif
        </div>
    @endforeach
</div>
