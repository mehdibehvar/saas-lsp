<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">
                <span class="title">{{ $type->name_en }}</span>
            </div>
            <div class="list-col md">
                <span class="title">{{ $type->name_fa }}</span>
            </div>
            <div class="list-col md">
                <span class="title">{{ $type->entity_name }}</span>
            </div>
        </div>
        <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
        <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ route('core.entityCustomTypes.delete', $type->id) }}","backurl":"{{ route('core.entityCustomTypes.list') }}","header":"حذف تایپ","message":"آیا قصد دارید این تایپ را حذف کنید؟","btn":"حذف"}'></a>
        <a href="{{ route('core.entityCustomTypes.edit', $type->id) }}" class="row-icon ha-show btn-circle sm si-edit-3"></a>
    </div>
    <div class="footer footinfo">
        <div class="card-inline">{!! $type->description !!}</div>
    </div>
</div>
