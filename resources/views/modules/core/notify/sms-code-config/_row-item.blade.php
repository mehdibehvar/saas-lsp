<div class="nestable">
    <div class="list-row">
        <form method="post" action="{{safe_route('core.notify.api.admin.v3.sms-code.update',$sms->id)}}"
              data-jsc="ajax-form"
              data-after-success="refresh">
            @csrf
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="backurl"
                   value="{{ safe_route('core.setting', ['module' => 'bpms', 'menu' => 'crm','tab'=>'sms-code']) }}">
            <div class="input-group mt-2">
                <input type="number" name="code" value="{{ $sms->code }}" placeholder="کد">
                <span> پیام های دریافتی :  {{$sms->sms_codes_count}}</span>
                <span> تسک ایجاد شده :  {{$sms->tasks_count}}</span>
                <select name="target_event" data-placeholder="اقدام" class="select2 mx-2">
                    <option value="">نامشخص</option>
                    @foreach($targetEvents as $event)
                        <option value="{{ $event->value }}" {{ $sms->target_event === $event ? 'selected' : '' }}
                            >{{ $event->toPersian() }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="entity_type" value="lms_products">
                <select name="entity_id" class="select2-standard"
                        data-ajax-url="{{ safe_route('lms.product.getForSelect') }}">
                    @if($sms->entity)
                        <option value="{{$sms->entity_id}}" selected>{{ "دوره : ".$sms->entity->title}}</option>
                    @else
                        <option>محصول یافت نشد!</option>
                    @endif
                </select>
                <button class="sm si-edit-2" data-jsc="footer.edit-form"></button>
                <button role="button" href="" class="ha-show sm si-trash" data-jsc="modal#action-modal"
                        data-modal='{"action":"{{ safe_route('core.notify.api.admin.v3.sms-code.delete', $sms->id) }}","method": "delete","header":"حذف کد","message":"آیا قصد دارید این کد را حذف کنید؟","btn":"حذف"}'></button>
            </div>
            <div class="footer edit-form p-4" style="display: none;">
                <div class="mt-3">
                    <div class="col-12">
                        <div class="input-group">
                            <label>توضیحات</label>
                            <input type="text" name="description" value="{{$sms->description}}" placeholder="توضیحات">
                        </div>
                    </div>
                    <div class="col-12 mt-4">
                        <div class="input textarea">
                            <textarea name="reply_text" rows="2">{{$sms->reply_text}}</textarea>
                            <label>متن پاسخ به کاربر ، پس از دریافت کد تعریف شده</label>
                        </div>
                    </div>
                    <div class="col-12 mt-3 d-flex align-items-center">
                        <label>
                            <input class="switch" type="checkbox" name="user_registration" {{ $sms->user_registration ? 'checked' : '' }}>
                            <span>ثبت نام کاربر در صورت عدم عضویت</span>
                        </label>
                        <div class="me-auto">
                            <button type="submit" class="btn-primary float-start">
                                ذخیره
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

