<div class="content tab-content padding {{request('tab') === 'sms-code' ? 'active':''}}">
    @relativeInclude('_create-form')
    <div class="border-top mt-5 pt-3">
        <div class="d-flex align-items-center my-2 justify-content-between">
            <h3 class="title">کدهای فعال</h3>
            <input class="sm w-25" type="text" id="search" placeholder="جستجو کنید ...">
        </div>
        @forelse($smsCodes as $sms)
            @relativeInclude('_row-item')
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
    <script src="{{ Vite::asset('resources/assets/js/pages/bpms/bpms-setting.js')}}"
            type="module"></script>
@endsection


