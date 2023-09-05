<div class="tab-content {{ $tab == 'distribution' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            @php($distributionPlan = $workflow->distribution_plan)
            <form method="post" data-jsc="ajax-form" data-after-success="refresh" class="row"
                  action="{{ route('bpms.distribution.store', $workflow->id) }}">
                @csrf

                <div class="col-12">
                    <div class="input-group">
                        <label>اولویت اول الگوریتم توزیع</label>
                        <select name="distribution_plan[algorithm_1]" class="">
                            <option value="">غیرفعال</option>
                            <option {{ isset($distributionPlan['algorithm_1']) && $distributionPlan['algorithm_1'] == 'last_owner' ? 'selected' : '' }}
                                    value="last_owner">انتساب به آخرین مسئول پیگیری کننده</option>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>اولویت دوم الگوریتم توزیع</label>
                        <select name="distribution_plan[algorithm_2]" class="">
                            <option value="">غیرفعال</option>
                            <option {{ isset($distributionPlan['algorithm_2']) && $distributionPlan['algorithm_2'] == 'freest_employ_today' ? 'selected' : '' }}
                                    value="freest_employ_today">خلوت ترین فرد در امروز</option>
                            <option {{ isset($distributionPlan['algorithm_2']) && $distributionPlan['algorithm_2'] == 'freest_employ_tomorrow' ? 'selected' : '' }}
                                    value="freest_employ_tomorrow">خلوت ترین فرد تا فردا</option>
                            <option {{ isset($distributionPlan['algorithm_2']) && $distributionPlan['algorithm_2'] == 'freest_employ_current_week' ? 'selected' : '' }}
                                    value="freest_employ_current_week">خلوت ترین فرد در هفته</option>
                            <option {{ isset($distributionPlan['algorithm_2']) && $distributionPlan['algorithm_2'] == 'freest_employ_current_month' ? 'selected' : '' }}
                                    value="freest_employ_current_month">خلوت ترین فرد در ماه</option>
                            <option {{ isset($distributionPlan['algorithm_2']) && $distributionPlan['algorithm_2'] == 'random' ? 'selected' : '' }}
                                    value="random">رندم</option>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>دریافت کنندگان مجاز تسک های سیستمی</label>
                        <select id="authorized_owners" name="distribution_plan[authorized_owners][]" multiple class="">
                            @foreach($workflowDistributionPlanAuthorizedOwners as $employee)
                                <option selected value="{{ $employee->user_id }}">{{ $employee->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>توزیع مجدد تسک عقب افتاده</label>
                        <input type="number" name="distribution_plan[redistribution_per_hour]" value="{{ $distributionPlan['redistribution_per_hour'] ?? 0 }}">
                    </div>
                    <span class="fs-14 text-secondary-50">اگر یک تسک از این فرایند x ساعت عقب افتاد، طبق الگوریتم توزیع به دیگری ارجاع داده شود (0 به معنی غیرفعال بودن)</span>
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
