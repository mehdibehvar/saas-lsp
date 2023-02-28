{{--TODO: replace user avatar with demo--}}
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img src="{{ Storage::url($organization->logo_url) }}" alt="{{ $organization->name_fa }}">
            <div class="list-col full">
                <span class="title md">{{ $organization->name_fa }}</span>
                <small class="subtitle">{{ $organization->name_en }}</small>
            </div>
        </div>
        <div class="list-col sm">{{ $organization->owner->display_name }}</div>
        <div class="list-col sm">{{ $organization->size->toPersian() }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            @if(! $organization->parent_id)
                <a class="row-icon sm si-share" title="سازمان های زیرمجموعه"
                   href="{{ route('app.organization.list', ['parent' => $organization->id]) }}"></a>
            @endif
            <a href="{{ route('app.organization.edit', $organization->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            <p>{!! $organization->description ?? '' !!}</p>
        </div>
    </div>
</div>
