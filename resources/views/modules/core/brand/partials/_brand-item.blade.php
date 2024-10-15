<div class="padding-x">
    <div class="list-row  sm grid">
        <div class="content">
            <div class="scrollable">
                <img src="{{ get_media_url($brand->logo, get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::LOGO)) }}" alt="{{ get_media_url($brand->logo, get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::LOGO)) }}"
                     data-tooltip="آیدی: {{ to_persian($brand->id) }}" class="avatar lg border-radius-0">
                <div class="list-col lg">
                    <div class="d-flex">
                        <span class="title">{{ $brand->name_fa }}</span>
                        @if ($brand->is_main)
                            <span class="mx-2 badge-primary-light xs rounded">
                                برند اصلی
                            </span>
                        @endif
                    </div>
                    <span class="subtitle">{{ $brand->name_en }}</span>
                </div>
                <label class="ms-4 d-none d-sm-flex" data-tooltip="برند اصلی">
                    <form action="{{ safe_route('core.brand.api.admin.v3.brand.toggle-main', $brand->id)}}"
                          data-jsc="ajax-form-onChange" data-after-success="refresh" method="post">
                        @method('patch')
                        @csrf
                        <input type="checkbox" class="switch success" name="is_main"
                               @if($brand->is_main == 1) checked @endif>
                    </form>
                </label>
                <i class="separator"></i>
                <div class="list-col md fs-14 fw-700 text-secondary">
                    <span class="text-secondary-50">{{ $brand?->parent?->name_fa ?? 'برند والد' }}</span>
                    <span class="text-primary">{{ $brand->city?->name }}</span>
                </div>
            </div>
            <a href="{{ safe_route('core.brand.edit', $brand->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.collapse-contact-info"
                data-tooltip="اطلاعات برند"></span>
            @if (!$brand->is_main)
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                    data-modal='{"action":"{{ safe_route('core.brand.api.admin.v3.brand.delete', $brand->id) }}","method": "delete","header":"حذف برند","message":"آیا قصد دارید این برند را حذف کنید؟","btn":"حذف"}'></a>
            @endif
        </div>

        @relativeInclude('_brand-contact-info')
    </div>
</div>
