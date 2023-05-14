<div class="dash-sidebar accordions">
    <div class="header">
        <i class="btn-circle sidebar-toggle si-menu-r" onclick="toggleClass(this, 'body', 'sidebar-expanded')"></i>
        <a href="" class="navbar-brand"></a>
    </div>
    @foreach(routes() as $menuTitle => $subMenus)
        <div
            class="accordion @if(
                                !request()->has('module') && !request()->has('menu') && request()->segment(1) == ($subMenus[0]['module'] ?? '') ||
                                request()->get('module') == ($subMenus[0]['module'] ?? '') ||
                                request()->get('menu') == ($subMenus[0]['module'] ?? '')) expanded @endif">
            <!-- expanded -->
            @if(isset($subMenus[0]['module']))
                @if(
                    has_access('menu', $subMenus[0]['module']) and
                    !is_null(modules($subMenus[0]['module'])) and
                    modules($subMenus[0]['module'])->is_active
                    )

                    <div class="label"><?= $menuTitle ?></div>

                    @foreach($subMenus as $menu)
                        @if(!isset($menu['url']))
                            @continue;
                        @endif

                        @isset($menu['sub_module'])
                            @if(! modules($menu['sub_module'])->is_active)
                                @continue;
                            @endif
                        @endif

                        @isset($menu['min_access'])
                            @if(! has_min_access($menu['min_access'], $menu['sub_module'] ?? $subMenus[0]['module']))
                                @continue;
                            @endif
                        @endif

                        <a href="<?=$menu['url'] ?>"
                           @if(request()->fullUrl() == $menu['url'] || ((request()->get('module') == $subMenus[0]['module'] || request()->get('menu') == $subMenus[0]['module']) && request()->url() == strtok($menu['url'], '?')) ) class="active" @endif ><i
                                class="icon <?=$menu['icon'] ?>"></i>
                            <span class="text"><?= $menu['title'] ?></span>
                        </a>
                    @endforeach

                @endif
            @endif
        </div>
    @endforeach
</div>
