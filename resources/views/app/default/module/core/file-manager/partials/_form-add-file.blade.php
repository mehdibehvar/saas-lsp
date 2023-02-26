<form method="post" action="{{ isset($attachment) ? route('core.file.manager.update', $attachment->id) : route('core.file.manager.store') }}"
      class="list-row-simple collapse collapsed pb-3" data-jsc="ajax-form"
      data-after-success="refresh" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    @isset($attachment)
        <input type="hidden" name="backurl" value="{{ route('core.file.manager.list') }}">
    @endisset

    <div class="row align-items-center">
        <div class="col-lg-5 col-md-5 col-6">
            <div class="input">
                <input type="text" name="title" value="{{ $attachment->title ?? '' }}">
                <label>عنوان</label>
            </div>
        </div>
        @if(! isset($attachment))
            <div class="col-lg-5 col-md-5 col-6">
                <label class="btn w-100 position-relative" for="file">
                    <i class="si-paperclip-r"></i> پیوست
                    <input type="file" name="file" id="file" class="d-none">
                </label>
            </div>
        @endif
        <div class="col-lg-2 col-md-2 col-6">
            <button class="w-100 btn-success" type="submit">شروع آپلود</button>
        </div>
        <div class="col-12">
            <div class="ajax-response"></div>
        </div>
    </div>
</form>

<style>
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

</style>

@section('footer')
    <script src="<?= app_asset_url('js/plugins/just-validate/just-validate.min.js') ?>"></script>
    <script>
        const validation = new window.JustValidate('.ajax-form');
        validation
            .addField('input[name=title]', [
                {
                    rule: 'required',
                    errorMessage: 'نام پرسونا را وارد کنید.',
                },
                {
                    rule: 'maxLength',
                    value: 250,
                    errorMessage: 'نام بسیار طولانی است.',
                },
            ])
        @if(! isset($attachment))
            .addField('input[name=file]', [
                {
                    rule: 'required',
                    errorMessage: 'test',
                },
                {
                    rule: 'files',
                    value: {
                        files: {
                            types: ['image/jpeg', 'image/svg+xml', 'image/png', 'image/webp',
                                'image/gif', 'application/pdf', 'application/octet-stream', 'application/zip'],
                        },
                    },
                    errorMessage: 'فرمت فایل معتبر نمی باشد.',
                },
                {
                    rule: 'files',
                    value: {
                        files: {
                            // Bytes => 1000B == 1KB
                            maxSize: 1024 * 1000,
                            minSize: 1 * 1000,
                        },
                    },
                    errorMessage: 'اندازه فایل حداکثر می توانید 100KB باشد.',
                },
            ])
        @endif
    </script>
@endsection
