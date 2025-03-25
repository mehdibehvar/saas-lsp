<div class="nestable sortable-item"
     data-id="{{ $bannerPositionSlide->id }}"
     data-order="{{ $bannerPositionSlide->sort_order }}"
     data-route="{{ route('marketing.bannerposition.api.admin.v3.banner-position-slides.update-order') }}">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col full text-secondary-50">
                    <i class="icon si-arrows-move-2-r fs-28 item-handle"></i>
                </div>
                <span class="title md">
                     <span class="item-order p-1 fs-20 fw-700">{{ $bannerPositionSlide->sort_order }}</span>
                 </span>
                <img class="avatar lg border-radius-0" src="{{ $bannerPositionSlide->image->url ?? '' }}">
                <div class="list-col md d-flex">
                    <div class="title fw-700">
                        <span>
                            <div class="md">{{ $bannerPositionSlide->title }}</div>
                            <small class="subtitle">{{ $bannerPositionSlide->subtitle }}</small>
                        </span>
                    </div>
                </div>
                <div class="list-col sm align-items-end">
                    <div class="title fw-700">
                        <span>
                            <div class="md">بازه نمایش</div>
                            <small class="subtitle">{{$bannerPositionSlide->banner_show_time}}</small>
                        </span>
                    </div>
                </div>
            </div>

            <div class="list-col align-items-end">
                @if($bannerPositionSlide->is_active)
                    <span class="badge-success-light sm w-fit">
                    <span class="d-md-inline">فعال</span>
                </span>
                @else
                    <span class="badge-danger-light sm w-fit">
                    <span class="d-md-inline">غیرفعال</span>
                </span>
                @endif
            </div>
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form" data-tooltip="ویرایش"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حدف"
                   data-jsc="modal#action-modal"
                   data-modal='{"method":"DELETE","action":"{{ safe_route('marketing.bannerposition.api.admin.v3.banner-position-slides.delete',[$bannerPositionSlide->id]) }}","header":"حذف وضعیت","message":"آیا قصد دارید این بنر را حذف کنید؟","btn":"حذف"}'>
                </a>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                @relativeInclude('_banner-position-slides-form', [
                      'bannerPositionSlide' => $bannerPositionSlide,
                      'backUrl'  => $data['BannerPositionShowData']->result->active_slides_url,
                      'bannerPosition' => $data['BannerPositionShowData']->result ,
                      ])
            </div>
        </div>
    </div>
</div>
