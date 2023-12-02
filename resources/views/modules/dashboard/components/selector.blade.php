<section class="card-info bg-primary-10 flex-row gap-0 overflow-hidden">
    @foreach($dashboards as $dashboard)
        <a href="{{ route('dashboard.screen', $dashboard->slug) }}"
           class="item hover-action {{ $dashboard->slug === $currentDashboard->slug ? 'active' : '' }}">
            <span class="title fw-900">{{ $dashboard->name_fa }}</span>
            <img src="{{ Vite::asset('resources/assets/img/icons/pin.svg') }}"
                 class="js-redirect ha-show absolute-icon"
                 data-link="{{ route('dashboard.pin', $dashboard->slug) }}"
                 data-tooltip="{{ $dashboard->slug === $currentDashboard->slug ? 'پین شده' : 'پین کردن' }}">
        </a>
    @endforeach

    @if($userIsManager)
        <a href="{{ route('dashboard.manager.list') }}" data-tooltip="مدیریت داشبوردها" class="btn-circle transparent si-edit-3 me-auto ms-2"></a>
    @endif
</section>
