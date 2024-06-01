@isset($tabs)
    @foreach($tabs as $tab)
        <div class="item {{ (isset($tab['isActive']) && $tab['isActive']) || (isset($tab['tab']) && $tab['tab'] == request('tab')) ? 'active' : '' }}">
            <i class="icon si-gear-2"></i>
            <div class="text">
                <span class="title">{{ $tab['title'] ?? '' }}</span>
            </div>
        </div>
    @endforeach
@else
    <div class="item {{ isset($isActive) && $isActive ? 'active' : '' }}">
        <i class="icon si-gear-2"></i>
        <div class="text">
            <span class="title">تنظیمات ماژول {{ $modules[$module] ?? '' }}</span>
        </div>
    </div>
@endif


