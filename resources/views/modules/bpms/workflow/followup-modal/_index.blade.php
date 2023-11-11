<div data-jsc="tabs-modal" data-simplebar data-simplebar-direction="rtl">
    <div class="row justify-content-between align-items-stretch">
        <div class="col-xxl-2-5 col-lg-4">
            <div class="position-sticky top-0">
                @relativeInclude('sidebar')
                @if($nextTask)
                    <div class="mt-4 mb-2 mb-xl-0 row">
                        <div class="col-6">
                            <button type="button" class="btn sm b-0 w-100" data-jsc="ajax-request"
                                    data-after-success="replace" data-target="#task-details"
                                    data-ajax='{"route": "{{ route('bpms.workflow.followup.modal', ['task' => $nextTask->id]) }}"}'>
                                <i class="si-chevron-right-r"></i>
                                <span>تسک بعدی</span>
                            </button>
                        </div>
                    </div>
                @endif
                <button class="reload-current-task d-none" data-jsc="ajax-request"
                        data-after-success="replace" data-target="#task-details"
                        data-ajax='{"route": "{{ route('bpms.workflow.followup.modal', ['task' => $task->id]) }}"}'>
                    بروزرسانی
                </button>
            </div>
        </div>
        <div class="col-xxl-9-5 col-lg-8">
            <div class="pe-0 pe-lg-4 tab-contents">
                @relativeInclude('_followups')
                @relativeInclude('_open-tasks')
                @relativeInclude('_refer')
                @relativeInclude('_enrollments')
                @relativeInclude('_coupons')
                @relativeInclude('_notices')
                @relativeInclude('_task-data')
                @relativeInclude('_task-edit')
            </div>
        </div>
    </div>
</div>

@include('Script::date-picker')
@stack('modal-scripts')
<script>
    function reloadCurrentTask(data) {
        let tab = $(data.tag).data('tab'),
            reloadBtn = $('.reload-current-task'),
            ajaxData = reloadBtn.data('ajax'),
            route = ajaxData.route

        if (tab) {
            route = route + '?tab=' + tab;
            ajaxData.route = route;
            reloadBtn.attr('data-ajax', JSON.stringify(ajaxData));
        }
        reloadBtn.trigger("click");
    }

    $(document).ready(function () {
        const generateCouponCode = () => {
            let name = '{{ $task->username }}',
                map = {
                    'ا': 'a',
                    'آ': 'a',
                    'ب': 'b',
                    'پ': 'p',
                    'ت': 't',
                    'ث': 's',
                    'ج': 'j',
                    'چ': 'ch',
                    'ح': 'h',
                    'خ': 'kh',
                    'د': 'd',
                    'ذ': 'z',
                    'ر': 'r',
                    'ز': 'z',
                    'ژ': 'zh',
                    'س': 's',
                    'ش': 'sh',
                    'ص': 's',
                    'ض': 'z',
                    'ض': 'z',
                    'ط': 't',
                    'ظ': 'z',
                    'ع': 'a',
                    'غ': 'gh',
                    'ف': 'f',
                    'ق': 'gh',
                    'ک': 'k',
                    'گ': 'g',
                    'ل': 'l',
                    'م': 'm',
                    'ن': 'n',
                    'و': 'v',
                    'ه': 'h',
                    'ی': 'i',
                    'ي': 'i',
                },
                i = 0,
                fName = '';

            // dash, underline, space, half space, ـ
            name = name.split(/[-,_, ,‌,ـ]/)[0]
            // name = name.replace(' ', '')
            for (i; i < name.length; i++) {
                if (i != 0 && name[i] == 'و') {
                    fName += 'o';
                    continue;
                }

                if (name[i] != undefined) {
                    if(map[name[i]] == undefined) {
                        fName += name[i];
                        continue;
                    }
                    fName += map[name[i]];
                }
            }

            return fName + generateRandomNumber(10, 99) + generateRandomString(4, true);
        };

        $('form.coupon-form.new input[name=label]').each(function (index, elm) {
            $(elm).val(generateCouponCode());
        });

        $(document).on('click', '.coupon-form .reload-coupon-code', function (e) {
            e.preventDefault();
            e.stopPropagation();

            $(this).parent().parent().find('input[name=label]').val(generateCouponCode())
        });

        $('.fa-number').each(function (index, elm) {
            $(elm).text(toFaNumber($(elm).text()))
        });

        $(document).on('change', 'select[name=state], input[name=state]', function () {
            let _this = $(this),
                value = _this.val()
                form = _this.closest('form');

            if(_this.find('option[value='+value+']').hasClass('final-failed') || _this.hasClass('final-failed')) {
                form.find('input[name=next_followup_date]').addClass('d-none');
                form.find('select[name=failureReason]').removeClass('d-none');
            } else {
                form.find('input[name=next_followup_date]').removeClass('d-none');
                form.find('select[name=failureReason]').addClass('d-none');
            }
        });
    });
</script>

