<div class="dash-sidebar accordions">
    <div class="header">
        <i class="btn-circle sidebar-toggle si-menu-r"></i>
        <a href="" class="navbar-brand"></a>
    </div>

    @foreach(routes() as $parents => $parent)
        <div class="accordion <?=Request::url() === 'your url here' ?>"><!-- expanded -->
            <div class="label"><?= $parents ?></div>
            @foreach($parent as $childs)
                <a href="<?=$childs['url'] ?>"><i class="icon <?=$childs['icon'] ?>"></i>
                    <span class="text"><?= $childs['title'] ?></span>
                </a>
            @endforeach
        </div>
    @endforeach
</div>
