@if(count($menus))
    <div class="dash-sidebar accordions">
        <div class="header">
            <i class="btn-circle sidebar-toggle si-menu-r" onclick="$('body').toggleClass('sidebar-expanded')"></i>
            <a href="/" class="navbar-brand" style="background-image: url({{ setting('logo_url') }})"></a>
        </div>

        @foreach ($menus as $menu)
            <div class="accordion {{$menu['is_menu_expanded']?'expanded':''}}">
                <!-- expanded -->
                <div class="label">
                    <span class="text"><?= $menu['title'] ?></span>
                </div>
                @foreach ($menu['sub_menus'] as $subMenu)
                    <a href="<?= $subMenu['url'] ?>" class="{{$subMenu['is_menu_expanded']?'active':''}}">
                        <i class="icon <?= $subMenu['icon'] ?>"></i>
                        <span class="text"><?= $subMenu['title'] ?></span>
                    </a>
                @endforeach
            </div>
        @endforeach

    </div>
@endif
