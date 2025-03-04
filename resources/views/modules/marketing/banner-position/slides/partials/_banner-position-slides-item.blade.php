<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col sm d-flex" style="max-width:60px">
                    <img src="{{ $bannerPositionSlide->image->url ?? '' }}" style="max-height:150px">
                </div>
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
                            <small class="subtitle">{{$bannerPositionSlide->starts_at?->human->dayMonth}} تا {{$bannerPositionSlide->ends_at?->human->dayMonth}}</small>
                        </span>
                    </div>
                </div>
            </div>

            <div class="list-col align-items-end">
                @if($bannerPositionSlide->is_active)
                    <span class="badge-success-light w-md-100 w-fit">
                    <span class="d-none d-md-inline">فعال</span>
                </span>
                @else
                    <span class="badge-danger-light w-md-100 w-fit">
                    <span class="d-none d-md-inline">غیرفعال</span>
                </span>
                @endif
            </div>
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form" data-tooltip="ویرایش"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حدف"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('marketing.banner-position.slide.delete',[ $bannerPositionSlide->id]) }}","header":"حذف وضعیت","message":"آیا قصد دارید این بنر را حذف کنید؟","btn":"حذف"}'>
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
