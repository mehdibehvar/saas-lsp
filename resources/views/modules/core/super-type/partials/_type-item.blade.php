<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">
                <span class="title">{{ $type->name_en }}</span>
            </div>
            <div class="list-col md">
                <span class="title">{{ $type->name_fa }}</span>
            </div>
        </div>
        <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
        <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ safe_route('core.superTypes.delete', $type->id) }}","backurl":"{{ safe_route('core.superTypes.list', ['et' => request('et')]) }}","header":"حذف تایپ","message":"آیا قصد دارید این تایپ را حذف کنید؟","btn":"حذف"}'></a>
        <a href="{{ safe_route('core.superTypes.edit', ['et' => request('et'), 'superType' => $type->id]) }}" class="row-icon ha-show btn-circle sm si-edit-3"></a>
    </div>
    <div class="footer footinfo">
        <div class="card-inline">{!! $type->description !!}</div>
    </div>
</div>
