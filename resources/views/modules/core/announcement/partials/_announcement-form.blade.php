<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form" id="notificationConditionForm" action="{{ isset($announcement) ?
                    safe_route('core.announcement.update', $announcement->id)
                    : safe_route('core.announcement.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('core.announcement.list') }}">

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
                        <select name="just_for_users[]" multiple="multiple" id="just_for_users"
                                data-placeholder="انتخاب کنید" class="select2-template" data-template="users"
                                data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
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
                        <select name="just_for_positions[]" multiple="multiple"
                                class="select2-standard" id="just_for_positions" data-placeholder="انتخاب کنید"
                                data-ajax_url="{{ safe_route('hr.position.getForSelect') }}">
                            @if(isset($justForPositions) && count($justForPositions) > 0)
                                @foreach($justForPositions as $position)
                                    <option value="{{ $position->name_en }}"
                                            selected="selected">{{ $position->name_fa }}</option>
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
