<form method="POST" data-jsc="ajax-form" data-after-success="refresh" enctype="multipart/form-data"
      action="{{ $metadata ? route('marketing.pageMeta.update', $metadata->id) : route('marketing.pageMeta.store') }}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="route_name" value="{{ $route_name }}">
    <input type="hidden" name="entity_type" value="{{ $entity_type }}">
    <input type="hidden" name="entity_id" value="{{ $entity_id }}">
    <input type="hidden" name="meta_type" value="{{ $meta_type }}">
    <input type="hidden" name="meta_key" value="{{ $key }}">

    <div class="card">
        <div class="header">
            <i class="icon si-edit-r"></i>
            <span>ویرایش آیتم</span>
            <i class="close si-close-r"></i>
        </div>
        <div class="content">
            <div class="row">
                @php($meta_type = $meta_type == \App\Modules\Marketing\PageEditor\Enums\MetaType::Richedit->value
                        ? \App\Modules\Marketing\PageEditor\Enums\MetaType::Html->value : $meta_type)
                @relativeInclude('form-types.'.$meta_type)
                <div class="col-12">
                    <button class="btn-primary px-5">ذخیره</button>
                </div>
                <div class="ajax-response"></div>
            </div>
        </div>
    </div>
</form>
