<div class="modal lg" id="action-task">
    <div class="card">
        <div class="header">
            <i class="icon si-wrench"></i>
            <span>اقدام دسته جمعی تسک های فرایند {{ $workflow->name_fa }}</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content">
            <form class="row export-task-form update-live-form ajax-form"
                  action="{{ safe_route('core.bpms.api.admin.v3.manual-bulk-action.store') }}"
                  method="post" data-jsc="ajax-form" data-after-success="refresh"
                  data-action-count="{{ safe_route('core.bpms.api.admin.v3.manual-bulk-action.count') }}">
                <input type="hidden" name="workflow_id" value="{{ $workflow->id }}">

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
                    <div class="input-group products1">
                        <label>فیلتر محصول</label>
                        <select name="entity[]" multiple class="select2-standard"
                                data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"
                                data-placeholder="همه محصولات (می تواند چند محصول انتخاب شود)">
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group users1">
                        <label>مسئول تسک</label>
                        <select name="owners_id[]"
                                data-placeholder="مسئول تسک (می تواند چند مسئول انتخاب شود)"
                                class="select2-template" multiple
                                data-template="users"
                                data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group align-items-center last-follow-up-date">
                        <label>بازه پیگیری بعدی</label>
                        <input type="text" name="followup_start_date" class="datepicker  datepicker-start sm"
                               placeholder="تاریخ شروع">
                        <input type="text" name="followup_end_date" class="datepicker datepicker-end sm"
                               placeholder="تاریخ پایان">
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group actions">
                        <label>اقدام</label>

                        <div class="d-flex flex-column">
                            <label class="action-option my-2">
                                <input type="radio" name="action"
                                       value="{{ \App\Core\BPMS\Enums\ManualBulkAction::DeleteTask->name }}"
                                       checked
                                       exclude="true">
                                حذف تسک ها
                            </label>

                            <div class="d-flex mb-2">
                                <label class="action-option min-w-fit">
                                    <input type="radio" name="action"
                                           value="{{ \App\Core\BPMS\Enums\ManualBulkAction::ChangeStateTask->name }}"
                                           exclude="true">
                                    انتقال به مرحله
                                </label>

                                <div class="input-group">
                                    <select name="new_state_id"
                                            data-placeholder="انتخاب مرحله"
                                            class="select2"
                                            exclude="true">
                                        @foreach($states as $state)
                                            <option value="{{ $state->id }}">{{ $state->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-2">
                                <div class="d-flex">
                                    <label class="action-option min-w-fit">
                                        <input type="radio" name="action"
                                               value="{{ \App\Core\BPMS\Enums\ManualBulkAction::ChangeOwnerTask->name }}"
                                               exclude="true">
                                        انتقال به افراد جدید
                                    </label>

                                    <div class="input-group">
                                        <select name="new_owners_id[]"
                                                data-placeholder="پیگیری کنندگان جدید (می تواند چند مسئول انتخاب شود)"
                                                class="select2-template" multiple
                                                data-template="users"
                                                data-ajax_url="{{ safe_route('bpms.workflow.task.available.owners', $workflow->id) }}"
                                                exclude="true">
                                        </select>
                                    </div>
                                </div>
                                <small>
                                    تسک‌هابه صورت پین شده منتقل می‌شوند و پس از انتقال سیستم نمی‌تواند آن‌ها را از مالک تسک بگیرد.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group actions">
                        <label class="action-option">
                            <input type="checkbox" name="sure" value="true" exclude="true">
                            از انجام این اقدام غیرقابل بازگشت مطمئن هستم.
                        </label>
                    </div>
                </div>

                <div class="footer col-12 me-auto d-flex align-items-center">
                    <div class="text-primary gray p-2">
                        <span class="update-target counts-number">0</span>
                        <span>مورد</span>
                    </div>
                    <button class="btn-primary px-5 me-auto get-output-btn">
                        <span>انجام</span><i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
