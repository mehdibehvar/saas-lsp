{{-- <form id="file-manager-form" method="post" --}}
{{--      action="{{ isset($attachment) ? safe_route('core.file.manager.update', $attachment->id) : route('core.file.manager.store') }}" --}}
{{--      class="list-row-simple collapse collapsed pb-3" data-jsc="ajax-form" --}}
{{--      data-after-success="refresh" enctype="multipart/form-data"> --}}
{{--    @csrf --}}
{{--    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}"> --}}
{{--    @isset($attachment) --}}
{{--        <input type="hidden" name="backurl" value="{{ safe_route('core.file.manager.list') }}"> --}}
{{--    @endisset --}}

{{--    <div class="row align-items-center"> --}}
{{--        <div class="col-lg-5 col-md-5 col-6"> --}}
{{--            <div class="input"> --}}
{{--                <input type="text" name="title" value="{{ $attachment->title ?? '' }}"> --}}
{{--                <label>عنوان فایل برای آپلود</label> --}}
{{--            </div> --}}
{{--        </div> --}}
{{--        @if (!isset($attachment))--}}
{{--            <div class="col-lg-5 col-md-5 col-6"> --}}
{{--                <label class="btn w-100 position-relative" for="file"> --}}
{{--                    <i class="si-file"></i> انتخاب فایل --}}
{{--                    <input type="file" name="file" id="file" class="d-none"> --}}
{{--                </label> --}}
{{--            </div> --}}
{{--        @endif --}}
{{--        <div class="col-lg-2 col-md-2 col-6"> --}}
{{--            <button class="w-100 btn-success" type="submit">شروع آپلود</button> --}}
{{--        </div> --}}
{{--    </div> --}}
 {{--</form> --}}

{{-- <style>
    .upload-progress {
        width: 100%;
        position: absolute;
        height: 46px;
        background-color: #fff;
    }

    .upload-progress .progress-percent {
        position: absolute;
        width: 100%;
        height: 46px;
        text-align: center;
        line-height: 46px;
        z-index: 9;
    }

    .upload-progress .progress {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 46px;
    }

</style> --}}
<div class="row">
    <div class="col-12">
        <div id="app" class="list-row-simple">
            @php
                $unique_id = create_unique_id();
            @endphp
            <v-uploader :has-preview="false" :has-drop-zone="false" clear-media="0"
                :unique-id="'{{ $unique_id }}'">
            </v-uploader>
        </div>
    </div>
</div>
@push('footer')
    @include('Script::vue-template')
    {{-- @include('Script::just-validate') --}}
@endpush
