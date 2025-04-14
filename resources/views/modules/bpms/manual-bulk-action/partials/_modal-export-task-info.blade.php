<div class="modal lg" id="export-task-info">
    <div class="card">
        <div class="header">
            <i class="icon si-file-download"></i>
            <span>استخراج اطلاعات تسک های فرایند {{ $workflow->name_fa }}</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content">
            <form class="row export-task-form update-live-form ajax-form"
                  action="{{ safe_route('core.bpms.api.admin.v3.manual-bulk-action.store') }}"
                  method="post" data-jsc="ajax-form" data-after-success="refresh"
                  data-action-count="{{ safe_route('core.bpms.api.admin.v3.manual-bulk-action.count') }}">
                <input type="hidden" name="workflow_id" value="{{ $workflow->id }}">
                <input type="hidden" name="action" value="{{ \App\Core\BPMS\Enums\ManualBulkAction::ExportExcel->name }}">

                <div class="col-12">
                    <div class="input-group step">
                        <label>مرحله</label>
                        <div class="d-flex align-items-center flex-wrap">
                            @foreach($states as $state)
                                <span class="mx-2 pt-1">
                                    <label>
                                        <input type="checkbox" name="states_id[]" value="{{ $state->id }}">
                                        {{ $state->name_fa }}
                                    </label>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group flex-wrap export-fields">
                        <label>فیلدهای خروجی</label>
                        <div class="d-flex flex-wrap">
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="column[]" value="mobile" exculde="true">
                                    موبایل
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="column[]" value="full_name" exculde="true">
                                    نام کاربر
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="column[]" value="email" exculde="true">
                                    ایمیل
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="column[]" value="owner_name" exculde="true">
                                    مسئول تسک
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="column[]" value="followup_count" exculde="true">
                                    تعداد پیگیری
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="column[]" value="state_name" exculde="true">
                                    نام مرحله
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="column[]" value="entity_name" exculde="true">
                                    نام محصول
                                </label>
                            </span>
                            <span class="mx-2 pt-1">
                                <label>
                                    <input type="checkbox" checked name="column[]" value="last_followup_date" exculde="true">
                                    تاریخ آخرین پیگیری
                                </label>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group products">
                        <label>فیلتر محصول</label>
                        <select name="entity[]" id="update-form-select2" multiple class="select2-standard"
                            data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"
                            data-placeholder="همه محصولات (می تواند چند محصول انتخاب شود)">
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group users">
                        <label>مسئول تسک</label>
                        <select name="owners_id[]" id="users" data-placeholder="مسئول تسک (می تواند چند مسئول انتخاب شود)"
                                class="select2-template" multiple
                                data-template="users"
                                data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group align-items-center last-follow-up-date">
                        <label>بازه آخرین پیگیری</label>
                            <input type="text" name="followup_start_date" class="datepicker  datepicker-start sm" placeholder="تاریخ شروع">
                            <input type="text" name="followup_end_date" class="datepicker datepicker-end sm" placeholder="تاریخ پایان">
                    </div>
                </div>

                <div class="footer col-12 me-auto d-flex align-items-center">
                    <div class="text-primary gray p-2">
                        <span class="update-target counts-number">0</span>
                        <span>مورد</span>
                    </div>
                    <button class="btn-primary px-5 me-auto get-output-btn">
                        <span>دریافت خروجی</span><i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
