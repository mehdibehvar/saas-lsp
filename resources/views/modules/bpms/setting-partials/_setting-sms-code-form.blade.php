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
                <input type="number" name="code" value="{{$sms->code}}" placeholder="کد">
                <input type="text" name="description" value="{{$sms->description}}" placeholder="توضیحات">
                <span> تعداد پیام های دریافتی :  {{$sms->sms_codes_count}}</span>
                <span> تعداد تسک ایجاد شده :  {{$sms->assigned_tasks_count}}</span>
                <input type="hidden" name="entity_type" value="lms_products">
                <select name="entity_id" class="select2-standard"
                        data-ajax-url="{{ safe_route('lms.product.getForSelect') }}">
                    <option value="{{$sms->entity_id}}" selected>{{ "دوره : ".$sms->entity->title}}</option>
                </select>
                <button  class="sm si-edit-2" data-jsc="footer.edit-form"></button>
                <button role="button" href="" class="ha-show sm si-trash" data-jsc="modal#action-modal"
                        data-modal='{"action":"{{ safe_route('core.notify.api.admin.v3.sms-code.delete', $sms->id) }}","method": "delete","header":"حذف کد","message":"آیا قصد دارید این کد را حذف کنید؟","btn":"حذف"}'></button>
            </div>
            <div class="footer edit-form pb-2" style="display: none;">
                <div class="mt-3">
                    <div class="col-12 mt-3">
                        <div class="input textarea">
                            <textarea name="reply_text" rows="2">{{$sms->reply_text}}</textarea>
                            <label>متن پاسخ به کاربر ، پس از دریافت کد تعریف شده</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 me-auto mt-2 mb-3">
                        <button type="submit" class="btn-primary float-start">
                            ذخیره
                            <i class="si-arrow-left-r"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

