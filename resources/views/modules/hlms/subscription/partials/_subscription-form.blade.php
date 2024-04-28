<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($subscription) ? safe_route('hlms.subscription.update', $subscription->id) : safe_route('hlms.subscription.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('hlms.subscription.list') }}">

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>مشترک</label>
            <select name="user_id" class="select2-template" data-template="users"
                    data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
                @isset($subscription)
                    <option value="{{ $subscription->user_id }}" selected
                    >{{ $subscription->user->display_name }} _ {{ $subscription->user->email }}</option>
                @endisset
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>دوره</label>
            <select name="course_id" class="select2-standard" data-ajax_url="{{ safe_route('hlms.course.getForSelect') }}">
                @isset($subscription)
                    <option value="{{ $subscription->course_id }}" selected>{{ $subscription->entity->name_fa }}</option>
                @endisset
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>مبلغ پرداخت شده</label>
            <input type="number" name="pay_amount" value="{{ $subscription->pay_amount ?? '' }}">
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label for="expires_at">تاریخ انقضا</label>
            <input type="text" name="expiration_date" id="expires_at" class="datepicker-end"
                   value="{{ isset($subscription->expiration_date) ? $subscription->expiration_date->format('Y-m-d') : '' }}">
        </div>
    </div>

    <div class="col-12 mt-5">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label>
                    <input class="switch" type="checkbox"
                           name="is_active" {{ !isset($subscription) || $subscription->is_active ? 'checked' : '' }}>
                    وضعیت فعال
                </label>
            </div>
            <div class="col-4 d-flex">
                <button type="submit" class="btn-primary px-5 me-auto">ذخیره
                    <i class="si-arrow-left-r"></i>
                </button>
            </div>
        </div>
    </div>
</form>
