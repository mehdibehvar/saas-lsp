<div class="content tab-content padding">
    <form method="post" action="{{safe_route('core.notify.api.admin.v3.sms-code.store')}}"
          data-jsc="ajax-form"
          data-after-success="refresh">
        @csrf
        <h3 class="title">تعریف کد جدید</h3>
        <div class="input-group mt-2">
            <input type="number" name="code" placeholder="کد">
            <input type="text" name="description" placeholder="توضیحات">
            <input type="hidden" name="entity_type" value="lms_products">
            <select name="entity_id" data-placeholder="انتخاب محصول" class="select2-standard mx-2"
                    data-ajax-url="{{ safe_route('lms.product.getForSelect') }}">
            </select>
            <button type="submit" class="text-primary">ذخیره</button>
        </div>
    </form>
    <div class="mt-5">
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


