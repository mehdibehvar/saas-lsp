<div class="col-12">
    <textarea name="content" class="editor">{!! $metadata->meta_value->content ?? ($default_value ?? null) !!}</textarea>
</div>
@include('AppScript::ckeditor')
