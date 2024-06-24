@php($initItems = [
  'storage_url' => base_storage_url(),
  'storage_jwt_token' => generateStorageJWTToken(\Auth::user()->id),
  'endpoint_store' => safe_route('api.storeCKEditorFiles'),
  'token' => \Illuminate\Support\Facades\Cookie::get('token')
])
<script id="initCkeditor_script" data-json="{{ @json_encode($initItems) }}"></script>
