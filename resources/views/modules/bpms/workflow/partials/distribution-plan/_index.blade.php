<div class="tab-content {{ isset($tab) && $tab == 'distribution' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            @php($distributionPlan = $workflow->distribution_plan)
            <form method="post" data-jsc="ajax-form" data-after-success="refresh" class="row"
                  action="{{ safe_route('bpms.distributionPlan.store', $workflow->id) }}">
                @csrf

                <p class="d-flex gap-1 align-items-center">
                    <i class="si-note-2-text-r text-warning fw-600 fs-24"></i>
                    <span>برنامه توزیع برای تسک هایی است که به صورت سیستمی از طریق سایت و یا پیامک ایجاد می شوند.</span>
                </p>

                <div class="col-lg-6 col-12">
                    <div class="input-group">
                        <label>الگوریتم انتخاب دریافت کننده تسک</label>
                        <select name="distribution_plan[owner_selector]" class="distribution-plan-algorithm-1">
                            <option value="">غیرفعال</option>
                            @foreach($ownerSelectors as $selector)
                                <option {{ $selector->isSelectedFor($distributionPlan) ? 'selected' : '' }}
                                    value="{{ $selector->value }}">{{ $selector->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <label>الگوریتم انتخاب زمان توزیع</label>
                        <select name="distribution_plan[datetime_selector]" class="distribution-plan-algorithm-2">
                            <option value="">غیرفعال</option>
                            @foreach($datetimeSelectors as $selector)
                                <option {{ $selector->isSelectedFor($distributionPlan) ? 'selected' : '' }}
                                        value="{{ $selector->value }}">{{ $selector->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>تسک‌های ورودی بین چه کسانی توزیع شوند ؟</label>
                        <select id="owner_candidates" name="distribution_plan[owner_candidates][]"
                                multiple class="select2-standard"
                                data-ajax_url="{{ safe_route('hr.employees.getForSelect', ['key' => 'user_id']) }}">
                            @foreach($workflow->getDistributionPlanOwnerCandidates() as $employee)
                                <option selected value="{{ $employee->user_id }}">{{ $employee->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <label>چه کسانی امکان ایمپورت از اکسل را دارند ؟</label>
                        <select id="authorized_importers" name="distribution_plan[authorized_importers][]"
                                multiple class="select2-standard"
                                data-ajax_url="{{ safe_route('hr.employees.getForSelect', ['key' => 'user_id']) }}">
                        </select>
                    </div>
                </div>
                <div class="col-12 d-none">
                    <div class="input-group">
                        <label>مسئول توزیع</label>
                        <select id="distribution_manager" name="distribution_manager" data-template="users" class="select2-template"
                                data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
                            @if(isset($workflow) && $workflow->distributionManager)
                                <option value="{{ $workflow->distribution_manager_id }}" selected>{{ $workflow->distributionManager->full_name }}</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label class="col-3">اگر یک تسک از این فرایند</label>
                        <input type="number" name="distribution_plan[redistribution_per_hour]" class="col-1"
                               style="max-width:100px" value="{{ $distributionPlan['redistribution_per_hour'] ?? 0 }}">
                        <label class="col-8">ساعت عقب افتاد، طبق الگوریتم توزیع به دیگری ارجاع داده شود (صفر به معنی غیرفعال بودن)</label>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <label>مقدار تاخیر در توزیع تسک</label>
                        @php($propagationDelay = $distributionPlan['propagation_delay'] ?? 0)
                        <select id="propagation_delay" name="distribution_plan[propagation_delay]" class="">
                            <option {{ $propagationDelay == 0 ? 'selected' : '' }} value="0">بدون تاخیر</option>
                            <option {{ $propagationDelay == 1 ? 'selected' : '' }} value="1">یک ساعت</option>
                            <option {{ $propagationDelay == 3 ? 'selected' : '' }} value="3">سه ساعت</option>
                            <option {{ $propagationDelay == 12 ? 'selected' : '' }} value="12">۱۲ ساعت</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <label>حداکثر تعداد تسک‌های یک نیرو در ساعت</label>
                        <input type="number" id="max_hourly_task" name="distribution_plan[max_hourly_task]"
                               value="{{ $distributionPlan['max_hourly_task'] ?? 0 }}"/>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <h4 class="mb-3">ساعات توزیع</h4>
                    <div class="row">
                        <div class="col-12">
                            <div class="row text-secondary-70">
                                <div class="col-lg-2"></div>
                                <div class="col-lg-2">روز</div>
                                <div class="col-lg-2">ساعت شروع</div>
                                <div class="col-lg-2"></div>
                                <div class="col-lg-2">ساعت پایان</div>
                                <div class="col-lg-2"></div>
                            </div>
                        </div>
                        <div class="col-12">
                            @foreach(['saturday' => 'شنبه', 'sunday' => 'یکشنبه', 'monday' => 'دوشنبه', 'tuesday' => 'سه شنبه', 'wednesday' => 'چهارشنبه', 'thursday' => 'پنج شنبه', 'friday' => 'جمعه'] as $name => $fa)
                                <div class="row align-items-center mb-3">
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-2">
                                        <input type="checkbox" name="distribution_plan[hours][{{ $name }}][status]"
                                               id="{{ $name }}" value="1" {{ isset($distributionPlan['hours'][$name]['status']) && $distributionPlan['hours'][$name]['status'] == 1 ? 'checked' : '' }}>
                                        <label for="{{ $name }}">{{ $fa }}</label>
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="number" name="distribution_plan[hours][{{ $name }}][start]"
                                               value="{{ $distributionPlan['hours'][$name]['start'] ?? '' }}">
                                    </div>
                                    <div class="col-lg-2 text-center">...</div>
                                    <div class="col-lg-2">
                                        <input type="number" name="distribution_plan[hours][{{ $name }}][end]"
                                               value="{{ $distributionPlan['hours'][$name]['end'] ?? '' }}">
                                    </div>
                                    <div class="col-lg-2"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-12 mb-5 d-flex">
                    <button type="submit" class="me-auto btn-success px-5">ذخیره</button>
                </div>
            </form>
        @else
            <div class="alert bg-warning">در ابتدا باید اطلاعات فرایند را وارد کنید.</div>
        @endif
    </div>
</div>
