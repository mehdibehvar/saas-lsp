<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable" @if($community->children->count() > 0) onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')"@endif>
                <div class="list-col lg d-flex">
                    <div class="title fw-700">
                        <span>{!! $community->icon_code !!}</span>
                        <span>
                            <div class="md">{{ $community->name_fa }}</div>
                            <small class="subtitle">{{ $community->name_en }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
                <div class="list-col md fs-14 fw-700 {{ $community->is_active ? 'text-success' : 'text-danger' }}">{{ $community->is_active ? 'فعال' : 'غیرفعال' }}</div>
                <div class="list-col sm fw-700">{{ $community->topics_count }}</div>
            </div>
            @if($community->children->count() > 0)
                <button class="row-icon btn-circle sm si-arrow-bottom-circle"
                        onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')"></button>
            @endif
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
    @if($community->children->count() > 0)
        @foreach($community->children as $child)
            @relativeInclude('_community-item', ['community' => $child])
        @endforeach
    @endif
</div>
