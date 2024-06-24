<div class="content tab-content padding {{request('tab') === 'sms-code' ? 'active':''}}">
    <form method="post" action="{{safe_route('core.notify.api.admin.v3.sms-code.store')}}"
          data-jsc="ajax-form"
          data-after-success="refresh">
        @csrf
        <input type="hidden" name="backurl"
               value="{{ safe_route('core.setting', ['module' => 'bpms', 'menu' => 'crm','tab'=>'sms-code']) }}">
        <h3 class="title">تعریف کد جدید</h3>
        <div class="input-group mt-2">
            <input type="number" required name="code" placeholder="کد">
            <input type="text" name="description" placeholder="توضیحات">
            <input type="hidden" name="entity_type" value="lms_products">
            <select name="entity_id" data-placeholder="انتخاب محصول" class="select2-standard mx-2"
                    data-ajax-url="{{ safe_route('lms.product.getForSelect') }}">
            </select>
        </div>
        <div class="col-12 mt-3">
            <div class="input textarea">
                <textarea name="reply_text" required rows="2">{{setting('default_reply_sms_code_text')}}</textarea>
                <label>متن پاسخ به کاربر ، پس از دریافت کد تعریف شده</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 me-auto mt-3">
            <button type="submit" class="btn-primary float-start">
                ذخیره
                <i class="si-arrow-left-r"></i>
            </button>
        </div>
    </form>
    <div class="border-top mt-5 pt-3">
        <div class="d-flex align-items-center my-2 justify-content-between">
            <h3 class="title">کدهای فعال</h3>
            <input class="sm w-25" type="text" id="search" placeholder="جستجو کنید ...">
        </div>
        @forelse($smsCodes as $sms)
            @relativeInclude('setting-partials._setting-sms-code-form')
        @empty
            <div class="alert alert-info">
                آیتمی یافت نشد!
            </div>
        @endforelse
    </div>
</div>

@section('modals')
    @include('Component::action-modal')
@endsection
@section('footer')
    <script src="{{ Vite::asset('resources/assets/js/pages/bpms/bpms-setting.js')}}" type="module"></script>
@endsection


