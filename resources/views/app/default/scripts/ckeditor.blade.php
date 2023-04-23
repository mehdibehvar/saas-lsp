<script src="{{ asset('app/default/js/plugins/ckeditor/ckeditor.js?v=1') }}"></script>
<style>
    .ck-editor__editable {
        min-height: 500px;
    }
</style>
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
