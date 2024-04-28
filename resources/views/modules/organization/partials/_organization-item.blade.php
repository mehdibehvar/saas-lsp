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
        @if($organization->type)
            <div class="list-col sm">{{ $organization->type->toPersian() }}</div>
        @endif
        <div class="list-col sm">{{ $organization->size->toPersian() }}</div>
        <div class="d-flex align-items-center">
            @if(! $organization->parent_id)
                <a class="row-icon btn-circle sm si-share" title="سازمان های زیرمجموعه"
                   href="{{ safe_route('app.organization.list', ['parent' => $organization->id]) }}"></a>
            @endif
            <a href="{{ safe_route('app.organization.resource.list', $organization->id) }}" title="منابع سازمان" class="row-icon btn-circle sm si-layers"></a>
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="{{ safe_route('app.organization.edit', $organization->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('app.organization.delete', $organization->id) }}","backurl":"{{ safe_route('app.organization.list') }}","header":"حذف سازمان","message":"آیا قصد دارید این سازمان را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            <p>{!! $organization->description ?? '' !!}</p>
        </div>
    </div>
</div>
