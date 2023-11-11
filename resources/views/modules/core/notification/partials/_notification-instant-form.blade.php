<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form"  action="{{route('core.notification-instant.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.notificationMessage.list') }}">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11 col-lg-8">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-6 col-12 d-flex justify-items-center align-items-center gap-2">
                    <input class="form-check-input select-type" checked type="radio" name="type" value="positions">
                    <div class="input-group">
                        <label>موقعیت شغلی</label>
                        <select name="position_id" class="select2">
                            <option value="">انتخاب موقعیت شغلی</option>
                            @foreach($positions as $position)
                                <option
                                    value="{{ $position->id }}" {{ old('position_id') == $position->id  ? 'selected' : '' }}>
                                    #{{$position->id}} - {{ $position->name_fa }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-12 d-flex justify-items-center align-items-center gap-2">
                    <input class="form-check-input select-type" type="radio" name="type" value="roles">
                    <div class="input-group">
                        <label>نقش ها</label>
                        <select name="role_id" disabled class="select2">
                            <option value="">انتخاب نقش</option>
                            @foreach($roles as $role)
                                <option
                                    value="{{ $role->id }}" {{ old('role_id') == $role->id  ? 'selected' : '' }}>
                                    #{{$role->id}} - {{ $role->name_en }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-12 col-12 d-flex justify-items-center align-items-center gap-2">
                    <input class="form-check-input select-type" type="radio" name="type" value="users">
                    <div class="input-group">
                        <label>کاربران</label>
                        <select name="user_id[]" id="users_list" disabled multiple class="select2">
                            <option value="">انتخاب کاربر</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 mt-4">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $notificationMessage->title ?? null }}">
                    </div>
                </div>
                @relativeInclude('_notification-global-section-form')
                <div class="col-lg-2 col-sm-4 col-12">
                    <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</form>

@section('footer')
    <script>
        $(document).ready(function () {
            $('.select-type').change(function () {
                $(this).closest('.row').find('.select2').prop('disabled', true);
                $(this).closest('div').find('.select2').prop('disabled', false);
            });

            $('#users_list').select2({
                ajax: {
                    url: '/core/user/list',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.users.data.map(item => {
                            return {
                                id: item.id,
                                text: item.real_name + " - " + item.email,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endsection
