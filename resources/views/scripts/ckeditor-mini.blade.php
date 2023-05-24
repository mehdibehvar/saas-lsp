<script src="{{ asset('js/plugins/ckeditor/ckeditor-mini.js?v=5') }}"></script>
<style>
    .ck-editor__editable {
        min-height: 200px;
    }
</style>
<script>
    initCkeditorMini(
        '{{ base_storage_url() }}',
        '{{ generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()) }}',
        '{{ route('api.storeCKEditorFiles') }}',
        '{{ \Illuminate\Support\Facades\Cookie::get('token') }}'
    );
</script>
