<div class="dash-sidebar accordions">
    <div class="header">
        <i class="btn-circle sidebar-toggle si-menu-r" onclick="$('body').toggleClass('sidebar-expanded')"></i>
        <a href="" class="navbar-brand"></a>
    </div>
    @foreach(routes() as $menuTitle => $subMenus)
        @php($item = modules($menuTitle))
        @if($menuTitle == 'platform' and !auth()->user()->hasPosition('platform_owner'))
            @continue
        @endif
        <div
            class="accordion @if(
                                !request()->has('module') && !request()->has('menu') && request()->segment(1) == ($menuTitle ?? '') ||
                                request()->get('module') == ($menuTitle ?? '') ||
                                request()->get('menu') == ($menuTitle ?? '') ||
                                ($item && $item->is_expanded)) expanded @endif">
            <!-- expanded -->
            @if(has_access('menu', $menuTitle) && !is_null($item) && $item->is_active)

                <div class="label">
                    <i class="icon {{ FAKER('icon').'-r' }}"></i>
                    <span class="text"><?= $item->name_fa ?></span>
                </div>

                @foreach($subMenus as $menu)
                    @if(!isset($menu['url']))
                        @continue;
                    @endif

                    @isset($menu['sub_module'])
                        @if(is_null(modules($menu['sub_module'])) || ! modules($menu['sub_module'])->is_active)
                            @continue;
                        @endif
                    @endisset

                    @isset($menu['min_access'])
                        @if(! has_min_access($menu['min_access'], ($menu['sub_module'] ?? $menuTitle)))
                            @continue;
                        @endif
                    @endif

{{--                        <?php--}}
{{--                        print_r($menu['min_access']);--}}
{{--                        print_r(($menu['sub_module'] ?? $menuTitle));--}}
{{--                        print_r(($menu['sub_module'] ?? ''));--}}
{{--                        print_r($menuTitle);--}}
{{--                        print_r(has_min_access($menu['min_access'], $menu['sub_module'] ?? $menuTitle));--}}
{{--                        die;--}}
{{--                        ?>--}}
                    <a href="<?=$menu['url'] ?>"
                       @if(
                            request()->fullUrl() == $menu['url'] ||
                            ((request()->get('module') == $menuTitle || request()->get('menu') == $menuTitle) && request()->url() == strtok($menu['url'], '?')) ||
                            (!request()->has('module') && !request()->has('menu') && request()->url() == strtok($menu['url'], '?'))
                       )
                           class="active"
                        @endif ><i
                            class="icon <?=$menu['icon'] ?>"></i>
                        <span class="text"><?= $menu['title'] ?></span>
                    </a>
                @endforeach

            @endif
            {{--            @endif--}}
        </div>
    @endforeach
</div>
