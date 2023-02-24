<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form" id="notificationConditionForm" action="{{ isset($notificationTemplate) ?
                    route('core.notificationTemplate.update', $notificationTemplate->id)
                    : route('core.notificationTemplate.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.notificationTemplate.list') }}">

    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11 col-lg-8">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>رویداد</label>
                        <select name="event" id="event" data-jsc="ajax-request-onChange" data-after-success="replace" data-target="#notificationConditionForm"
                                data-ajax='{"route":"{{ route('core.notificationTemplate.updateForm') }}","_token":"{{ csrf_token() }}"}'>
                            <option value="">انتخاب رویداد</option>
                            @foreach($events as $id => $name_fa)
                                <option
                                    value="{{ $id }}" {{ old('event') == $id ||
                                                (isset($notificationTemplate) && $notificationTemplate->event_id == $id) ||
                                                (isset($event) && $event->id == $id) ? 'selected' : '' }}>{{ $name_fa }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>ارسال به کدام کاربر</label>
                        <select name="user_id_column" id="user_id_column">
                            <option value="">انتخاب کنید</option>
                            @isset($columns)
                                @foreach($columns as $column => $comment)
                                    <option
                                        value="{{ $column }}" {{ isset($notificationTemplate) && $column == $notificationTemplate->user_id_column ? 'selected' : '' }}>{{ ! empty($comment) ? $comment : $column }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>
                @if(isset($conditions))
                    @foreach($conditions as $key => $condition)
                        @if(! isset($condition['input_type']))
                            @continue
                        @endif
                        <div class="col-lg-4 col-sm-6 col-12">
                            @if($condition['input_type'] == 'select')
                                <div class="input-group">
                                    <label for="{{ $key }}">{{ $condition['label'] }}</label>
                                    <select name="{{ $key }}" id="{{ $key }}">
                                        <option value="">انتخاب کنید</option>
                                        @foreach($condition['choices'] as $value => $text)
                                            <option
                                                value="{{ $value }}" {{ isset($notificationTemplate->condition[$key]) && $notificationTemplate->condition[$key] == $value ? 'selected' : '' }}>{{ $text }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <div class="input">
                                    <input type="{{ $condition['input_type'] }}" name="{{ $key }}"
                                           value="{{ $notificationTemplate->condition[$key] ?? null }}">
                                    <label>{{ $condition['label'] }}</label>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
                <div class="col-12 mt-4">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $notificationTemplate->title ?? null }}">
                    </div>
                </div>
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <p class="d-flex align-items-center">
                            <span class="ms-3">ارسال از طریق :</span>
                            <label class="btn btn-outline-secondary sm me-auto">
                                <input type="checkbox" data-jsc="checked-all">
                                <span class="fs-14">انتخاب همه</span>
                            </label>
                        </p>
                        @foreach(\App\Core\Notification\Enums\NotificationChannels::cases() as $channel)
                            <div class="col-6 col-lg-3 col-sm-4">
                                <div class="card-checked channels">
                                    <p class="text">{{ $channel->toPersian() }}</p>
                                    <input class="hide" type="checkbox" {{ isset($notificationTemplate) && in_array($channel->value, $notificationTemplate->channels) ? 'checked' : '' }} name="channels[]" value="{{ $channel->value }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-12 {{ isset($notificationTemplate) && in_array('app', $notificationTemplate->channels) ? '' : 'd-none' }}">
                    <label for="content_app">محتوای پیغام سیستم</label>
                    <textarea name="content_app" id="content_app">{!! $notificationTemplate->content_app ?? '' !!}</textarea>
                </div>
                <div class="col-12 {{ isset($notificationTemplate) && in_array('mail', $notificationTemplate->channels) ? '' : 'd-none' }}">
                    <label for="content_mail">محتوای ایمیل</label>
                    <textarea name="content_mail" id="content_mail">{!! $notificationTemplate->content_mail ?? '' !!}</textarea>
                </div>
                <div class="col-12 {{ isset($notificationTemplate) && in_array('sms', $notificationTemplate->channels) ? '' : 'd-none' }}">
                    <label for="content_sms">محتوای اس ام اس</label>
                    <textarea name="content_sms" id="content_sms">{!! $notificationTemplate->content_sms ?? '' !!}</textarea>
                </div>
                <div class="col-12 {{ isset($notificationTemplate) && in_array('telegram', $notificationTemplate->channels) ? '' : 'd-none' }}">
                    <label for="content_telegram">محتوای پیغام تلگرام</label>
                    <textarea name="content_telegram" id="content_telegram">{!! $notificationTemplate->content_telegram ?? '' !!}</textarea>
                </div>
                <div class="col-lg-10 col-sm-8 col-12">
                    <label>
                        <input class="switch" {{ isset($notificationTemplate) && $notificationTemplate->is_active ? 'checked' : '' }} type="checkbox" name="is_active">
                        وضعیت فعال / غیرفعال باشد
                    </label>
                </div>
                <div class="col-lg-2 col-sm-4 col-12">
                    <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
                </div>

                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
            </div>
        </div>
    </div>

</form>
