<form method="POST" data-jsc="ajax-form" data-after-success="refresh" enctype="multipart/form-data"
      action="{{ $metadata ? url('api/v1/marketing/page-meta/'.$metadata->id.'/edit') : url('api/v1/marketing/page-meta/add') }}">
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
                @relativeInclude('form-types.'.$meta_type)
                <div class="col-12">
                    <button class="btn-primary px-5">ذخیره</button>
                </div>
                <div class="ajax-response"></div>
            </div>
        </div>
    </div>
</form>
