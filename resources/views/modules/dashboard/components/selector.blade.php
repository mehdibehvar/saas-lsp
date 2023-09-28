<section class="card-info bg-primary-10 flex-row gap-0 overflow-hidden">
    @foreach($dashboards as $dashboard)
        <div class="tab item hover-action {{ $dashboard->slug === $current ? 'active' : '' }}">
            <a href="{{ route('dashboard.screen', $dashboard->slug) }}">
                <span class="title fw-900">{{ $dashboard->name_fa }}</span>
            </a>
            <span class="ha-show">
                <a href="{{ route('dashboard.screen', $dashboard->slug) }}"
                   class="btn-circle btn-light-primary xs si-eye-r"></a>
                <a href="{{ route('dashboard.pin', $dashboard->slug) }}"
                   class="btn-circle btn-light-primary xs si-pin-r"></a>
                @if($userIsManager)
                    <a href="{{ route('dashboard.manager.edit', $dashboard->id) }}"
                       class="btn-circle btn-light-primary xs si-edit-3-r"></a>
                @endif
            </span>
        </div>
    @endforeach

    @if($userIsManager)
        <a href="{{ route('dashboard.manager.list') }}" class="btn-circle transparent si-plus-r me-auto ms-2"></a>
    @endif
</section>
