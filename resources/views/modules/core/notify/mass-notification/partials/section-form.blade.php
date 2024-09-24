<form enctype="multipart/form-data" method="post" data-after-success="refresh"
      data-jsc="ajax-form"
      action="{{ isset($massNotification) ? safe_route('core.mass-notifications.update', $massNotification->id) : safe_route('core.mass-notifications.store') }}">
    @csrf
    {{--Use unique id in ckeditor for media files--}}
    @php($uniqueId = create_unique_id())
    <input type="hidden" name="unique_id" value="{{ $uniqueId }}">
    <section class="padding">
        <div class="wizard tabs content-transparent">
            <div class="steps">
                <div class="step active">
                    <div class="icon">
                        <i class="si-file-text"></i>
                    </div>
                    <span class="title">محتوای اطلاعیه</span>
                </div>
                <div class="step">
                    <div class="icon">
                        <i class="si-user-check"></i>
                    </div>
                    <span class="title">ارسال به</span>
                </div>
                <div class="step">
                    <div class="icon">
                        <i class="si-user-cross"></i>
                    </div>
                    <span class="title">به جز</span>
                </div>
                <div class="step">
                    <div class="icon">
                        <i class="si-time"></i>
                    </div>
                    <span class="title">زمان بندی و روش ارسال</span>
                </div>
                <div class="step">
                    <div class="icon">
                        <i class="si-question"></i>
                    </div>
                    <span class="title">تست</span>
                </div>
            </div>
            <div class="contents">
                <div class="content">
                    @relativeInclude('message-form')
                    @relativeInclude('send-to-form')
                    @relativeInclude('except-form')
                    @relativeInclude('timing-form')
                    @relativeInclude('test-form')
                </div>
                <div class="footer">
                    <div class="input-group rounded w-fit">
                        <button type="button" class="wizard-btn" data-jump="prev" disabled>
                            <i class="si-arrow-right-r"></i>
                            مرحله قبل
                        </button>
                        <button type="button" class="wizard-btn" data-jump="next">
                            مرحله بعد
                            <i class="si-arrow-left-r"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</form>
