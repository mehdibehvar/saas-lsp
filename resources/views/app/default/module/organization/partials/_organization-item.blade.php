{{--TODO: replace user avatar with demo--}}
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col full">
                <span class="title md">{{ $organization->name_fa }}</span>
                <small class="subtitle">
                    <img class="avatar sm d-none d-sm-inline" title="{{ $organization->owner->display_name }}"
                         src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    {{ $organization->owner->display_name }}
                </small>
            </div>
        </div>
        <div class="list-col sm">{{ $organization->slug }}</div>
        <div class="list-col sm">{{ $organization->size->toPersian() }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="{{ route('app.organization.edit', $organization->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            <p>{!! $badge->description ?? '' !!}</p>
        </div>
    </div>
</div>
