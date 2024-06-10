<form class="ajax-form pt-sm-4" method="post" action="{{ safe_route('core.user.update-address-directly') }}"
      data-jsc="ajax-form">
    <div class="row align-items-center gy-2">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-12">
            <label class="lg icon-light"><i class="icon si-chart-bar-r"></i>تحصیلات کاربر :</label>
        </div>
        <div class="col-12 col-sm-8 col-md-6">
            <input type="text" name="education" value="{{ $user->education ?? '' }}">
        </div>
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <button class="btn-success px-5">ذخیره</button>
            </div>
        </div>
    </div>
</form>
