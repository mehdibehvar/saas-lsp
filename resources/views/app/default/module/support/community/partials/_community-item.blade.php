<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="info position-relative">
                <span class="title">{!! $community->icon_code !!}</span>
            </div>
            <div class="list-col full">
                <span class="title md">{{ $community->name_fa }}</span>
                <small class="subtitle">{{ $community->name_en }}</small>
            </div>
        </div>
        <div class="list-col md fs-14 {{ $community->is_active ? 'text-success' : 'text-danger' }}">{{ $community->is_active ? 'فعال' : 'غیرفعال' }}</div>
        <div class="list-col sm">{{ $community->parent->name_fa ?? '' }}</div>
        <div class="list-col sm">{{ $community->topics_count }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.info"></span>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('support.community.delete', $community->id) }}","header":"حذف جامعه","message":"آیا قصد دارید این جامعه را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش جامعه</h4>
            @relativeInclude('_community-form', ['community' => $community])
        </div>
    </div>
    <div class="footer info" style="display: none;">
        <div class="mt-3">{!! $community->description !!}</div>
    </div>
</div>
