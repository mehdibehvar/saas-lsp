<div class="content tab-content">
    <div class="row">
        <form action="{{ safe_route('okb.reports.filterMostVisitedTopics') }}" method="post"
              data-jsc="ajax-form" data-after-success="replace" data-target="#most-visited-topic"
              class="col-12 padding-x">
            @csrf

            <div class="row mb-4 padding-x">
                <div class="col-md-2 col-sm-3 col-4 me-auto">
                    <select name="type" class="sm">
                        <option value="">فیلتر براساس نوع</option>
                        @foreach($customTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name_fa }}</option>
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
    <div id="most-visited-topic">
        @relativeInclude('reply-items')
    </div>
</div>
