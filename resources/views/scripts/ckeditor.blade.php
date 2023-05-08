<script src="{{ asset('js/plugins/ckeditor/ckeditor.js?v=1') }}"></script>
<style>
    .ck-editor__editable {
        min-height: 500px;
    }
</style>
<script>
    document.querySelectorAll('.editor').forEach(function (elm) {
        ClassicEditor
            .create(elm)
            .then(editor => {
                window.editor = editor;
            })
            .catch(error => {
                console.error( error.stack );
            });
    });
</script>
