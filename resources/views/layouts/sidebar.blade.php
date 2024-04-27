@if(count($menus))
    <div class="dash-sidebar accordions">
        <div class="header">
            <i class="btn-circle sidebar-toggle si-menu-r" onclick="$('body').toggleClass('sidebar-expanded')"></i>
            <a href="" class="navbar-brand" style="background-image: url({{ setting('logo_url') }})"></a>
        </div>

        @foreach ($menus as $menuTitle => $menuData)
            <div class="accordion {{$menuData['item']['is_menu_expanded']?'expanded':''}}">
                <!-- expanded -->
                <div class="label">
                    <span class="text"><?= $menuData['item']['name_fa'] ?></span>
                </div>
                @foreach ($menuData['sub_menus'] as $menu)
                    <a href="<?= $menu['url'] ?>" class="{{$menu['is_menu_expanded']?'active':''}}">
                        <i class="icon <?= $menu['icon'] ?>"></i>
                        <span class="text"><?= $menu['title'] ?></span>
                    </a>
                @endforeach
            </div>
        @endforeach

    </div>
@endif
