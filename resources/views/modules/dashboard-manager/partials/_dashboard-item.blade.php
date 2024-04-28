<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col sm">
                <span class="title">{{ $dashboard->name_fa }}</span>
                <span class="subtitle">{{ $dashboard->name_en }}</span>
            </div>
            <div class="list-col md">{{ implode('، ', array_column($dashboard->allowedRoles()->toArray(), 'name_fa')) }}</div>
            <div class="list-col md d-flex flex-row">
                @foreach($dashboard->allowedUsers() as $user)
                    <span class="d-inline-block" data-jsc="copy" data-value="{{ $user->email }}"
                          data-tooltip="{{ $user->email }}">{{ $user->display_name }}{{ !$loop->last ? ', ' : '' }}</span>
                @endforeach
            </div>
            <div class="list-col sm text-{{ $dashboard->is_active ? 'success' : 'danger' }}">
                {{ $dashboard->is_active ? 'فعال' : 'غیرفعال' }}
            </div>
        </div>
        <a href="{{ safe_route('dashboard.screen', $dashboard->slug) }}" target="_blank" class="row-icon ha-show btn-circle sm si-eye"></a>
        <a href="{{ safe_route('dashboard.manager.edit', $dashboard->id) }}" class="row-icon ha-show btn-circle sm si-edit-3"></a>
        <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ safe_route('dashboard.manager.delete', $dashboard->id) }}","backurl":"{{ safe_route('dashboard.manager.list') }}","header":"حذف پرسونا","message":"آیا قصد دارید این داشبورد را حذف کنید؟","btn":"حذف"}'></a>
    </div>
</div>
