@php($initItems = [
  'token' => \Illuminate\Support\Facades\Cookie::get('token')
])
<script id="initCkeditor_script" data-json="{{ @json_encode($initItems) }}"></script>
