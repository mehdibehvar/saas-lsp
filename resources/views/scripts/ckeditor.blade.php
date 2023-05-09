<script src="{{ asset('js/plugins/ckeditor/ckeditor.js?v=1') }}"></script>
<style>
    .ck-editor__editable {
        min-height: 500px;
    }
</style>
<script>
    const uploaderApiKey = '{{ generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()) }}';
    document.querySelectorAll('.editor').forEach(function (elm) {
        ClassicEditor
            .create(elm, {
                extraPlugins: [CKEditorUploadAdapterPlugin/*, lineutils, clipboard, widgetselection, widget, html5video*/],
                image: {
                    upload: {
                        types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg']
                    }
                }
            })
            .then(editor => {
                window.editor = editor;
            })
            .catch(error => {
                console.error(error.stack);
            });
    });
</script>
