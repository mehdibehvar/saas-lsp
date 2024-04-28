<div class="dash-stickybar">
    @if(count($menus))
        <div class="sidebar-toggle-box">
            <i class="btn-circle sidebar-toggle si-menu-r" onclick="$('body').toggleClass('sidebar-expanded')"></i>
        </div>
    @endif
    @foreach($links as $link)
        <a href="{{ $link->url }}" {{ $link->is_external ? 'target="_blank"' : '' }}
        data-tooltip="{{ $link->title }}" class="item {{ $link->url == url()->current() ? 'active' : '' }}">
            <i class="icon {{ $link->icon_class }}"></i>
        </a>
    @endforeach
    <a href="{{ safe_route('platform.quickbar.list') }}" data-tooltip="مدیریت لینک ها" class="item mt-auto">
        <i class="icon si-edit-3-r"></i>
    </a>
</div>
