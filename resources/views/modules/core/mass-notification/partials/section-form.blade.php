<form enctype="multipart/form-data" method="post" data-after-success="refresh"
      data-jsc="ajax-form" action="{{ isset($massNotification) ? route('core.mass-notifications.update', $massNotification->id) : route('core.mass-notifications.store') }}">
    @csrf

    <section data-jsc="tabs">
        <div class="header p-0 card-info sticky-header">
            <div class="header p-0 card-info sticky-header">
                <div class="item messages cursor-pointer active">
                    <i class="icon si-file-text-r"></i>
                    <span class="title">محتوای اطلاعیه</span>
                </div>
                <div class="item send-to cursor-pointer">
                    <i class="icon si-user-check-r"></i>
                    <span class="title">ارسال به</span>
                </div>
                <div class="item except cursor-pointer">
                    <i class="icon si-user-cross-r"></i>
                    <span class="title">به جز</span>
                </div>
                <div class="item timing cursor-pointer">
                    <i class="icon si-time-r"></i>
                    <span class="title">زمان بندی و روش ارسال</span>
                </div>
                <div class="item test cursor-pointer">
                    <i class="icon si-question-r"></i>
                    <span class="title">تست</span>
                </div>
            </div>
        </div>
        {{--Steps--}}
        @relativeInclude('message-form')
        @relativeInclude('send-to-form')
        @relativeInclude('except-form')
        @relativeInclude('timing-form')
        @relativeInclude('test-form')
    </section>
</form>
