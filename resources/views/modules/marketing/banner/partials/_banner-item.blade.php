<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $banner->title }}</span>
            </div>
        </div>
        <div class="list-col align-items-end">
            @if($banner->is_active)
                <span class="badge-success-light w-md-100 w-fit">
                    <span class="d-none d-md-inline">فعال</span>
                </span>
            @else
                <span class="badge-danger-light w-md-100 w-fit">
                    <span class="d-none d-md-inline">غیرفعال</span>
                </span>
            @endif
        </div>
        <a href="{{ get_media_url($banner->main_image) }}" class="row-icon btn-circle sm si-file-download" target="_blank"></a>
        <a href="{{ safe_route('marketing.banner.edit', $banner->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <a class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ safe_route('marketing.banner.delete', $banner->id) }}","header":"حذف بنر","message":"آیا قصد دارید این بنر را حذف کنید؟","btn":"بستن"}'>
        </a>
    </div>
</div>
