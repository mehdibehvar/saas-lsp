<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
                 alt="{{ $log->user->display_name }}">
            <div class="list-col md">
                <span class="title">{{ $log->user->display_name }}</span>
            </div>
            <div class="list-col xl">
                <span class="title">{!! $log->normalizeAnswer() !!}</span>
                <span class="text-secondary-70 fa-number"></span>
            </div>
        </div>
        <div class="list-col sm fs-14 {{ $log->status->toClass() }}">{{ $log->status->toPersian() }}</div>
        <div class="list-col sm fs-14">{{ $log->point }}</div>
        <div class="list-col sm fs-14">{{ verta($log->created_at)->format('Y-m-d h:i:s') }}</div>
    </div>
</div>
