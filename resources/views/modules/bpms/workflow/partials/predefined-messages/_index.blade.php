<div class="tab-content {{ isset($tab) && $tab == 'predefined-message' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            <div class="row pt-0 pt-md-5 justify-content-center">
                <div class="col-lg-9">
                    <div class="message-form-parent list-row-simple bg-secondary-3 m-0 mb-5 d-none">
                        @relativeInclude('partials._form')
                    </div>
                    <div class="row mb-5">
                        <div class="col-12">
                            <div class="line-separator first mt-0">
                                {{ count($predefinedMessages) === 0 ? 'بدون' : count($predefinedMessages) }} پیام آماده
                                <button class="btn-success sm me-auto"
                                        onclick="$('.message-form-parent').toggleClass('d-none');$(this).children('.children').toggleClass('d-none');$(this).toggleClass('btn btn-success')">
                                    <i class="children si-plus-r"></i>
                                    <i class="children si-cross-r d-none"></i>
                                    <span class="children">افزودن</span>
                                    <span class="children d-none">بستن فرم</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            @foreach($predefinedMessages as $predefinedMessage)
                                @relativeInclude('partials._item')
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert bg-warning">{{ trans('bpms::view.workflow_data_not_exists') }}</div>
        @endif
    </div>
</div>

