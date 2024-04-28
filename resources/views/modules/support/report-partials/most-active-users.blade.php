<div class="content tab-content active">
    <div class="row">
        <form action="{{ safe_route('support.reports.filterMostActiveUsers') }}" method="post"
              data-jsc="ajax-form" data-after-success="replace" data-target="#most-active-users"
              class="col-12 padding-x">
            @csrf

            <div class="row mb-4 padding-x">
                <div class="col-md-2 col-sm-3 col-4 me-auto">
                    <select name="role" class="sm">
                        <option value="">فیلتر براساس نقش کاربران</option>
                        <option value="teacher">مدرس</option>
                        <option value="mentor">منتور</option>
                        <option value="user">دانشجو</option>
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
    <div id="most-active-users">
        @relativeInclude('user-items')
    </div>
</div>
