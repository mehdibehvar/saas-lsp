<form class="ajax-form pt-sm-4" method="post" action="{{ safe_route('core.user.update-email-directly') }}"
      data-jsc="ajax-form">
    <div class="row align-items-center gy-2">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-12 col-md-4 col-xl-3 col-xxl-2 d-flex">
            <label class="lg icon-light"><i class="icon si-email"></i>تغییر ایمیل :</label>
        </div>
        <div class="col-9 col-sm-7 col-md-4">
            <div class="input-group">
                <label>ایمیل</label>
                <input type="text" name="email" class="ltr" value="{{ $user->email }}">
            </div>
        </div>
        <div class="col-3 col-xl-2">
            <label class="d-flex align-items-center h-100">
                <input type="checkbox" name="check">
                مطمئنم
            </label>
        </div>
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <button class="btn-success px-5">ذخیره</button>
            </div>
        </div>
    </div>
</form>
