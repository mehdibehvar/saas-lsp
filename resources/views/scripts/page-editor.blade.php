<meta name="updateFormUrl" content="{{ url('api/v1/marketing/page-meta/updateForm') }}">
<meta name="route_name" content="{{ Route::current()->getName() }}">
<meta name="entity_id" content="">
<meta name="entity_type" content="">

<meta name="uploader_base_url" content="{{ base_storage_url() }}">
<meta name="storage_jwt_token" content="{{ generateStorageJWTToken(auth()->id()) }}">
<meta name="attachment_storage_url" content="{{ url('api/v1/core/file-manager/storeCKEditorFiles') }}">
<meta name="user_token" content="{{ \Illuminate\Support\Facades\Cookie::get('token') }}">

<script src="{{ asset('js/plugins/ckeditor/ckeditor.js?v=4') }}"></script>
<script src="{{ asset('js/page-editor.js') }}"></script>

<div class="modal" id="modal-editor"></div>
<style>
    .ck-editor__editable {
        min-height: 350px;
    }

    .data-e {
        position: relative;
    }

    .data-e {
        position: absolute;
        top: 0;
        left: 0;
        cursor: pointer;
        background: #aaa;
        border-radius: 4px;
        z-index: 999;
        width: 30px;
        height: 30px;
        padding: 0;
        font-size: 18px;
        font-weight: bold;
    }

    .btn-edit-mode {
        position: fixed;
        left: 15px;
        top: 15px;
    }

    .content-timeline {
        display: -webkit-flex;
        display: flex;
        flex-direction: column;
        --gap: 44px;
        gap: var(--gap);
        position: relative;
        padding: 150px 40px 0 0;
    }

    .content-timeline > *,
    .content-timeline .title {
        position: relative;
        display: -webkit-flex;
        display: flex;
        justify-content: center;
        flex-direction: column;
        gap: 4px;
    }

    .content-timeline .subtitle-badge {
        font-weight: 300;
        font-size: 16px;
        line-height: 25px;
        border: 1px solid rgba(151, 151, 151, 0.216537);
        width: fit-content;
        padding: 4px 8px 2px 10px;
    }

    .content-timeline .title {
        font-weight: 700;
        font-size: 42px;
        line-height: 52px;
        letter-spacing: -3px;
    }
</style>
