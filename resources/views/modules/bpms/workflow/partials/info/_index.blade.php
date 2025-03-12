<div class="tab-content {{ !isset($tab) || $tab == 'info' ? 'active' : '' }}">
    <form data-jsc="ajax-form" class="padding-x" data-after-success="refresh" method="post"
          action="{{ isset($workflow) ? safe_route('bpms.workflow.update', $workflow->id) : safe_route('bpms.workflow.store') }}">
        @csrf
        <div class="row pt-0 pt-md-4">
            <div class="col-12 padding-x">
                <div class="row mt-3 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <label>نام فارسی</label>
                            <input type="text" name="name_fa" value="{{ $workflow->name_fa ?? '' }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="input-group">
                            <input class="ltr slugify" type="text" name="name_en" value="{{ $workflow->name_en ?? '' }}">
                            <label style="min-width: auto">SLUG</label>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>حداکثر زمان انجام (ساعت)</label>
                            <input type="text" class="ltr" name="max_duration" value="{{ isset($workflow->max_duration) ? $workflow->max_duration / 3600 : '' }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="input-group">
                            <label for="type">نوع فرایند</label>
                            <select name="type" id="type" class="select2">
                                @foreach(\App\Core\BPMS\Enums\WorkflowType::cases() as $type)
                                    <option value="{{ $type->value }}" {{ isset($workflow->type) && $workflow->type == $type ? 'selected' : '' }}>{{ $type->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>ایجاد کنندگان مجاز</label>
                            <select name="allowed_initiators[]" multiple id="allowed_initiators"
                                    class="select2-standard" data-ajax_url="{{ safe_route('hr.position.getForSelect', ['key' => 'id']) }}">
                                @if(isset($workflow) && $workflow->allowedInitiators)
                                    @foreach($workflow->allowedInitiators as $position)
                                        <option value="{{ $position->id }}" selected="selected">{{ $position->name_fa }}</option>
                                    @endforeach
                                @elseif(! empty($defaultInitiator))
                                    <option value="{{ $defaultInitiator->id }}" selected="selected">{{ $defaultInitiator->name_fa }}</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6 align-self-start">
                        <div class="input-group">
                            <label>مدیر فرایند</label>
                            <select name="workflow_manager" id="workflow_manager" class="select2-template"
                                    data-template="users" data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
                                @if(isset($workflow) && $workflow->manager)
                                    <option value="{{ $workflow->workflow_manager }}" selected="selected">{{ $workflow->manager->display_name }}</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col-12 align-self-start">
                        <div class="input-group">
                            <label>پیام خوش آمدگویی در بالای فرم سمت سایت</label>
                            <input name="welcome_message" type="text" value="{{ $workflow->welcome_message ?? '' }}" />
                        </div>
                    </div>

                    <div class="col-md-4 col-12">
                        <label>
                            <input class="switch" type="checkbox" name="duplicates_possible"
                                {{ isset($workflow) && !$workflow->prevent_duplicates ? 'checked' : ''  }}>
                            <span>امکان ثبت تسک تکراری</span>
                        </label>
                    </div>

                    <div class="col-md-4 col-12">
                        <label>
                            <input class="switch" type="checkbox" name="merge_finals_in_one_column"
                                {{ isset($workflow) && $workflow->merge_finals_in_one_column ? 'checked' : ''  }}>
                            <span>ادغام ستون های وضعیت پایانی</span>
                        </label>
                    </div>

                    <div class="col-md-4 col-12">
                        <label>
                            <input class="switch" type="checkbox" name="fix_call_conflict"
                                {{ isset($workflow) && $workflow->fix_call_conflict ? 'checked' : ''  }}>
                            <span>جلوگیری از تداخل پیگیری های یک کاربر با چند کالسنتر</span>
                        </label>
                    </div>

                    <div class="col-12">
                        <div class="row align-items-center">
                            <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
