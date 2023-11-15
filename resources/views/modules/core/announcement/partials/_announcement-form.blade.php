<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form" id="notificationConditionForm" action="{{ isset($announcement) ?
                    route('core.announcement.update', $announcement->id)
                    : route('core.announcement.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.announcement.list') }}">

    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11 col-lg-8">
            <div class="row mt-2 mb-3 align-items-center">

                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $announcement->title ?? null }}">
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>تاریخ شروع نمایش</label>
                        <input type="text" class="datepicker" name="starts_at" value="{{ isset($announcement->starts_at) ? $announcement->starts_at->format('Y-m-d') : null }}">
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>تاریخ پایان نمایش</label>
                        <input type="text" class="datepicker" name="expires_at" value="{{ isset($announcement->expires_at) ? $announcement->expires_at->format('Y-m-d') : null }}">
                    </div>
                </div>

                <div class="col-lg-6 col-12">
                    <div class="input-group">
                        <label for="just_for_users">فقط برای این کاربران</label>
                        <select name="just_for_users[]" class="" multiple="multiple" id="just_for_users">
                            @if(isset($justForUsers) && count($justForUsers) > 0)
                                @foreach($justForUsers as $user)
                                    <option value="{{ $user->id }}" selected="selected">{{ $user->display_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="col-lg-6 col-12">
                    <div class="input-group">
                        <label for="just_for_positions">فقط برای این عناوین شغلی</label>
                        <select name="just_for_positions[]" class="" multiple="multiple" id="just_for_positions">
                            @if(isset($justForPositions) && count($justForPositions) > 0)
                                @foreach($justForPositions as $position)
                                    <option value="{{ $position->name_en }}" selected="selected">{{ $position->name_fa }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <label for="content">محتوا</label>
                    <textarea name="content" id="content" rows="4">{{ $announcement->content ?? null }}</textarea>
                </div>

                <div class="col-lg-2 col-sm-4 col-12">
                    <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
                </div>
            </div>
        </div>
    </div>

</form>

@push('scripts')
    <script type="module">
        $(document).ready(function () {
            $('#just_for_users').select2({
                ajax: {
                    url: '/api/v1/users',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('#just_for_positions').select2({
                ajax: {
                    url: '{{ route('hr.position.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.name_en,
                                text: item.name_fa,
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
@endpush
