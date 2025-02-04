<form class="ajax-form pt-sm-4" method="post" action="{{ safe_route('core.user.update-name-directly') }}"
    data-jsc="ajax-form">
    <div class="row align-items-center gy-2">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-12 col-md-4 col-xxl-2 d-flex">
            <label class="lg icon-light"><i class="icon si-user"></i>تغییر نام :</label>
        </div>
        <div class="col-12 col-md-4 col-xxl-5">
            <div class="input-group">
                <label>نام اصلی</label>
                <input type="text" name="real_name" value="{{ $user?->real_name }}">
            </div>
        </div>
        <div class="col-12 col-md-4 col-xxl-5">
            <div class="input-group">
                <label>نام نمایشی</label>
                <input type="text" name="display_name" value="{{ $user?->display_name }}">
            </div>
        </div>
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <button class="btn-success px-5">ذخیره</button>
            </div>
        </div>
    </div>
</form>