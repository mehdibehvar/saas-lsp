<form method="POST" data-jsc="ajax-form" data-after-success="refresh" enctype="multipart/form-data"
      action="{{ $metadata ? url('api/v1/marketing/page-meta/'.$metadata->id.'/edit') : url('api/v1/marketing/page-meta/add') }}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="route_name" value="{{ $route_name }}">
    <input type="hidden" name="entity_type" value="{{ $entity_type }}">
    <input type="hidden" name="entity_id" value="{{ $entity_id }}">
    <input type="hidden" name="meta_type" value="{{ $meta_type }}">
    <input type="hidden" name="meta_key" value="{{ $key }}">
    <div class="page-editor-card">
        <div class="header">
            <i class="page-editor-icon-edit"></i>
            <span>ویرایش آیتم</span>
            <i class="page-editor-icon-cross close"></i>
        </div>
        <div class="content">
            <div class="row">
                @relativeInclude('form-types.'.$meta_type)
            </div>
        </div>
        <div class="footer">
            <button class="page-editor-btn px-5">ذخیره</button>
        </div>
    </div>
</form>
