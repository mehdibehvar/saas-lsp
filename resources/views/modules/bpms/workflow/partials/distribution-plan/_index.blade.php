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

                @relativeInclude('distribution-form')

                <div class="col-12 mt-4">
                    <x-distribution-hours :distributionPlan="$distributionPlan ?? []"/>
                </div>

                @relativeInclude('dedicated-follower-form')

                <div class="col-12 mb-5 d-flex">
                    <button type="submit" class="me-auto btn-success px-5">ذخیره</button>
                </div>
            </form>
        @else
            <div class="alert bg-warning">{{ trans('bpms::view.workflow_data_not_exists') }}</div>
        @endif
    </div>
</div>
