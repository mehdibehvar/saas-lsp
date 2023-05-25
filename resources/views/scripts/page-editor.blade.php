<style>
    .ck-editor__editable {
        min-height: 350px;
    }
</style>
<script src="{{ asset('js/plugins/ckeditor/ckeditor.js?v=4') }}"></script>
<script src="{{ asset('js/page-editor.js') }}"></script>
{{--<script>
    initCkeditor(
        '{{ config('filesystems.disks.uploader.base_url') }}',
        '{{ generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()) }}',
        '{{ route('api.storeCKEditorFiles') }}',
        '{{ $_COOKIE['token'] }}'
    );
</script>--}}
