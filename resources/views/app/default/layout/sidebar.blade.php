<div class="dash-sidebar accordions">
    <div class="header">
        <i class="btn-circle sidebar-toggle si-menu-r"></i>
        <a href="" class="navbar-brand"></a>
    </div>

    @foreach(routes() as $menuTitle => $subMenus)
        <div class="accordion"><!-- expanded -->
            @if(isset($subMenus[0]['module']))
                @if(!is_null(modules($subMenus[0]['module'])) and modules($subMenus[0]['module'])->is_active)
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

                        <a href="<?=$menu['url'] ?>"><i class="icon <?=$menu['icon'] ?>"></i>
                            <span class="text"><?= $menu['title'] ?></span>
                        </a>
                    @endforeach

                @endif
            @endif
        </div>
    @endforeach
</div>
