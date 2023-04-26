<div class="col-12">
    <textarea name="content" class="editor">{!! $metadata->meta_value->content ?? ($default_value ?? null) !!}</textarea>
</div>
<script>ClassicEditor
        .create(document.querySelector('.editor'), {
            licenseKey: '',
        })
        .then(editor => {
            window.editor = editor;
        })
        .catch(error => {
            console.error('Oops, something went wrong!');
            console.error('Please, report the following error on https://github.com/ckeditor/ckeditor5/issues with the build id and the error stack trace:');
            console.warn('Build id: fw95tag3enc5-8dxiimgmkatk');
            console.error(error);
        });
</script>
