<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col">
                    <img style="width: 120px;" src="{{ $certificationTemplate->media->url }}" alt="{{ $certificationTemplate->title }}">
                </div>
                <i class="separator"></i>
                <div class="list-col">
                    {{ $certificationTemplate->title }}
                    <small>آخرین ویرایش در {{$certificationTemplate->updated_at->jalali->human}}</small>
                </div>
            </div>
            <a href="{{ safe_route('lms.product.certification_template.edit', [$certificationTemplate->id]) }}"
               class="row-icon btn-circle sm si-edit d-none d-md-flex" data-tooltip="ویرایش"></a>
        </div>
    </div>
</div>
