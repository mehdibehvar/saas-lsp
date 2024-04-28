<div class="content tab-content">
    <div class="row">
        <form action="{{ safe_route('support.reports.filterMostVisitedTopics') }}" method="post"
              data-jsc="ajax-form" data-after-success="replace" data-target="#most-visited-items"
              class="col-12 padding-x">
            @csrf

            <div class="row mb-4 padding-x">
                <div class="col-md-2 col-sm-3 col-4 me-auto">
                    <select name="status" class="sm">
                        <option value="">فیلتر براساس وضعیت</option>
                        @foreach(\App\Modules\Support\Enums\TopicStatus::cases() as $status)
                            <option value="{{ $status->value }}">{{ $status->toPersian() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-sm-3 col-4">
                    <input type="text" name="start" class="datepicker sm" placeholder="تاریخ شروع">
                </div>
                <div class="col-md-2 col-sm-3 col-4">
                    <input type="text" name="end" class="datepicker sm" placeholder="تاریخ پایان">
                </div>
                <div class="col-md-1 col-sm-3 col-4">
                    <button class="btn-primary sm si-refresh-ccw-r"></button>
                </div>
            </div>
        </form>
    </div>
    <div id="most-visited-items">
        @relativeInclude('visit-items')
    </div>
</div>
