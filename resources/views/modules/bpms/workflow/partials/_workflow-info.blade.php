<div class="tab-content {{ !$tab || $tab == 'info' ? 'active' : '' }}">
    <form data-jsc="ajax-form" class="padding-x" data-after-success="refresh" method="post"
          action="{{ isset($workflow) ? route('bpms.workflow.update', $workflow->id) : route('bpms.workflow.store') }}">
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
                            <label>نام انگلیسی</label>
                            <input class="ltr" type="text" name="name_en" value="{{ $workflow->name_en ?? '' }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>حداکثر زمان انجام (ساعت)</label>
                            <input type="text" class="ltr" name="max_duration" value="{{ isset($workflow->max_duration) ? $workflow->max_duration / 60 : '' }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="input-group">
                            <label for="type">نوع فرایند</label>
                            <select name="type" id="type" class="select2">
                                @foreach($workflowTypes as $type)
                                    <option value="{{ $type->value }}">{{ $type->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="input-group">
                            <label>ایجاد کنندگان مجاز</label>
                            <select name="allowed_initiators[]" multiple id="allowed_initiators" class="select2">
                                @if(isset($workflow) && $workflow->allowed_initiators && count($workflow->allowed_initiators) > 0)
                                    @foreach($workflow->getAllowedInitiators() as $position)
                                        <option value="{{ $position->name_en }}" selected="selected">{{ $position->name_fa }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <span class="fs-14 text-secondary-50">اگر خالی باشد توسط همه قابل ایجاد است.</span>
                    </div>

                    <div class="col-lg-6 align-self-start">
                        <div class="input-group">
                            <label>مدیر فرایند</label>
                            <select name="workflow_managers" multiple id="workflow_managers" class="select2">
                                @if(isset($workflow) && $workflow->workflow_managers && count($workflow->workflow_managers) > 0)
                                    @foreach($workflow->getManagers() as $position)
                                        <option value="{{ $position->name_en }}" selected="selected">{{ $position->name_fa }}</option>
                                    @endforeach
                                    <option value="{{ $workflow->manager->id }}"
                                            selected="selected">{{ $workflow->manager->display_name }}</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn-success float-start px-5">ذخیره</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
