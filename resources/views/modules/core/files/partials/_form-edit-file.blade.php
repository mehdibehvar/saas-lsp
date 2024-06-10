<form id="file-manager-form" method="post"
      action="{{ safe_route('core.files.update', $media->getId())}}"
      class="list-row-simple collapse collapsed pb-3" data-jsc="ajax-form"
      data-after-success="refresh" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('core.files.list') }}">

    <div class="row align-items-center">
        <div class="col-lg-5 col-md-5 col-6">
            <div class="input">
                <input type="text" name="title" value="{{ $media->getTitle() ?? '' }}">
                <label>عنوان فایل برای آپلود</label>
            </div>
        </div>
        <div class="col-lg-2 col-md-2 col-6">
            <button class="w-100 btn-success" type="submit">ذخیره</button>
        </div>

    </div>
</form>
